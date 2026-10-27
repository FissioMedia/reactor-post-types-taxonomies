<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Hooks;

use FissioMedia\Reactor\PostTypesTaxonomies\Hooks\Exceptions\Register_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\Hooks\Exceptions\Meta_Register_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Models\Taxonomy;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Models\Taxonomy_Extension;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Taxonomies_Provider;

final class Taxonomies_Hooks implements Hooks_Interface
{
	public function __construct(
		private Taxonomies_Provider $provider,
		private Error_Reporter $errors
	) {}

	/**
	 * Registers each taxonomy and meta key in isolation, a failing one is
	 * reported and skipped. Meta, filters and columns need a registered
	 * taxonomy.
	 */
	public function init(): void
	{
		\do_action( 'reactor_taxonomies_init', $this->provider );

		foreach ( $this->provider->taxonomies() as $taxonomy ) {
			if ( $this->errors->attempt( fn() => $this->register_taxonomy( $taxonomy ) ) ) {
				$this->posts_list_table_filter( $taxonomy );
				$this->extend_taxonomy( $taxonomy->extension() );
			}
		}

		foreach ( $this->provider->extensions() as $extension ) {
			$this->extend_taxonomy( $extension );
		}
	}

	private function extend_taxonomy( Taxonomy_Extension $extension ): void
	{
		foreach ( $extension->term_meta() as $meta_key => $args ) {
			$this->errors->attempt( fn() => $this->register_term_meta( $extension, $meta_key, $args ) );
		}

		$this->terms_list_table_columns( $extension );
		$this->terms_list_table_sorting( $extension );
	}

	private function register_taxonomy( Taxonomy $taxonomy ): void
	{
		$tax = \register_taxonomy(
			$taxonomy->name(),
			$taxonomy->object_types(),
			$taxonomy->args()
		);

		if ( \is_wp_error( $tax ) ) {
			throw Register_Exception::taxonomy( $taxonomy->name(), $tax->get_error_message() );
		}
	}

	/**
	 * @param array<string, mixed> $args
	 */
	private function register_term_meta( Taxonomy_Extension $taxonomy, string $meta_key, array $args ): void
	{
		\add_action( 'doing_it_wrong_run', array( $this, 'report_doing_it_wrong' ), 10, 3 );

		try {
			\register_term_meta( $taxonomy->name(), $meta_key, $args );
		} catch ( \Exception $exception ) {
			throw Meta_Register_Exception::term_meta( $meta_key, $taxonomy->name(), $exception );
		} finally {
			\remove_action( 'doing_it_wrong_run', array( $this, 'report_doing_it_wrong' ), 10 );
		}
	}

	public function report_doing_it_wrong( string $function_name, string $message, string $version ): void
	{
		if ( 'register_meta' === $function_name ) {
			throw Meta_Register_Exception::doing_it_wrong( $message );
		}
	}

	private function posts_list_table_filter( Taxonomy $taxonomy ): void
	{
		if ( $taxonomy->manage_posts_filter() ) {
			\add_action(
				'restrict_manage_posts',
				fn( string $post_type, string $which ) => $this->render_posts_filter( $taxonomy, $post_type, $which ),
				10, 2
			);
		}
	}

	private function render_posts_filter( Taxonomy $taxonomy, string $post_type, string $which ): void
	{
		$wp_tax = \get_taxonomy( $taxonomy->name() );

		if ( 'top' !== $which || ! $wp_tax || ! in_array( $post_type, $wp_tax->object_type, true ) ) {
			return;
		}

		$all_items = $wp_tax->labels->all_items ?? '';

		\wp_dropdown_categories( array(
			'show_option_all' => is_string( $all_items ) ? $all_items : '',
			'orderby' => 'name',
			'show_count' => true,
			'echo' => true,
			'hierarchical' => true,
			'name' => $taxonomy->name(),
			'selected' => $this->selected_term( $taxonomy->name() ),
			'taxonomy' => $taxonomy->name(),
			'value_field' => 'slug',
			'hide_if_empty' => true,
		) );
	}

	private function selected_term( string $query_var ): string
	{
		$value = $_GET[$query_var] ?? '';

		return is_string( $value ) ? \sanitize_title( \wp_unslash( $value ) ) : '';
	}

	private function terms_list_table_sorting( Taxonomy_Extension $taxonomy ): void
	{
		if ( $taxonomy->sorts_by_meta() ) {
			\add_action(
				'parse_term_query',
				fn( \WP_Term_Query $query ) => $this->sort_terms( $taxonomy, $query ),
				10, 1
			);
		}
	}

	/**
	 * Sorts the admin terms list by a column's meta when ordered by it.
	 * Hooked on parse_term_query, as the meta query is parsed before
	 * pre_get_terms fires.
	 */
	private function sort_terms( Taxonomy_Extension $taxonomy, \WP_Term_Query $query ): void
	{
		$orderby = $query->query_vars['orderby'] ?? null;
		$taxonomies = array_values( (array) ( $query->query_vars['taxonomy'] ?? array() ) );

		if ( ! \is_admin() || ! is_string( $orderby ) || array( $taxonomy->name() ) !== $taxonomies ) {
			return;
		}

		$sort = $taxonomy->meta_sort( $orderby );

		if ( $sort ) {
			$query->query_vars['meta_query'] = $sort->merge_meta_query( $query->query_vars['meta_query'] ?? null );
			$query->query_vars['orderby'] = $sort->orderby();
		}
	}

	// https://wordpress.stackexchange.com/questions/159330/custom-taxonomy-custom-sortable-column
	private function terms_list_table_columns( Taxonomy_Extension $taxonomy ): void
	{
		\add_filter(
			"manage_edit-{$taxonomy->name()}_columns",
			array( $taxonomy, 'visit_columns' ),
			9999, 1
		);

		\add_filter(
			"manage_edit-{$taxonomy->name()}_sortable_columns",
			array( $taxonomy, 'visit_sortable_columns' ),
			9999, 1
		);

		\add_filter(
			"manage_{$taxonomy->name()}_custom_column",
			fn( string $string, string $column_name, int $term_id ) => $string . $this->capture_column( $taxonomy, $column_name, $term_id ),
			9999, 3
		);

		\add_filter(
			'list_table_primary_column',
			fn( string $default, string $screen_id ) => "edit-{$taxonomy->name()}" === $screen_id
				? $taxonomy->primary_column( $default )
				: $default,
			9999, 2
		);
	}

	/**
	 * The terms list table echoes the filtered value, so the column output
	 * is captured and returned instead of printed by the callback.
	 */
	private function capture_column( Taxonomy_Extension $taxonomy, string $column_name, int $term_id ): string
	{
		ob_start();

		try {
			$taxonomy->render_column( $column_name, $term_id );
		} finally {
			$output = ob_get_clean();
		}

		return false === $output ? '' : $output;
	}
}

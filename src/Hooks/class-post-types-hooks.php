<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Hooks;

use FissioMedia\Reactor\PostTypesTaxonomies\Hooks\Exceptions\Register_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\Hooks\Exceptions\Meta_Register_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Models\Post_Type;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Models\Post_Type_Extension;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Post_Types_Provider;

final class Post_Types_Hooks implements Hooks_Interface
{
	public function __construct(
		private Post_Types_Provider $provider,
		private Error_Reporter $errors
	) {}

	/**
	 * Registers each post type and meta key in isolation, a failing one is
	 * reported and skipped. Meta and columns need a registered post type.
	 */
	public function init(): void
	{
		\do_action( 'reactor_post_types_init', $this->provider );

		foreach ( $this->provider->post_types() as $post_type ) {
			if ( $this->errors->attempt( fn() => $this->register_post_type( $post_type ) ) ) {
				$this->extend_post_type( $post_type->extension() );
			}
		}

		foreach ( $this->provider->extensions() as $extension ) {
			$this->support_custom_fields( $extension );
			$this->extend_post_type( $extension );
		}
	}

	private function extend_post_type( Post_Type_Extension $extension ): void
	{
		foreach ( $extension->post_meta() as $meta_key => $args ) {
			$this->errors->attempt( fn() => $this->register_post_meta( $extension, $meta_key, $args ) );
		}

		$this->post_list_table_columns( $extension );
		$this->post_list_table_sorting( $extension );
	}

	/**
	 * The REST API exposes post meta only for post types supporting
	 * custom fields, which the post type builder adds for its own types.
	 */
	private function support_custom_fields( Post_Type_Extension $extension ): void
	{
		if ( $extension->has_post_meta() ) {
			\add_post_type_support( $extension->name(), 'custom-fields' );
		}
	}

	private function register_post_type( Post_Type $post_type ): void
	{
		$cpt = \register_post_type( $post_type->name(), $post_type->args() );

		if ( \is_wp_error( $cpt ) ) {
			throw Register_Exception::post_type( $post_type->name(), $cpt->get_error_message() );
		}
	}

	/**
	 * @param array<string, mixed> $args
	 */
	private function register_post_meta( Post_Type_Extension $post_type, string $meta_key, array $args ): void
	{
		\add_action( 'doing_it_wrong_run', array( $this, 'report_doing_it_wrong' ), 10, 3 );

		try {
			\register_post_meta( $post_type->name(), $meta_key, $args );
		} catch ( \Exception $exception ) {
			throw Meta_Register_Exception::post_meta( $meta_key, $post_type->name(), $exception );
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

	private function post_list_table_sorting( Post_Type_Extension $post_type ): void
	{
		if ( $post_type->sorts_by_meta() ) {
			\add_action(
				'pre_get_posts',
				fn( \WP_Query $query ) => $this->sort_posts( $post_type, $query ),
				10, 1
			);
		}
	}

	/**
	 * Sorts the admin posts list by a column's meta when ordered by it.
	 */
	private function sort_posts( Post_Type_Extension $post_type, \WP_Query $query ): void
	{
		$orderby = $query->get( 'orderby' );

		if ( ! \is_admin() || ! $query->is_main_query() || ! is_string( $orderby ) || $post_type->name() !== $query->get( 'post_type' ) ) {
			return;
		}

		$sort = $post_type->meta_sort( $orderby );

		if ( $sort ) {
			$query->set( 'meta_query', $sort->merge_meta_query( $query->get( 'meta_query' ) ) );
			$query->set( 'orderby', $sort->orderby() );
		}
	}

	private function post_list_table_columns( Post_Type_Extension $post_type ): void
	{
		\add_filter(
			"manage_{$post_type->name()}_posts_columns",
			array( $post_type, 'visit_columns' ),
			9999, 1
		);

		\add_filter(
			"manage_edit-{$post_type->name()}_sortable_columns",
			array( $post_type, 'visit_sortable_columns' ),
			9999, 1
		);

		\add_action(
			"manage_{$post_type->name()}_posts_custom_column",
			array( $post_type, 'render_column' ),
			9999, 2
		);

		\add_filter(
			'list_table_primary_column',
			fn( string $default, string $screen_id ) => "edit-{$post_type->name()}" === $screen_id
				? $post_type->primary_column( $default )
				: $default,
			9999, 2
		);
	}
}

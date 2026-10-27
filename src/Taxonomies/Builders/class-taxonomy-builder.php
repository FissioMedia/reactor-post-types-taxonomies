<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Builders\Column_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Factories\Column_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Args_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Type_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Labels\Label_Preset_Interface;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Factories\Object_Meta_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Models\Taxonomy;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Models\Taxonomy_Config;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Models\Taxonomy_Extension;

/**
 * Builds the object types and args of register_taxonomy(), see
 * https://developer.wordpress.org/reference/functions/register_taxonomy/
 *
 * @extends Type_Builder<Term_Meta_Builder>
 */
final class Taxonomy_Builder extends Type_Builder
{
	/**
	 * @var list<string>
	 */
	private array $object_types;

	private bool $manage_posts_filter;

	private ?Label_Preset_Interface $label_preset = null;

	/**
	 * @param non-empty-lowercase-string $name
	 */
	public function __construct(
		string $name,
		Args_Builder $args,
		Column_Builder_Factory $column_factory,
		private Object_Meta_Builder_Factory $meta_factory,
		private Taxonomy_Labels_Builder $labels,
		private Taxonomy_Capabilities_Builder $capabilities,
		private Taxonomy_Rewrite_Builder $rewrite,
		private Taxonomy_Default_Term_Builder $default_term
	) {
		parent::__construct( $name, $args, $column_factory );

		$this->object_types = array();
		$this->manage_posts_filter = false;
	}

	/**
	 * @param callable(Taxonomy_Labels_Builder): mixed $configure
	 */
	public function labels( callable $configure ): static
	{
		return $this->configure( $this->labels, $configure );
	}

	/**
	 * Generates the noun specific labels, labels set with labels() take
	 * precedence over the generated ones.
	 */
	public function label_preset( Label_Preset_Interface $preset ): static
	{
		$this->label_preset = $preset;

		return $this;
	}

	/**
	 * @param callable(Taxonomy_Capabilities_Builder): mixed $configure
	 */
	public function capabilities( callable $configure ): static
	{
		return $this->configure( $this->capabilities, $configure );
	}

	/**
	 * @param callable(Taxonomy_Rewrite_Builder): mixed $configure
	 */
	public function rewrite( callable $configure ): static
	{
		return $this->configure( $this->rewrite, $configure );
	}

	/**
	 * @param callable(Taxonomy_Default_Term_Builder): mixed $configure
	 */
	public function default_term( callable $configure ): static
	{
		return $this->configure( $this->default_term, $configure );
	}

	public function object_type( string ...$object_type ): static
	{
		$this->object_types = array_merge( $this->object_types, array_values( $object_type ) );

		return $this;
	}

	public function show_tagcloud( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function show_in_quick_edit( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function show_admin_column( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function disable_meta_box(): static
	{
		$this->args->set( 'meta_box_cb', false );

		return $this;
	}

	/**
	 * @param callable(\WP_Post, array<string, mixed>): void $value
	 */
	public function meta_box_cb( callable $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	/**
	 * @param callable(string, mixed): mixed $value
	 */
	public function meta_box_sanitize_cb( callable $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	/**
	 * @param callable(array<int, int>, \WP_Taxonomy): void $value
	 */
	public function update_count_callback( callable $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function sort_object_terms( bool $value ): static
	{
		$this->args->set( 'sort', $value );

		return $this;
	}

	/**
	 * @param array<string, mixed> $value
	 */
	public function object_terms_args( array $value ): static
	{
		$this->args->set( 'args', $value );

		return $this;
	}

	public function manage_posts_filter( bool $value ): static
	{
		$this->manage_posts_filter = $value;

		return $this;
	}

	/**
	 * @param callable(Column_Builder): mixed $configure
	 */
	public function add_terms_list_table_column( string $key, string $label, callable $configure ): static
	{
		return $this->configure_column( $key, $label, $configure );
	}

	public function remove_terms_list_table_column( string $key ): static
	{
		return $this->remove_column( $key );
	}

	/**
	 * @param callable(Term_Meta_Builder): mixed $configure
	 */
	public function register_term_meta( string $key, callable $configure ): static
	{
		return $this->configure_meta( $key, $configure );
	}

	public function build(): Taxonomy
	{
		if ( $this->label_preset ) {
			$labels = $this->label_preset->taxonomy_labels( $this->is_hierarchical() );

			$this->labels( fn( Taxonomy_Labels_Builder $builder ) => $builder->defaults( $labels ) );
		}

		return new Taxonomy(
			new Taxonomy_Config(
				$this->name,
				$this->object_types,
				$this->build_args(),
				$this->manage_posts_filter
			),
			$this->build_extension()
		);
	}

	private function build_extension(): Taxonomy_Extension
	{
		$meta = $this->build_meta();

		return new Taxonomy_Extension( $this->name, $meta, $this->build_columns( $meta ) );
	}

	protected function create_meta_builder( string $key ): Term_Meta_Builder
	{
		return $this->meta_factory->create_builder( Term_Meta_Builder::class, $key );
	}
}

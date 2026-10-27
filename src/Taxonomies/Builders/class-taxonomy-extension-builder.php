<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Builders\Column_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Factories\Column_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Object_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Factories\Object_Meta_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Models\Taxonomy_Extension;

/**
 * Adds list table columns and meta to a taxonomy registered elsewhere,
 * e.g. by WordPress or another plugin.
 *
 * @extends Object_Builder<Term_Meta_Builder>
 */
final class Taxonomy_Extension_Builder extends Object_Builder
{
	/**
	 * @param non-empty-lowercase-string $name
	 */
	public function __construct(
		string $name,
		Column_Builder_Factory $column_factory,
		private Object_Meta_Builder_Factory $meta_factory
	) {
		parent::__construct( $name, $column_factory );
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

	public function build(): Taxonomy_Extension
	{
		$meta = $this->build_meta();

		return new Taxonomy_Extension( $this->name, $meta, $this->build_columns( $meta ) );
	}

	protected function create_meta_builder( string $key ): Term_Meta_Builder
	{
		return $this->meta_factory->create_builder( Term_Meta_Builder::class, $key );
	}
}

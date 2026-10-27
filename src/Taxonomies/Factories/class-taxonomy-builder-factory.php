<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Factories;

use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Factories\Column_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Args_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Validators\Name_Validator;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Factories\Object_Meta_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders\Taxonomy_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders\Taxonomy_Extension_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders\Taxonomy_Capabilities_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders\Taxonomy_Default_Term_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders\Taxonomy_Labels_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders\Taxonomy_Rewrite_Builder;

final class Taxonomy_Builder_Factory
{
	public function __construct(
		private Name_Validator $name_validator,
		private Object_Meta_Builder_Factory $meta_factory,
		private Column_Builder_Factory $column_factory
	) {}

	public function create( string $name ): Taxonomy_Builder
	{
		$this->name_validator->validate( $name );

		return new Taxonomy_Builder(
			$name,
			new Args_Builder( $name ),
			$this->column_factory,
			$this->meta_factory,
			$this->labels_builder(),
			$this->capabilities_builder(),
			$this->rewrite_builder(),
			$this->default_term_builder()
		);
	}

	public function create_extension( string $name ): Taxonomy_Extension_Builder
	{
		$this->name_validator->validate_key( $name );

		return new Taxonomy_Extension_Builder( $name, $this->column_factory, $this->meta_factory );
	}

	private function labels_builder(): Taxonomy_Labels_Builder
	{
		return new Taxonomy_Labels_Builder(
			new Args_Builder( 'labels' )
		);
	}

	private function capabilities_builder(): Taxonomy_Capabilities_Builder
	{
		return new Taxonomy_Capabilities_Builder(
			new Args_Builder( 'capabilities' )
		);
	}

	private function rewrite_builder(): Taxonomy_Rewrite_Builder
	{
		return new Taxonomy_Rewrite_Builder(
			new Args_Builder( 'rewrite' )
		);
	}

	private function default_term_builder(): Taxonomy_Default_Term_Builder
	{
		return new Taxonomy_Default_Term_Builder(
			new Args_Builder( 'default_term' )
		);
	}
}

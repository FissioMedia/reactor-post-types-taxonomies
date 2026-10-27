<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Factories;

use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Factories\Column_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Args_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Validators\Name_Validator;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Factories\Object_Meta_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders\Post_Type_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders\Post_Type_Extension_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders\Post_Type_Capabilities_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders\Post_Type_Labels_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders\Post_Type_Rewrite_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders\Post_Type_Supports_Builder;

final class Post_Type_Builder_Factory
{
	public function __construct(
		private Name_Validator $name_validator,
		private Object_Meta_Builder_Factory $meta_factory,
		private Column_Builder_Factory $column_factory
	) {}

	public function create( string $name ): Post_Type_Builder
	{
		$this->name_validator->validate( $name );

		return new Post_Type_Builder(
			$name,
			new Args_Builder( $name ),
			$this->column_factory,
			$this->meta_factory,
			$this->labels_builder(),
			$this->capabilities_builder(),
			$this->supports_builder(),
			$this->rewrite_builder()
		);
	}

	public function create_extension( string $name ): Post_Type_Extension_Builder
	{
		$this->name_validator->validate_key( $name );

		return new Post_Type_Extension_Builder( $name, $this->column_factory, $this->meta_factory );
	}

	private function labels_builder(): Post_Type_Labels_Builder
	{
		return new Post_Type_Labels_Builder(
			new Args_Builder( 'labels' )
		);
	}

	private function capabilities_builder(): Post_Type_Capabilities_Builder
	{
		return new Post_Type_Capabilities_Builder(
			new Args_Builder( 'capabilities' )
		);
	}

	private function supports_builder(): Post_Type_Supports_Builder
	{
		return new Post_Type_Supports_Builder(
			new Args_Builder( 'supports' )
		);
	}

	private function rewrite_builder(): Post_Type_Rewrite_Builder
	{
		return new Post_Type_Rewrite_Builder(
			new Args_Builder( 'rewrite' )
		);
	}
}

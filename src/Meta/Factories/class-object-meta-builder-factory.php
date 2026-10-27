<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Meta\Factories;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Args_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Builders\Object_Meta_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Builders\Object_Schema_Builder;

final class Object_Meta_Builder_Factory
{
	public function __construct(
		private Schema_Builder_Factory $schema_factory
	) {}

	/**
	 * @template TMeta of Object_Meta_Builder
	 * @param class-string<TMeta> $type
	 * @return TMeta
	 */
	public function create_builder( string $type, string $key ): Object_Meta_Builder
	{
		return new $type(
			new Args_Builder( $key ),
			new Args_Builder( 'show_in_rest' ),
			new Object_Schema_Builder( $this->schema_factory )
		);
	}
}

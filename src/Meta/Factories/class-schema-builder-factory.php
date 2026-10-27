<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Meta\Factories;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Args_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Builders\Schema_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Builders\Schema_Field_Builder;

final class Schema_Builder_Factory
{
	public function create_builder( string $key ): Schema_Builder
	{
		return new Schema_Builder(
			$this,
			new Args_Builder( $key )
		);
	}

	public function create_field( string $key ): Schema_Field_Builder
	{
		return new Schema_Field_Builder(
			new Args_Builder( $key )
		);
	}
}

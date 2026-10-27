<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Columns\Factories;

use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Builders\Column_Builder;

final class Column_Builder_Factory
{
	public function __construct(
		private Column_Position_Factory $position
	) {}

	public function create_builder( string $key, string $label ): Column_Builder
	{
		return new Column_Builder( $this->position, $key, $label );
	}
}

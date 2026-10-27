<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Columns\Factories;

use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Positions\Column_Position_Interface;
use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Positions\Column_Position_After;
use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Positions\Column_Position_Append;
use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Positions\Column_Position_Before;
use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Positions\Column_Position_First;
use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Positions\Column_Position_Last;
use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Positions\Column_Position_Removed;

final class Column_Position_Factory
{
	public function after( string $key, string $label, string $value ): Column_Position_Interface
	{
		return new Column_Position_After( $key, $label, $value );
	}

	public function append( string $key, string $label ): Column_Position_Interface
	{
		return new Column_Position_Append( $key, $label );
	}

	public function before( string $key, string $label, string $value ): Column_Position_Interface
	{
		return new Column_Position_Before( $key, $label, $value );
	}

	public function first( string $key, string $label ): Column_Position_Interface
	{
		return new Column_Position_First( $key, $label );
	}

	public function last( string $key, string $label ): Column_Position_Interface
	{
		return new Column_Position_Last( $key, $label );
	}

	public function remove( string $key ): Column_Position_Interface
	{
		return new Column_Position_Removed( $key );
	}
}

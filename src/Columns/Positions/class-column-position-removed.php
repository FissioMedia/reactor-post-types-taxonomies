<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Columns\Positions;

final class Column_Position_Removed implements Column_Position_Interface
{
	public function __construct(
		private string $key
	) {}

	public function handling_order(): int
	{
		return 1;
	}

	/**
	 * @param array<string, string> $columns
	 * @return array<string, string>
	 */
	public function visit_columns( array $columns ): array
	{
		if ( isset( $columns[$this->key] ) ) {
			unset( $columns[$this->key] );
		}

		return $columns;
	}
}

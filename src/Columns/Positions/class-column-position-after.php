<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Columns\Positions;

final class Column_Position_After implements Column_Position_Interface
{
	public function __construct(
		private string $key,
		private string $label,
		private string $after
	) {}

	public function handling_order(): int
	{
		return 6;
	}

	/**
	 * @param array<string, string> $columns
	 * @return array<string, string>
	 */
	public function visit_columns( array $columns ): array
	{
		$index = array_flip( array_keys( $columns ) );

		if ( isset( $index[$this->after] ) ) {
			$keys = array_keys( $columns );
			$values = array_values( $columns );

			array_splice( $keys, $index[$this->after] + 1, 0, array( $this->key ) );
			array_splice( $values, $index[$this->after] + 1, 0, array( $this->label ) );

			return array_combine( $keys, $values );
		}

		return $columns;
	}
}

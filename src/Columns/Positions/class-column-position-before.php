<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Columns\Positions;

final class Column_Position_Before implements Column_Position_Interface
{
	public function __construct(
		private string $key,
		private string $label,
		private string $before
	) {}

	public function handling_order(): int
	{
		return 5;
	}

	/**
	 * @param array<string, string> $columns
	 * @return array<string, string>
	 */
	public function visit_columns( array $columns ): array
	{
		$index = array_flip( array_keys( $columns ) );

		if ( isset( $index[$this->before] ) ) {
			$keys = array_keys( $columns );
			$values = array_values( $columns );

			array_splice( $keys, $index[$this->before], 0, array( $this->key ) );
			array_splice( $values, $index[$this->before], 0, array( $this->label ) );

			return array_combine( $keys, $values );
		}

		return $columns;
	}
}

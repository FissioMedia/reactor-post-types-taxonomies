<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Columns\Positions;

final class Column_Position_Append implements Column_Position_Interface
{
	public function __construct(
		private string $key,
		private string $label
	) {}

	public function handling_order(): int
	{
		return 2;
	}

	/**
	 * @param array<string, string> $columns
	 * @return array<string, string>
	 */
	public function visit_columns( array $columns ): array
	{
		return $columns + array( $this->key => $this->label );
	}
}

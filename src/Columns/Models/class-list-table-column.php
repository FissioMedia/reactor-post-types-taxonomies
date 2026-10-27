<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Columns\Models;

use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Positions\Column_Position_Interface;
use Closure;

final readonly class List_Table_Column
{
	/**
	 * @param Closure(int): void $callback
	 * @param array<int, string|bool> $sorting
	 */
	public function __construct(
		private string $key,
		private Column_Position_Interface $position,
		private Closure $callback,
		private array $sorting,
		private bool $primary = false,
		private ?Meta_Sort $meta_sort = null
	) {}

	public function key(): string
	{
		return $this->key;
	}

	public function meta_sort(): ?Meta_Sort
	{
		return $this->meta_sort;
	}

	public function is_primary(): bool
	{
		return $this->primary;
	}

	public function handling_order(): int
	{
		return $this->position->handling_order();
	}

	/**
	 * @param array<string, string> $columns
	 * @return array<string, string>
	 */
	public function visit_columns( array $columns ): array
	{
		return $this->position->visit_columns( $columns );
	}

	public function render( int $object_id ): void
	{
		call_user_func( $this->callback, $object_id );
	}

	/**
	 * @param array<string, string|array<int, string|bool>> $columns
	 * @return array<string, string|array<int, string|bool>>
	 */
	public function visit_sortable_columns( array $columns ): array
	{
		if ( $this->sorting ) {
			$columns[$this->key] = $this->sorting;
		}

		return $columns;
	}
}

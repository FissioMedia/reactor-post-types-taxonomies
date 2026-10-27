<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Columns\Models;

final readonly class List_Table_Columns
{
	/**
	 * @var array<string, List_Table_Column>
	 */
	private array $columns;

	public function __construct( List_Table_Column ...$columns )
	{
		usort( $columns, array( $this, 'sort_columns' ) );

		$keyed = array();

		foreach ( $columns as $column ) {
			$keyed[$column->key()] = $column;
		}

		$this->columns = $keyed;
	}

	private function sort_columns( List_Table_Column $a, List_Table_Column $b ): int
	{
		return $a->handling_order() <=> $b->handling_order();
	}

	/**
	 * @param array<string, string> $columns
	 * @return array<string, string>
	 */
	public function visit_columns( array $columns ): array
	{
		return array_reduce(
			$this->columns,
			fn( array $cols, List_Table_Column $column ) => $column->visit_columns( $cols ),
			$columns
		);
	}

	public function render_column( string $key, int $object_id ): void
	{
		if ( isset( $this->columns[$key] ) ) {
			$this->columns[$key]->render( $object_id );
		}
	}

	/**
	 * @param array<string, string|array<int, string|bool>> $columns
	 * @return array<string, string|array<int, string|bool>>
	 */
	public function visit_sortable_columns( array $columns ): array
	{
		return array_reduce(
			$this->columns,
			fn( array $cols, List_Table_Column $column ) => $column->visit_sortable_columns( $cols ),
			$columns
		);
	}

	/**
	 * The meta sort of the column sorted by the given orderby query var.
	 */
	public function meta_sort( string $orderby ): ?Meta_Sort
	{
		return isset( $this->columns[$orderby] ) ? $this->columns[$orderby]->meta_sort() : null;
	}

	public function sorts_by_meta(): bool
	{
		foreach ( $this->columns as $column ) {
			if ( $column->meta_sort() ) {
				return true;
			}
		}

		return false;
	}

	public function primary_column( string $default ): string
	{
		foreach ( $this->columns as $key => $column ) {
			if ( $column->is_primary() ) {
				return $key;
			}
		}

		return $default;
	}
}

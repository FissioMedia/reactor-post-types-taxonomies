<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Columns\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Factories\Column_Position_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Models\List_Table_Column;
use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Models\Meta_Sort;
use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Positions\Column_Position_Interface;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Models\Meta_Config;

final class Column_Builder
{
	private Column_Position_Interface $position;
	private bool $primary;
	private ?string $sort_meta_key;

	/**
	 * @var \Closure(int): void
	 */
	private \Closure $callback;

	/**
	 * @var array<int, string|bool>
	 */
	private array $sorting;

	public function __construct(
		private Column_Position_Factory $position_factory,
		private string $key,
		private string $label
	) {
		$this->primary = false;
		$this->position = $this->position_factory->append( $this->key, $this->label );
		$this->sorting = array();
		$this->sort_meta_key = null;

		$this->callback( function( int $object_id ): void {} );
	}

	public function after( string $value ): self
	{
		$this->position = $this->position_factory->after( $this->key, $this->label, $value );

		return $this;
	}

	public function before( string $value ): self
	{
		$this->position = $this->position_factory->before( $this->key, $this->label, $value );

		return $this;
	}

	public function first(): self
	{
		$this->position = $this->position_factory->first( $this->key, $this->label );

		return $this;
	}

	public function last(): self
	{
		$this->position = $this->position_factory->last( $this->key, $this->label );

		return $this;
	}

	public function remove(): self
	{
		$this->position = $this->position_factory->remove( $this->key );

		return $this;
	}

	/**
	 * Renders the column by printing, receives the post or term id.
	 *
	 * @param callable(int): void $callback
	 */
	public function callback( callable $callback ): self
	{
		$this->callback = \Closure::fromCallable( $callback );

		return $this;
	}

	public function primary(): self
	{
		$this->primary = true;

		return $this;
	}

	/**
	 * Sorts the column by the meta with the column's key, numerically when
	 * that meta is registered as an integer or number.
	 */
	public function sortable(): self
	{
		$this->sorting[0] = $this->key;
		$this->sort_meta_key ??= $this->key;

		return $this;
	}

	/**
	 * Sorts the column by the meta with another key than the column's.
	 */
	public function sort_by_meta( string $meta_key ): self
	{
		$this->sort_meta_key = $meta_key;

		return $this->sortable();
	}

	public function initial_sort( bool $value ): self
	{
		$this->sorting[1] = $value;

		return $this;
	}

	public function sort_label( string $value ): self
	{
		$this->sorting[2] = $value;

		return $this;
	}

	public function sorted_description( string $value ): self
	{
		$this->sorting[3] = $value;

		return $this;
	}

	public function initial_order( string $value ): self
	{
		$value = strtolower( $value );
		$value = ( 'asc' === $value || 'desc' === $value ) ? $value : 'asc';

		$this->sorting[4] = $value;

		return $this;
	}

	/**
	 * @param Meta_Config $meta Meta of the same post type or taxonomy, for the sort type.
	 */
	public function build( Meta_Config $meta ): List_Table_Column
	{
		return new List_Table_Column(
			$this->key,
			$this->position,
			$this->callback,
			$this->determine_sorting(),
			$this->primary,
			$this->meta_sort( $meta )
		);
	}

	private function meta_sort( Meta_Config $meta ): ?Meta_Sort
	{
		return null === $this->sort_meta_key
			? null
			: new Meta_Sort( $this->sort_meta_key, $meta->is_numeric( $this->sort_meta_key ) );
	}

	/**
	 * WP_List_Table reads sortable columns as a list where the first item
	 * is the orderby value, so any sorting option implies sortable().
	 *
	 * @return array<int, string|bool>
	 */
	private function determine_sorting(): array
	{
		if ( $this->sorting && ! isset( $this->sorting[0] ) ) {
			$this->sortable();
		}

		ksort( $this->sorting );

		return $this->sorting;
	}
}

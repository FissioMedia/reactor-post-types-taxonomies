<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Columns\Models;

/**
 * Sorts a list table column by a meta value, as WP_Query and WP_Term_Query
 * understand it: a named meta query clause to order by.
 *
 * Ordering by meta_key alone drops the items without the meta, so the
 * clause also matches items where the meta does not exist.
 */
final readonly class Meta_Sort
{
	private const CLAUSE = 'reactor_sort';

	public function __construct(
		private string $meta_key,
		private bool $numeric
	) {}

	public function orderby(): string
	{
		return self::CLAUSE;
	}

	/**
	 * Adds the sort clause to the meta query already in the query vars.
	 *
	 * @return array<int|string, mixed>
	 */
	public function merge_meta_query( mixed $meta_query ): array
	{
		if ( ! is_array( $meta_query ) || ! $meta_query ) {
			return $this->meta_query();
		}

		return array(
			'relation' => 'AND',
			$meta_query,
			$this->meta_query(),
		);
	}

	/**
	 * @return array<string, mixed>
	 */
	private function meta_query(): array
	{
		return array(
			'relation' => 'OR',
			self::CLAUSE => array(
				'key' => $this->meta_key,
				'compare' => 'EXISTS',
				'type' => $this->numeric ? 'NUMERIC' : 'CHAR',
			),
			self::CLAUSE . '_missing' => array(
				'key' => $this->meta_key,
				'compare' => 'NOT EXISTS',
			),
		);
	}
}

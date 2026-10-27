<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Models;

use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Models\List_Table_Columns;
use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Models\Meta_Sort;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Models\Meta_Config;

/**
 * Meta and list table columns of a post type, either registered by this
 * plugin or registered elsewhere and extended.
 */
final readonly class Post_Type_Extension
{
	/**
	 * @param non-empty-lowercase-string $name
	 */
	public function __construct(
		private string $name,
		private Meta_Config $meta,
		private List_Table_Columns $columns
	) {}

	/**
	 * @return non-empty-lowercase-string
	 */
	public function name(): string
	{
		return $this->name;
	}

	/**
	 * @return array<string, array<string, mixed>>
	 */
	public function post_meta(): array
	{
		return $this->meta->toArray();
	}

	public function has_post_meta(): bool
	{
		return (bool) $this->meta->toArray();
	}

	/**
	 * @param array<string, string> $columns
	 * @return array<string, string>
	 */
	public function visit_columns( array $columns ): array
	{
		return $this->columns->visit_columns( $columns );
	}

	public function render_column( string $column_name, int $post_id ): void
	{
		$this->columns->render_column( $column_name, $post_id );
	}

	/**
	 * @param array<string, string|array<int, string|bool>> $columns
	 * @return array<string, string|array<int, string|bool>>
	 */
	public function visit_sortable_columns( array $columns ): array
	{
		return $this->columns->visit_sortable_columns( $columns );
	}

	public function meta_sort( string $orderby ): ?Meta_Sort
	{
		return $this->columns->meta_sort( $orderby );
	}

	public function sorts_by_meta(): bool
	{
		return $this->columns->sorts_by_meta();
	}

	public function primary_column( string $default ): string
	{
		return $this->columns->primary_column( $default );
	}
}

<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Models;

final readonly class Taxonomy_Config
{
	/**
	 * @param non-empty-lowercase-string $name
	 * @param list<string> $object_types
	 * @param array<string, mixed> $args
	 */
	public function __construct(
		private string $name,
		private array $object_types,
		private array $args,
		private bool $manage_posts_filter,
	) {}

	/**
	 * @return non-empty-lowercase-string
	 */
	public function name(): string
	{
		return $this->name;
	}

	/**
	 * @return list<string>
	 */
	public function object_types(): array
	{
		return $this->object_types;
	}

	public function manage_posts_filter(): bool
	{
		return $this->manage_posts_filter;
	}

	/**
	 * @return array<string, mixed>
	 */
	public function toArray(): array
	{
		return $this->args;
	}
}

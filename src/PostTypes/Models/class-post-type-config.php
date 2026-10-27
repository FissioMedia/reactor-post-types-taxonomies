<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Models;

final readonly class Post_Type_Config
{
	/**
	 * @param non-empty-lowercase-string $name
	 * @param array<string, mixed> $args
	 */
	public function __construct(
		private string $name,
		private array $args
	) {}

	/**
	 * @return non-empty-lowercase-string
	 */
	public function name(): string
	{
		return $this->name;
	}

	/**
	 * @return array<string, mixed>
	 */
	public function toArray(): array
	{
		return $this->args;
	}
}

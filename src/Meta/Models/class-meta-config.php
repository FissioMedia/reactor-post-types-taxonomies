<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Meta\Models;

final readonly class Meta_Config
{
	/**
	 * @param array<string, array<string, mixed>> $config
	 */
	public function __construct(
		private array $config
	) {}

	/**
	 * @return array<string, array<string, mixed>>
	 */
	public function toArray(): array
	{
		return $this->config;
	}

	/**
	 * Whether the meta is registered with a numeric type.
	 */
	public function is_numeric( string $meta_key ): bool
	{
		$type = $this->config[$meta_key]['type'] ?? null;

		return 'integer' === $type || 'number' === $type;
	}
}

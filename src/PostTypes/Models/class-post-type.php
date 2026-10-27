<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Models;

/**
 * A post type registered by this plugin: its registration args and its
 * meta and list table columns.
 */
final readonly class Post_Type
{
	public function __construct(
		private Post_Type_Config $config,
		private Post_Type_Extension $extension
	) {}

	/**
	 * @return non-empty-lowercase-string
	 */
	public function name(): string
	{
		return $this->config->name();
	}

	/**
	 * @return array<string, mixed>
	 */
	public function args(): array
	{
		return $this->config->toArray();
	}

	public function extension(): Post_Type_Extension
	{
		return $this->extension;
	}
}

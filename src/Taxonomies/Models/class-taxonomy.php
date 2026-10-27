<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Models;

/**
 * A taxonomy registered by this plugin: its object types, registration
 * args and admin filter, and its meta and list table columns.
 */
final readonly class Taxonomy
{
	public function __construct(
		private Taxonomy_Config $config,
		private Taxonomy_Extension $extension
	) {}

	/**
	 * @return non-empty-lowercase-string
	 */
	public function name(): string
	{
		return $this->config->name();
	}

	/**
	 * @return list<string>
	 */
	public function object_types(): array
	{
		return $this->config->object_types();
	}

	public function manage_posts_filter(): bool
	{
		return $this->config->manage_posts_filter();
	}

	/**
	 * @return array<string, mixed>
	 */
	public function args(): array
	{
		return $this->config->toArray();
	}

	public function extension(): Taxonomy_Extension
	{
		return $this->extension;
	}
}

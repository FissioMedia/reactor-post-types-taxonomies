<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Hooks;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Factories\Provider_Factory;

final class Hooks_Factory
{
	public function __construct(
		private Provider_Factory $providers,
		private Error_Reporter $errors
	) {}

	/**
	 * @return list<Hooks_Interface>
	 */
	public function create_hooks(): array
	{
		return array(
			$this->post_types_hooks(),
			$this->taxonomies_hooks(),
		);
	}

	private function post_types_hooks(): Post_Types_Hooks
	{
		return new Post_Types_Hooks( $this->providers->post_types(), $this->errors );
	}

	private function taxonomies_hooks(): Taxonomies_Hooks
	{
		return new Taxonomies_Hooks( $this->providers->taxonomies(), $this->errors );
	}
}

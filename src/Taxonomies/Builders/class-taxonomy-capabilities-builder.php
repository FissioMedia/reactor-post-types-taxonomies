<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Args\Arg;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Arg_Builder_Interface;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Args_Builder;

final class Taxonomy_Capabilities_Builder implements Arg_Builder_Interface
{
	public function __construct(
		private Args_Builder $args
	) {}

	public function manage_terms( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function edit_terms( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function delete_terms( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function assign_terms( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function build(): Arg
	{
		return $this->args->build();
	}

	private function add_capability( string $name, string $text ): self
	{
		$this->args->set( $name, $text );

		return $this;
	}
}

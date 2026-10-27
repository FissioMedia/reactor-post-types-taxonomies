<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Args\Arg;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Arg_Builder_Interface;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Args_Builder;

final class Taxonomy_Default_Term_Builder implements Arg_Builder_Interface
{
	public function __construct(
		private Args_Builder $args
	) {}

	public function name( string $text ): self
	{
		return $this->append_arg( __FUNCTION__, $text );
	}

	public function slug( string $text ): self
	{
		return $this->append_arg( __FUNCTION__, $text );
	}

	public function description( string $text ): self
	{
		return $this->append_arg( __FUNCTION__, $text );
	}

	public function build(): Arg
	{
		return $this->args->build();
	}

	private function append_arg( string $name, string $text ): self
	{
		$this->args->set( $name, $text );

		return $this;
	}
}

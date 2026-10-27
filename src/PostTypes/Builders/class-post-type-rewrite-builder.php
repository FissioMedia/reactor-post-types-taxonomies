<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Rewrite_Builder;

final class Post_Type_Rewrite_Builder extends Rewrite_Builder
{
	public function feeds( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function pages( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}
}

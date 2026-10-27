<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Builders\Object_Meta_Builder;

final class Post_Meta_Builder extends Object_Meta_Builder
{
	public function revisions_enabled( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}
}

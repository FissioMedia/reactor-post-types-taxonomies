<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Rewrite_Builder;

final class Taxonomy_Rewrite_Builder extends Rewrite_Builder
{
	public function hierarchical( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}
}

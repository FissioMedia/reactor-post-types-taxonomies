<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Args\Arg;

interface Arg_Builder_Interface
{
	/**
	 * @return Arg<mixed>
	 */
	public function build(): Arg;
}

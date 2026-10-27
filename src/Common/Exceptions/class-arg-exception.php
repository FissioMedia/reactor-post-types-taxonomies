<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Common\Exceptions;

final class Arg_Exception extends \InvalidArgumentException
{
	public static function has_method( string $key ): self
	{
		return new self( sprintf(
			'Use %1$s() instead of arg( \'%1$s\' ), it checks the value type.',
			$key
		) );
	}
}

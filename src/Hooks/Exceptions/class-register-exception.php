<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Hooks\Exceptions;

final class Register_Exception extends \DomainException
{
	public static function post_type( string $name, string $message ): self
	{
		return new self( sprintf( 'Failed to register post type "%1$s": %2$s', $name, $message ) );
	}

	public static function taxonomy( string $name, string $message ): self
	{
		return new self( sprintf( 'Failed to register taxonomy "%1$s": %2$s', $name, $message ) );
	}
}

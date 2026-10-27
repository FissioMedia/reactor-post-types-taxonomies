<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Common\Exceptions;

final class Name_Exception extends \InvalidArgumentException
{
	public static function name_required(): self
	{
		return new self( 'Name required.' );
	}

	public static function reserved_name( string $name ): self
	{
		return new self( sprintf( '"%s" is a reserved name and cannot be used to register a post type or a taxonomy.', $name ) );
	}

	public static function built_in( string $name, string $extend_method ): self
	{
		return new self( sprintf(
			'"%1$s" is registered by WordPress. Use %2$s( \'%1$s\' ) to add columns or meta to it.',
			$name,
			$extend_method
		) );
	}

	public static function invalid_characters( string $name ): self
	{
		return new self( sprintf( '"%s" may only contain lowercase alphanumeric characters, dashes and underscores.', $name ) );
	}

	public static function too_long( string $name, int $max_length ): self
	{
		return new self( sprintf( '"%1$s" exceeds the maximum length of %2$d characters.', $name, $max_length ) );
	}
}

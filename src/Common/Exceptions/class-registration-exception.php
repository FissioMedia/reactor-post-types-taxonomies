<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Common\Exceptions;

final class Registration_Exception extends \LogicException
{
	public static function post_type_too_late( string $name ): self
	{
		return new self( sprintf(
			'Post type "%s" was registered after the post types were built. Register it on the "reactor_post_types_init" action.',
			$name
		) );
	}

	public static function post_type_registered( string $name ): self
	{
		return new self( sprintf(
			'Post type "%s" is registered with register_post_type(). Add its columns and meta there instead of extending it.',
			$name
		) );
	}

	public static function post_type_extended( string $name ): self
	{
		return new self( sprintf(
			'Post type "%s" is extended with extend_post_type() and cannot also be registered.',
			$name
		) );
	}

	public static function taxonomy_registered( string $name ): self
	{
		return new self( sprintf(
			'Taxonomy "%s" is registered with register(). Add its columns and meta there instead of extending it.',
			$name
		) );
	}

	public static function taxonomy_extended( string $name ): self
	{
		return new self( sprintf(
			'Taxonomy "%s" is extended with extend() and cannot also be registered.',
			$name
		) );
	}

	public static function taxonomy_too_late( string $name ): self
	{
		return new self( sprintf(
			'Taxonomy "%s" was registered after the taxonomies were built. Register it on the "reactor_taxonomies_init" action.',
			$name
		) );
	}
}

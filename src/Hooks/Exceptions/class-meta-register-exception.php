<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Hooks\Exceptions;

final class Meta_Register_Exception extends \DomainException
{
	public static function post_meta( string $meta_key, string $post_type, \Throwable $previous ): self
	{
		return new self(
			message: sprintf( 'Failed to register meta key "%1$s" for post type "%2$s".', $meta_key, $post_type ),
			previous: $previous
		);
	}

	public static function term_meta( string $meta_key, string $taxonomy, \Throwable $previous ): self
	{
		return new self(
			message: sprintf( 'Failed to register meta key "%1$s" for taxonomy "%2$s".', $meta_key, $taxonomy ),
			previous: $previous
		);
	}

	public static function doing_it_wrong( string $message ): self
	{
		return new self( $message );
	}
}

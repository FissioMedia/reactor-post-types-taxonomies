<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Common\Validators;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Exceptions\Name_Exception;

/**
 * Validates post type and taxonomy keys as register_post_type() and
 * register_taxonomy() expect them, i.e. sanitize_key() safe, short enough
 * and not taken by WordPress.
 */
final class Name_Validator
{
	/**
	 * @param list<string> $built_in_names Types registered by WordPress, which can be extended instead.
	 * @param list<string> $reserved_names Names reserved by WordPress, e.g. for query vars.
	 * @param string $extend_method Builder method to extend a built-in type with, for the error message.
	 */
	public function __construct(
		private int $max_length,
		private array $built_in_names,
		private array $reserved_names,
		private string $extend_method
	) {}

	/**
	 * Validates the name of a type to register.
	 *
	 * @phpstan-assert non-empty-lowercase-string $name
	 */
	public function validate( string $name ): void
	{
		$this->validate_key( $name );

		if ( strlen( $name ) > $this->max_length ) {
			throw Name_Exception::too_long( $name, $this->max_length );
		}

		if ( in_array( $name, $this->built_in_names, true ) ) {
			throw Name_Exception::built_in( $name, $this->extend_method );
		}

		if ( in_array( $name, $this->reserved_names, true ) ) {
			throw Name_Exception::reserved_name( $name );
		}
	}

	/**
	 * Validates the name of an existing type to extend.
	 *
	 * @phpstan-assert non-empty-lowercase-string $name
	 */
	public function validate_key( string $name ): void
	{
		if ( '' === $name ) {
			throw Name_Exception::name_required();
		}

		if ( ! preg_match( '/^[a-z0-9_-]+$/', $name ) ) {
			throw Name_Exception::invalid_characters( $name );
		}
	}
}

<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Meta\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Args\Arg;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Arg_Builder_Interface;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Args_Builder;

/**
 * Args shared by register_post_meta() and register_term_meta(), see
 * https://developer.wordpress.org/reference/functions/register_meta/
 *
 * One of the few inheritance hierarchies in the plugin, closed by final
 * subclasses: inheriting the fluent methods keeps them returning the
 * concrete builder (static), which forwarding methods would not.
 */
abstract class Object_Meta_Builder implements Arg_Builder_Interface
{
	public function __construct(
		protected Args_Builder $args,
		private Args_Builder $rest,
		private Object_Schema_Builder $schema
	) {}

	public function string(): static
	{
		return $this->type( __FUNCTION__ );
	}

	public function boolean(): static
	{
		return $this->type( __FUNCTION__ );
	}

	public function integer(): static
	{
		return $this->type( __FUNCTION__ );
	}

	public function number(): static
	{
		return $this->type( __FUNCTION__ );
	}

	public function array(): static
	{
		return $this->type( __FUNCTION__ );
	}

	public function object(): static
	{
		return $this->type( __FUNCTION__ );
	}

	public function label( string $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function description( string $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function single( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function default( mixed $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	/**
	 * @param callable(mixed, string, string): mixed $value
	 */
	public function sanitize_callback( callable $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	/**
	 * @param callable(bool, string, int, int, string, array<int, string>): bool $value
	 */
	public function auth_callback( callable $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function show_in_rest( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	/**
	 * @param callable(mixed, \WP_REST_Request, array<string, mixed>): mixed $value
	 */
	public function prepare_callback( callable $value ): static
	{
		$this->rest->set( __FUNCTION__, $value );

		return $this;
	}

	/**
	 * @param callable(Object_Schema_Builder): mixed $configure
	 */
	public function schema( callable $configure ): static
	{
		call_user_func( $configure, $this->schema );

		return $this;
	}

	/**
	 * Schema and prepare_callback are show_in_rest options, so when either
	 * is set the show_in_rest array replaces the show_in_rest boolean,
	 * unless show_in_rest was explicitly disabled.
	 *
	 * @return Arg<array<string, mixed>>
	 */
	public function build(): Arg
	{
		if ( $this->rest_disabled() ) {
			return $this->args->build();
		}

		$schema = $this->schema->build();

		if ( $schema->value() ) {
			$this->rest->append( $schema );
		}

		if ( $this->rest->count() ) {
			$this->args->append( $this->rest->build() );
		}

		return $this->args->build();
	}

	private function rest_disabled(): bool
	{
		return false === $this->args->get( 'show_in_rest' );
	}

	private function type( string $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}
}

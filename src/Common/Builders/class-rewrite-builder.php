<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Args\Arg;

/**
 * Rewrite is either a bool or an array of options, see the post type and
 * taxonomy subclasses for the options specific to each.
 *
 * One of the few inheritance hierarchies in the plugin, closed by final
 * subclasses: inheriting the fluent methods keeps them returning the
 * concrete builder (static), which forwarding methods would not.
 */
abstract class Rewrite_Builder implements Arg_Builder_Interface
{
	private bool $disabled;

	public function __construct(
		protected Args_Builder $args
	) {
		$this->disabled = false;
	}

	public function disabled(): static
	{
		$this->disabled = true;

		return $this;
	}

	public function slug( string $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function with_front( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function ep_mask( int $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	/**
	 * @return Arg<bool|array<string, mixed>>
	 */
	public function build(): Arg
	{
		if ( $this->disabled ) {
			return new Arg( $this->args->key(), false );
		}

		return $this->args->count()
			? $this->args->build()
			: new Arg( $this->args->key(), true );
	}
}

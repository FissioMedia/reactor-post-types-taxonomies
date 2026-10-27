<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Args\Arg;

/**
 * Collects the args of one array argument. The value types are enforced
 * by the typed methods of the builders using it.
 */
final class Args_Builder implements Arg_Builder_Interface
{
	/**
	 * @var array<string, mixed>
	 */
	private array $args;

	public function __construct(
		private string $key
	) {
		$this->args = array();
	}

	public function key(): string
	{
		return $this->key;
	}

	public function count(): int
	{
		return count( $this->args );
	}

	public function get( string $key ): mixed
	{
		return $this->args[$key] ?? null;
	}

	public function set( string $key, mixed $value ): static
	{
		$this->args[$key] = $value;

		return $this;
	}

	/**
	 * @param Arg<mixed> $arg
	 */
	public function append( Arg $arg ): static
	{
		return $this->set( $arg->key(), $arg->value() );
	}

	/**
	 * @return Arg<array<string, mixed>>
	 */
	public function build(): Arg
	{
		return new Arg( $this->key, $this->args );
	}
}

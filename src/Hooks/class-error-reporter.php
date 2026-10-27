<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Hooks;

/**
 * Runs registration steps in isolation, so that a failing post type,
 * taxonomy or meta key is reported without stopping the rest.
 */
final class Error_Reporter
{
	/**
	 * @var \Closure(\Throwable): mixed
	 */
	private \Closure $handler;

	/**
	 * @param callable(\Throwable): mixed $handler
	 */
	public function __construct( callable $handler )
	{
		$this->handler = \Closure::fromCallable( $handler );
	}

	/**
	 * @param callable(): mixed $step
	 * @return bool Whether the step succeeded.
	 */
	public function attempt( callable $step ): bool
	{
		try {
			call_user_func( $step );

			return true;
		} catch ( \Throwable $error ) {
			call_user_func( $this->handler, $error );

			return false;
		}
	}
}

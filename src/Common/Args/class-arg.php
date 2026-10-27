<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Common\Args;

/**
 * A built registration argument, e.g. labels => array( ... ) or rewrite => false.
 *
 * @template-covariant TValue
 */
final readonly class Arg
{
	/**
	 * @param TValue $value
	 */
	public function __construct(
		private string $key,
		private mixed $value
	) {}

	public function key(): string
	{
		return $this->key;
	}

	/**
	 * @return TValue
	 */
	public function value(): mixed
	{
		return $this->value;
	}
}

<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Meta\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Args\Arg;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Arg_Builder_Interface;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Args_Builder;

final class Schema_Field_Builder implements Arg_Builder_Interface
{
	public function __construct(
		private Args_Builder $args
	) {}

	public function array(): self
	{
		return $this->type( __FUNCTION__ );
	}

	public function boolean(): self
	{
		return $this->type( __FUNCTION__ );
	}

	public function integer(): self
	{
		return $this->type( __FUNCTION__ );
	}

	public function number(): self
	{
		return $this->type( __FUNCTION__ );
	}

	public function object(): self
	{
		return $this->type( __FUNCTION__ );
	}

	public function string(): self
	{
		return $this->type( __FUNCTION__ );
	}

	public function hex_color(): self
	{
		return $this->format( __FUNCTION__ );
	}

	public function date_time(): self
	{
		return $this->format( __FUNCTION__ );
	}

	public function email(): self
	{
		return $this->format( __FUNCTION__ );
	}

	public function uri(): self
	{
		return $this->format( __FUNCTION__ );
	}

	public function ip(): self
	{
		return $this->format( __FUNCTION__ );
	}

	public function uuid(): self
	{
		return $this->format( __FUNCTION__ );
	}

	public function text_field(): self
	{
		return $this->format( __FUNCTION__ );
	}

	public function textarea_field(): self
	{
		return $this->format( __FUNCTION__ );
	}

	/**
	 * @return Arg<array<string, mixed>>
	 */
	public function build(): Arg
	{
		return $this->args->build();
	}

	private function type( string $value ): self
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	private function format( string $value ): self
	{
		$this->args->set(
			__FUNCTION__,
			str_replace( '_', '-', $value )
		);

		return $this;
	}
}

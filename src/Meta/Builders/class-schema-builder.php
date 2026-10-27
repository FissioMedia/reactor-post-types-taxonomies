<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Meta\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Args\Arg;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Arg_Builder_Interface;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Args_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Factories\Schema_Builder_Factory;

final class Schema_Builder implements Arg_Builder_Interface
{
	/**
	 * @var array<string, Schema_Builder>
	 */
	private array $children;

	public function __construct(
		private Schema_Builder_Factory $schema_factory,
		private Args_Builder $args
	) {
		$this->children = array();
	}

	public function array(): self
	{
		return $this->type( __FUNCTION__ );
	}

	public function object(): self
	{
		return $this->type( __FUNCTION__ );
	}

	public function value( string $key, mixed $value ): self
	{
		$this->args->set( $key, $value );

		return $this;
	}

	/**
	 * @param callable(Schema_Builder): mixed $configure
	 */
	public function child( string $key, callable $configure ): self
	{
		if ( ! isset( $this->children[$key] ) ) {
			$this->children[$key] = $this->schema_factory->create_builder( $key );
		}

		call_user_func( $configure, $this->children[$key] );

		return $this;
	}

	/**
	 * @param callable(Schema_Field_Builder): mixed $configure
	 */
	public function field( string $key, callable $configure ): self
	{
		$this->args->append(
			$this->create_field_builder( $key, $configure )->build()
		);

		return $this;
	}

	/**
	 * @return Arg<array<string, mixed>>
	 */
	public function build(): Arg
	{
		foreach ( $this->children as $child ) {
			$this->args->append( $child->build() );
		}

		return $this->args->build();
	}

	/**
	 * @param callable(Schema_Field_Builder): mixed $configure
	 */
	private function create_field_builder( string $key, callable $configure ): Schema_Field_Builder
	{
		$field = $this->schema_factory->create_field( $key );

		call_user_func( $configure, $field );

		return $field;
	}

	private function type( string $value ): self
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}
}

<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Meta\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Args\Arg;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Arg_Builder_Interface;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Factories\Schema_Builder_Factory;

// https://make.wordpress.org/core/2019/10/03/wp-5-3-supports-object-and-array-meta-types-in-the-rest-api/
// https://developer.wordpress.org/rest-api/extending-the-rest-api/schema/
// https://developer.wordpress.org/reference/functions/rest_sanitize_value_from_schema/
final class Object_Schema_Builder implements Arg_Builder_Interface
{
	private Schema_Builder $schema;

	public function __construct(
		private Schema_Builder_Factory $schema_factory
	) {
		$this->schema = $this->schema_factory->create_builder( 'schema' );
	}

	public function array(): self
	{
		$this->schema->array();

		return $this;
	}

	public function object(): self
	{
		$this->schema->object();

		return $this;
	}

	/**
	 * @param callable(Schema_Field_Builder): mixed $configure
	 */
	public function property( string $key, callable $configure ): self
	{
		$this->schema->child(
			'properties',
			fn( Schema_Builder $props ) => $props->field( $key, $configure )
		);

		return $this;
	}

	/**
	 * @param callable(Schema_Field_Builder): mixed $configure
	 */
	public function items( callable $configure ): self
	{
		$this->schema->field( 'items', $configure );

		return $this;
	}

	/**
	 * @param callable(Schema_Field_Builder): mixed $configure
	 */
	public function item_property( string $key, callable $configure ): self
	{
		$this->schema->child(
			'items',
			fn( Schema_Builder $items ) => $items->object()->child(
				'properties',
				fn( Schema_Builder $props ) => $props->field( $key, $configure )
			)
		);

		return $this;
	}

	public function unique_items( bool $value ): self
	{
		$this->schema->value( 'uniqueItems', $value );

		return $this;
	}

	/**
	 * @param callable(Schema_Field_Builder): mixed $configure
	 */
	public function additional_properties( callable $configure ): self
	{
		$this->schema->field( 'additionalProperties', $configure );

		return $this;
	}

	/**
	 * @return Arg<array<string, mixed>>
	 */
	public function build(): Arg
	{
		return $this->schema->build();
	}
}

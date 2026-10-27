<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Builders\Column_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Factories\Column_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Models\List_Table_Columns;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Builders\Object_Meta_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Models\Meta_Config;

/**
 * List table columns and meta of a post type or taxonomy, shared by the
 * builders that register a type and those that extend an existing one.
 *
 * One of the few inheritance hierarchies in the plugin, closed by final
 * subclasses: inheriting the fluent methods keeps them returning the
 * concrete builder (static), which forwarding methods would not.
 *
 * @template TMeta of Object_Meta_Builder
 */
abstract class Object_Builder
{
	/**
	 * @var array<string, Column_Builder>
	 */
	private array $columns;

	/**
	 * @var array<string, TMeta>
	 */
	private array $meta;

	/**
	 * @param non-empty-lowercase-string $name
	 */
	public function __construct(
		protected string $name,
		private Column_Builder_Factory $column_factory
	) {
		$this->columns = array();
		$this->meta = array();
	}

	/**
	 * @return TMeta
	 */
	abstract protected function create_meta_builder( string $key ): Object_Meta_Builder;

	/**
	 * @param callable(Column_Builder): mixed $configure
	 */
	protected function configure_column( string $key, string $label, callable $configure ): static
	{
		if ( ! isset( $this->columns[$key] ) ) {
			$this->columns[$key] = $this->column_factory->create_builder( $key, $label );
		}

		call_user_func( $configure, $this->columns[$key] );

		return $this;
	}

	protected function remove_column( string $key ): static
	{
		return $this->configure_column( $key, '', fn( Column_Builder $column ) => $column->remove() );
	}

	/**
	 * @param callable(TMeta): mixed $configure
	 */
	protected function configure_meta( string $key, callable $configure ): static
	{
		if ( ! isset( $this->meta[$key] ) ) {
			$this->meta[$key] = $this->create_meta_builder( $key );
		}

		call_user_func( $configure, $this->meta[$key] );

		return $this;
	}

	protected function has_meta(): bool
	{
		return (bool) $this->meta;
	}

	protected function build_meta(): Meta_Config
	{
		return new Meta_Config(
			array_map( fn( Object_Meta_Builder $meta ) => $meta->build()->value(), $this->meta )
		);
	}

	protected function build_columns( Meta_Config $meta ): List_Table_Columns
	{
		return new List_Table_Columns(
			...array_values(
				array_map( fn( Column_Builder $column ) => $column->build( $meta ), $this->columns )
			)
		);
	}
}

<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Factories\Column_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Exceptions\Arg_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Builders\Object_Meta_Builder;

/**
 * Shared registration args of post type and taxonomy builders.
 *
 * One of the few inheritance hierarchies in the plugin, closed by final
 * subclasses: inheriting the fluent methods keeps them returning the
 * concrete builder (static), which forwarding methods would not.
 *
 * @template TMeta of Object_Meta_Builder
 * @extends Object_Builder<TMeta>
 */
abstract class Type_Builder extends Object_Builder
{
	/**
	 * @var array<class-string<Arg_Builder_Interface>, Arg_Builder_Interface>
	 */
	private array $configured;

	/**
	 * @param non-empty-lowercase-string $name
	 */
	public function __construct(
		string $name,
		protected Args_Builder $args,
		Column_Builder_Factory $column_factory
	) {
		parent::__construct( $name, $column_factory );

		$this->configured = array();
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

	public function public( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function hierarchical( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function publicly_queryable( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function show_ui( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function show_in_menu( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function show_in_nav_menus( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function show_in_rest( bool $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function rest_base( string $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function rest_namespace( string $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function rest_controller_class( string $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function query_var( string $value ): static
	{
		$this->args->set( __FUNCTION__, $value );

		return $this;
	}

	public function disable_query_var(): static
	{
		$this->args->set( 'query_var', false );

		return $this;
	}

	/**
	 * Sets a registration arg the builder has no method for, e.g. one added
	 * in a later WordPress version. Prefer the methods, which check the
	 * value type, this does not.
	 *
	 * @throws Arg_Exception When the builder has a method for the arg.
	 */
	public function arg( string $key, mixed $value ): static
	{
		if ( method_exists( $this, $key ) ) {
			throw Arg_Exception::has_method( $key );
		}

		$this->args->set( $key, $value );

		return $this;
	}

	protected function is_hierarchical(): bool
	{
		return true === $this->args->get( 'hierarchical' );
	}

	/**
	 * @template TBuilder of Arg_Builder_Interface
	 * @param TBuilder $builder
	 * @param callable(TBuilder): mixed $configure
	 */
	protected function configure( Arg_Builder_Interface $builder, callable $configure ): static
	{
		$this->configured[$builder::class] = $builder;

		call_user_func( $configure, $builder );

		return $this;
	}

	protected function is_configured( Arg_Builder_Interface $builder ): bool
	{
		return isset( $this->configured[$builder::class] );
	}

	/**
	 * @return array<string, mixed>
	 */
	protected function build_args(): array
	{
		foreach ( $this->configured as $builder ) {
			$this->args->append( $builder->build() );
		}

		return $this->args->build()->value();
	}
}

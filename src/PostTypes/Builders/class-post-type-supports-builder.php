<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Args\Arg;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Arg_Builder_Interface;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Args_Builder;

final class Post_Type_Supports_Builder implements Arg_Builder_Interface
{
	private bool $disabled;

	public function __construct(
		private Args_Builder $args
	) {
		$this->disabled = false;
	}

	public function disabled(): self
	{
		$this->disabled = true;

		return $this;
	}

	public function title(): self
	{
		return $this->add_support( __FUNCTION__ );
	}

	public function editor(): self
	{
		return $this->add_support( __FUNCTION__ );
	}

	public function comments(): self
	{
		return $this->add_support( __FUNCTION__ );
	}

	public function revisions(): self
	{
		return $this->add_support( __FUNCTION__ );
	}

	public function trackbacks(): self
	{
		return $this->add_support( __FUNCTION__ );
	}

	public function author(): self
	{
		return $this->add_support( __FUNCTION__ );
	}

	public function excerpt(): self
	{
		return $this->add_support( __FUNCTION__ );
	}

	public function page_attributes(): self
	{
		return $this->add_support( 'page-attributes' );
	}

	public function thumbnail(): self
	{
		return $this->add_support( __FUNCTION__ );
	}

	public function custom_fields(): self
	{
		return $this->add_support( 'custom-fields' );
	}

	public function post_formats(): self
	{
		return $this->add_support( 'post-formats' );
	}

	public function autosave(): self
	{
		return $this->add_support( __FUNCTION__ );
	}

	/**
	 * @param array<string, mixed> $args
	 */
	public function custom( string $name, array $args = array() ): self
	{
		return $this->add_support( $name, $args );
	}

	/**
	 * @return Arg<false|array<string, mixed>>
	 */
	public function build(): Arg
	{
		return $this->disabled
			? new Arg( $this->args->key(), false )
			: $this->args->build();
	}

	/**
	 * WP_Post_Type::add_supports() reads supports as either a plain feature
	 * name or a feature => args pair.
	 *
	 * @param array<string, mixed> $args
	 */
	private function add_support( string $name, array $args = array() ): self
	{
		$this->args->set( $name, $args ? $args : $name );

		return $this;
	}
}

<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Args\Arg;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Arg_Builder_Interface;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Args_Builder;

final class Post_Type_Capabilities_Builder implements Arg_Builder_Interface
{
	public function __construct(
		private Args_Builder $args
	) {}

	public function edit_post( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function read_post( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function delete_post( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function edit_posts( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function edit_others_posts( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function delete_posts( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function publish_posts( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function read_private_posts( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function create_posts( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function read( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function delete_private_posts( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function delete_published_posts( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function delete_others_posts( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function edit_private_posts( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function edit_published_posts( string $text ): self
	{
		return $this->add_capability( __FUNCTION__, $text );
	}

	public function build(): Arg
	{
		return $this->args->build();
	}

	private function add_capability( string $name, string $text ): self
	{
		$this->args->set( $name, $text );

		return $this;
	}
}

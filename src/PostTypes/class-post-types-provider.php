<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\PostTypes;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Exceptions\Registration_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders\Post_Type_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders\Post_Type_Extension_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Factories\Post_Type_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Models\Post_Type;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Models\Post_Type_Extension;

final class Post_Types_Provider
{
	/**
	 * @var array<string, Post_Type_Builder>
	 */
	private array $builders;

	/**
	 * @var array<string, Post_Type_Extension_Builder>
	 */
	private array $extension_builders;

	/**
	 * @var array<string, Post_Type>
	 */
	private array $types;

	/**
	 * @var array<string, Post_Type_Extension>
	 */
	private array $extensions;

	private bool $built;

	public function __construct(
		private Post_Type_Builder_Factory $builder_factory
	) {
		$this->builders = array();
		$this->extension_builders = array();
		$this->types = array();
		$this->extensions = array();
		$this->built = false;
	}

	/**
	 * @throws Registration_Exception When the post types are already built, or the post type is extended.
	 */
	public function register_post_type( string $name ): Post_Type_Builder
	{
		if ( $this->built ) {
			throw Registration_Exception::post_type_too_late( $name );
		}

		if ( isset( $this->extension_builders[$name] ) ) {
			throw Registration_Exception::post_type_extended( $name );
		}

		return $this->builders[$name] ??= $this->builder_factory->create( $name );
	}

	/**
	 * Adds columns and meta to a post type registered elsewhere, e.g. by
	 * WordPress or another plugin.
	 *
	 * @throws Registration_Exception When the post types are already built, or the post type is registered here.
	 */
	public function extend_post_type( string $name ): Post_Type_Extension_Builder
	{
		if ( $this->built ) {
			throw Registration_Exception::post_type_too_late( $name );
		}

		if ( isset( $this->builders[$name] ) ) {
			throw Registration_Exception::post_type_registered( $name );
		}

		return $this->extension_builders[$name] ??= $this->builder_factory->create_extension( $name );
	}

	/**
	 * Builds the registered and extended post types once, after which no
	 * more can be registered or extended.
	 *
	 * @return array<string, Post_Type>
	 */
	public function post_types(): array
	{
		$this->build();

		return $this->types;
	}

	/**
	 * @return array<string, Post_Type_Extension>
	 */
	public function extensions(): array
	{
		$this->build();

		return $this->extensions;
	}

	private function build(): void
	{
		if ( $this->built ) {
			return;
		}

		$this->types = array_map(
			fn( Post_Type_Builder $builder ): Post_Type => $builder->build(),
			$this->builders
		);

		$this->extensions = array_map(
			fn( Post_Type_Extension_Builder $builder ): Post_Type_Extension => $builder->build(),
			$this->extension_builders
		);

		$this->builders = array();
		$this->extension_builders = array();
		$this->built = true;
	}
}

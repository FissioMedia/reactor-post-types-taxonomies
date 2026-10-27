<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Exceptions\Registration_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders\Taxonomy_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders\Taxonomy_Extension_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Factories\Taxonomy_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Models\Taxonomy;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Models\Taxonomy_Extension;

final class Taxonomies_Provider
{
	/**
	 * @var array<string, Taxonomy_Builder>
	 */
	private array $builders;

	/**
	 * @var array<string, Taxonomy_Extension_Builder>
	 */
	private array $extension_builders;

	/**
	 * @var array<string, Taxonomy>
	 */
	private array $builds;

	/**
	 * @var array<string, Taxonomy_Extension>
	 */
	private array $extensions;

	private bool $built;

	public function __construct(
		private Taxonomy_Builder_Factory $factory
	) {
		$this->builders = array();
		$this->extension_builders = array();
		$this->builds = array();
		$this->extensions = array();
		$this->built = false;
	}

	/**
	 * @throws Registration_Exception When the taxonomies are already built, or the taxonomy is extended.
	 */
	public function register( string $name ): Taxonomy_Builder
	{
		if ( $this->built ) {
			throw Registration_Exception::taxonomy_too_late( $name );
		}

		if ( isset( $this->extension_builders[$name] ) ) {
			throw Registration_Exception::taxonomy_extended( $name );
		}

		return $this->builders[$name] ??= $this->factory->create( $name );
	}

	/**
	 * Adds columns and meta to a taxonomy registered elsewhere, e.g. by
	 * WordPress or another plugin.
	 *
	 * @throws Registration_Exception When the taxonomies are already built, or the taxonomy is registered here.
	 */
	public function extend( string $name ): Taxonomy_Extension_Builder
	{
		if ( $this->built ) {
			throw Registration_Exception::taxonomy_too_late( $name );
		}

		if ( isset( $this->builders[$name] ) ) {
			throw Registration_Exception::taxonomy_registered( $name );
		}

		return $this->extension_builders[$name] ??= $this->factory->create_extension( $name );
	}

	/**
	 * Builds the registered and extended taxonomies once, after which no
	 * more can be registered or extended.
	 *
	 * @return array<string, Taxonomy>
	 */
	public function taxonomies(): array
	{
		$this->build();

		return $this->builds;
	}

	/**
	 * @return array<string, Taxonomy_Extension>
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

		$this->builds = array_map(
			fn( Taxonomy_Builder $builder ): Taxonomy => $builder->build(),
			$this->builders
		);

		$this->extensions = array_map(
			fn( Taxonomy_Extension_Builder $builder ): Taxonomy_Extension => $builder->build(),
			$this->extension_builders
		);

		$this->builders = array();
		$this->extension_builders = array();
		$this->built = true;
	}
}

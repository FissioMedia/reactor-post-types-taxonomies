<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Args\Arg;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Arg_Builder_Interface;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Args_Builder;

final class Taxonomy_Labels_Builder implements Arg_Builder_Interface
{
	public function __construct(
		private Args_Builder $args
	) {}

	public function name( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function singular_name( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function search_items( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function popular_items( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function all_items( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function parent_item( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function parent_item_colon( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function name_field_description( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function slug_field_description( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function parent_field_description( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function desc_field_description( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function edit_item( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function view_item( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function update_item( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function add_new_item( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function new_item_name( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function template_name( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function separate_items_with_commas( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function add_or_remove_items( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function choose_from_most_used( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function not_found( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function no_terms( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function filter_by_item( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function items_list_navigation( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function items_list( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function most_used( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function back_to_items( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function item_link( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function item_link_description( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function menu_name( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	/**
	 * Sets the given labels except those already set, e.g. from a preset.
	 *
	 * @param array<string, string> $labels
	 */
	public function defaults( array $labels ): self
	{
		foreach ( $labels as $name => $text ) {
			if ( null === $this->args->get( $name ) ) {
				$this->add_label( $name, $text );
			}
		}

		return $this;
	}

	public function build(): Arg
	{
		return $this->args->build();
	}

	private function add_label( string $name, string $text ): self
	{
		$this->args->set( $name, $text );

		return $this;
	}
}

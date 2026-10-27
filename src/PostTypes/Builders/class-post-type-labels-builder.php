<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Args\Arg;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Arg_Builder_Interface;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Builders\Args_Builder;

final class Post_Type_Labels_Builder implements Arg_Builder_Interface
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

	public function add_new( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function add_new_item( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function edit_item( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function new_item( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function view_item( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function view_items( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function search_items( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function not_found( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function not_found_in_trash( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function parent_item_colon( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function all_items( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function archives( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function attributes( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function insert_into_item( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function uploaded_to_this_item( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function featured_image( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function set_featured_image( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function remove_featured_image( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function use_featured_image( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function menu_name( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function filter_items_list( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function filter_by_date( string $text ): self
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

	public function item_published( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function item_published_privately( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function item_reverted_to_draft( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function item_trashed( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function item_scheduled( string $text ): self
	{
		return $this->add_label( __FUNCTION__, $text );
	}

	public function item_updated( string $text ): self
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

	public function template_name( string $text ): self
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

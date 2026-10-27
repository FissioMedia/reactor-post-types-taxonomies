<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Labels\Presets;

use FissioMedia\Reactor\PostTypesTaxonomies\Labels\Label_Preset_Interface;

/**
 * English labels following the wording of the WordPress core labels.
 *
 * The nouns are given as they appear mid-sentence, e.g. "book" and
 * "books", and capitalized where the label needs it.
 */
final class English_Labels implements Label_Preset_Interface
{
	private string $article;

	/**
	 * @param string|null $article "a" or "an" for the singular, guessed from its first letter when omitted.
	 */
	public function __construct(
		private string $singular,
		private string $plural,
		?string $article = null
	) {
		$this->article = $article ?? ( preg_match( '/^[aeiou]/i', $singular ) ? 'an' : 'a' );
	}

	public function post_type_labels( bool $hierarchical ): array
	{
		$singular = $this->title( $this->singular );
		$plural = $this->title( $this->plural );

		$labels = array(
			'name' => $plural,
			'singular_name' => $singular,
			'menu_name' => $plural,
			'add_new_item' => "Add {$singular}",
			'edit_item' => "Edit {$singular}",
			'new_item' => "New {$singular}",
			'view_item' => "View {$singular}",
			'view_items' => "View {$plural}",
			'search_items' => "Search {$plural}",
			'not_found' => "No {$this->plural} found.",
			'not_found_in_trash' => "No {$this->plural} found in Trash.",
			'all_items' => "All {$plural}",
			'archives' => "{$singular} Archives",
			'attributes' => "{$singular} Attributes",
			'insert_into_item' => "Insert into {$this->singular}",
			'uploaded_to_this_item' => "Uploaded to this {$this->singular}",
			'filter_items_list' => "Filter {$this->plural} list",
			'items_list_navigation' => "{$this->sentence( $this->plural )} list navigation",
			'items_list' => "{$this->sentence( $this->plural )} list",
			'item_published' => "{$this->sentence( $this->singular )} published.",
			'item_published_privately' => "{$this->sentence( $this->singular )} published privately.",
			'item_reverted_to_draft' => "{$this->sentence( $this->singular )} reverted to draft.",
			'item_trashed' => "{$this->sentence( $this->singular )} trashed.",
			'item_scheduled' => "{$this->sentence( $this->singular )} scheduled.",
			'item_updated' => "{$this->sentence( $this->singular )} updated.",
			'item_link' => "{$singular} Link",
			'item_link_description' => "A link to {$this->article} {$this->singular}.",
		);

		if ( $hierarchical ) {
			$labels['parent_item_colon'] = "Parent {$singular}:";
		}

		return $labels;
	}

	public function taxonomy_labels( bool $hierarchical ): array
	{
		$singular = $this->title( $this->singular );
		$plural = $this->title( $this->plural );

		$labels = array(
			'name' => $plural,
			'singular_name' => $singular,
			'menu_name' => $plural,
			'search_items' => "Search {$plural}",
			'all_items' => "All {$plural}",
			'edit_item' => "Edit {$singular}",
			'view_item' => "View {$singular}",
			'update_item' => "Update {$singular}",
			'add_new_item' => "Add {$singular}",
			'new_item_name' => "New {$singular} Name",
			'not_found' => "No {$this->plural} found.",
			'no_terms' => "No {$this->plural}",
			'items_list_navigation' => "{$this->sentence( $this->plural )} list navigation",
			'items_list' => "{$this->sentence( $this->plural )} list",
			'back_to_items' => "&larr; Go to {$plural}",
			'item_link' => "{$singular} Link",
			'item_link_description' => "A link to {$this->article} {$this->singular}.",
		);

		if ( $hierarchical ) {
			return $labels + array(
				'parent_item' => "Parent {$singular}",
				'parent_item_colon' => "Parent {$singular}:",
				'filter_by_item' => "Filter by {$this->singular}",
			);
		}

		return $labels + array(
			'popular_items' => "Popular {$plural}",
			'separate_items_with_commas' => "Separate {$this->plural} with commas",
			'add_or_remove_items' => "Add or remove {$this->plural}",
			'choose_from_most_used' => "Choose from the most used {$this->plural}",
		);
	}

	private function title( string $noun ): string
	{
		return ucwords( $noun );
	}

	private function sentence( string $noun ): string
	{
		return ucfirst( $noun );
	}
}

<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Labels;

/**
 * Generates the noun specific labels of a post type or taxonomy in one
 * language. Labels without the noun, e.g. "Add" or "Featured image", are
 * left to WordPress, which translates them to the admin user's locale.
 */
interface Label_Preset_Interface
{
	/**
	 * @return array<string, string> Label key => label, see get_post_type_labels().
	 */
	public function post_type_labels( bool $hierarchical ): array;

	/**
	 * @return array<string, string> Label key => label, see get_taxonomy_labels().
	 */
	public function taxonomy_labels( bool $hierarchical ): array;
}

<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Common\Factories;

use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Factories\Column_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Columns\Factories\Column_Position_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Validators\Name_Validator;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Factories\Object_Meta_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Factories\Schema_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Factories\Post_Type_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Post_Types_Provider;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Factories\Taxonomy_Builder_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Taxonomies_Provider;

final class Provider_Factory
{
	/**
	 * register_post_type() rejects keys longer than 20 characters.
	 */
	private const POST_TYPE_MAX_LENGTH = 20;

	/**
	 * register_taxonomy() rejects keys longer than 32 characters.
	 */
	private const TAXONOMY_MAX_LENGTH = 32;

	private ?Post_Types_Provider $post_types = null;
	private ?Taxonomies_Provider $taxonomies = null;
	private ?Object_Meta_Builder_Factory $meta_builder_factory = null;
	private ?Column_Builder_Factory $column_builder_factory = null;

	/**
	 * @param list<string> $built_in_post_types Post types registered by WordPress.
	 * @param list<string> $built_in_taxonomies Taxonomies registered by WordPress.
	 */
	public function __construct(
		private array $built_in_post_types,
		private array $built_in_taxonomies
	) {}

	public function post_types(): Post_Types_Provider
	{
		return $this->post_types ??= new Post_Types_Provider(
			new Post_Type_Builder_Factory(
				new Name_Validator(
					self::POST_TYPE_MAX_LENGTH,
					$this->built_in_post_types,
					$this->reserved_post_type_names(),
					'extend_post_type'
				),
				$this->meta_builder_factory(),
				$this->column_builder_factory()
			)
		);
	}

	public function taxonomies(): Taxonomies_Provider
	{
		return $this->taxonomies ??= new Taxonomies_Provider(
			new Taxonomy_Builder_Factory(
				new Name_Validator(
					self::TAXONOMY_MAX_LENGTH,
					$this->built_in_taxonomies,
					$this->reserved_taxonomy_names(),
					'extend'
				),
				$this->meta_builder_factory(),
				$this->column_builder_factory()
			)
		);
	}

	private function meta_builder_factory(): Object_Meta_Builder_Factory
	{
		return $this->meta_builder_factory ??= new Object_Meta_Builder_Factory(
			new Schema_Builder_Factory()
		);
	}

	private function column_builder_factory(): Column_Builder_Factory
	{
		return $this->column_builder_factory ??= new Column_Builder_Factory(
			new Column_Position_Factory()
		);
	}

	/**
	 * Names WordPress reserves besides its built-in post types, see
	 * https://developer.wordpress.org/reference/functions/register_post_type/#reserved-post-types
	 *
	 * @return list<string>
	 */
	private function reserved_post_type_names(): array
	{
		return array(
			'action',
			'author',
			'order',
			'theme',
		);
	}

	/**
	 * Terms WordPress reserves, mostly query vars, see
	 * https://developer.wordpress.org/reference/functions/register_taxonomy/#reserved-terms
	 *
	 * @return list<string>
	 */
	private function reserved_taxonomy_names(): array
	{
		return array(
			'attachment',
			'attachment_id',
			'author',
			'author_name',
			'calendar',
			'cat',
			'category',
			'category__and',
			'category__in',
			'category__not_in',
			'category_name',
			'comments_per_page',
			'comments_popup',
			'custom',
			'customize_messenger_channel',
			'customized',
			'cpage',
			'day',
			'debug',
			'embed',
			'error',
			'exact',
			'feed',
			'fields',
			'hour',
			'link_category',
			'm',
			'minute',
			'monthnum',
			'more',
			'name',
			'nav_menu',
			'nonce',
			'nopaging',
			'offset',
			'order',
			'orderby',
			'p',
			'page',
			'page_id',
			'paged',
			'pagename',
			'pb',
			'perm',
			'post',
			'post__in',
			'post__not_in',
			'post_format',
			'post_mime_type',
			'post_status',
			'post_tag',
			'post_type',
			'posts',
			'posts_per_archive_page',
			'posts_per_page',
			'preview',
			'robots',
			's',
			'search',
			'second',
			'sentence',
			'showposts',
			'static',
			'status',
			'subpost',
			'subpost_id',
			'tag',
			'tag__and',
			'tag__in',
			'tag__not_in',
			'tag_id',
			'tag_slug__and',
			'tag_slug__in',
			'taxonomy',
			'tb',
			'term',
			'terms',
			'theme',
			'title',
			'type',
			'types',
			'w',
			'withcomments',
			'withoutcomments',
			'year',
		);
	}
}

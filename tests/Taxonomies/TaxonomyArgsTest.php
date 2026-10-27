<?php

declare(strict_types=1);

namespace Reactor\Tests\Taxonomies;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Exceptions\Arg_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Exceptions\Name_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Exceptions\Registration_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders\Taxonomy_Builder;
use PHPUnit\Framework\Attributes\DataProvider;
use Reactor\Tests\Support\Builder_Test_Case;

/**
 * Asserts the $object_type and $args shapes against
 * https://developer.wordpress.org/reference/functions/register_taxonomy/
 */
final class TaxonomyArgsTest extends Builder_Test_Case
{
    public function testBuildsNameAndEmptyArgsByDefault(): void
    {
        $taxonomy = $this->taxonomy('genre')->build();

        $this->assertSame('genre', $taxonomy->name());
        $this->assertSame(array(), $taxonomy->object_types());
        $this->assertSame(array(), $taxonomy->args());
        $this->assertSame(array(), $taxonomy->extension()->term_meta());
        $this->assertFalse($taxonomy->manage_posts_filter());
    }

    public function testObjectTypesAccumulate(): void
    {
        $taxonomy = $this->taxonomy()
            ->object_type('book')
            ->object_type('magazine', 'comic')
            ->build();

        $this->assertSame(array('book', 'magazine', 'comic'), $taxonomy->object_types());
    }

    /**
     * @return array<string, array{0: callable(Taxonomy_Builder): mixed, 1: string, 2: mixed}>
     */
    public static function scalarArgs(): array
    {
        return array(
            'label' => array(fn(Taxonomy_Builder $b) => $b->label('Genres'), 'label', 'Genres'),
            'description' => array(fn(Taxonomy_Builder $b) => $b->description('Book genres'), 'description', 'Book genres'),
            'public' => array(fn(Taxonomy_Builder $b) => $b->public(false), 'public', false),
            'publicly_queryable' => array(fn(Taxonomy_Builder $b) => $b->publicly_queryable(true), 'publicly_queryable', true),
            'hierarchical' => array(fn(Taxonomy_Builder $b) => $b->hierarchical(true), 'hierarchical', true),
            'show_ui' => array(fn(Taxonomy_Builder $b) => $b->show_ui(true), 'show_ui', true),
            'show_in_menu' => array(fn(Taxonomy_Builder $b) => $b->show_in_menu(false), 'show_in_menu', false),
            'show_in_nav_menus' => array(fn(Taxonomy_Builder $b) => $b->show_in_nav_menus(true), 'show_in_nav_menus', true),
            'show_in_rest' => array(fn(Taxonomy_Builder $b) => $b->show_in_rest(true), 'show_in_rest', true),
            'rest_base' => array(fn(Taxonomy_Builder $b) => $b->rest_base('genres'), 'rest_base', 'genres'),
            'rest_namespace' => array(fn(Taxonomy_Builder $b) => $b->rest_namespace('library/v1'), 'rest_namespace', 'library/v1'),
            'rest_controller_class' => array(fn(Taxonomy_Builder $b) => $b->rest_controller_class('Genres_Controller'), 'rest_controller_class', 'Genres_Controller'),
            'show_tagcloud' => array(fn(Taxonomy_Builder $b) => $b->show_tagcloud(false), 'show_tagcloud', false),
            'show_in_quick_edit' => array(fn(Taxonomy_Builder $b) => $b->show_in_quick_edit(false), 'show_in_quick_edit', false),
            'show_admin_column' => array(fn(Taxonomy_Builder $b) => $b->show_admin_column(true), 'show_admin_column', true),
            'query_var' => array(fn(Taxonomy_Builder $b) => $b->query_var('genre'), 'query_var', 'genre'),
            'sort' => array(fn(Taxonomy_Builder $b) => $b->sort_object_terms(true), 'sort', true),
            'args' => array(fn(Taxonomy_Builder $b) => $b->object_terms_args(array('orderby' => 'term_order')), 'args', array('orderby' => 'term_order')),
        );
    }

    /**
     * @param callable(Taxonomy_Builder): mixed $configure
     */
    #[DataProvider('scalarArgs')]
    public function testScalarArgMapsToDocumentedKey(callable $configure, string $key, mixed $expected): void
    {
        $builder = $this->taxonomy();
        $configure($builder);

        $this->assertSame(array($key => $expected), $builder->build()->args());
    }

    public function testCallableArgs(): void
    {
        $meta_box_cb = function (\WP_Post $post, array $box): void {};
        $meta_box_sanitize_cb = fn(string $taxonomy, mixed $terms): mixed => $terms;
        $update_count_callback = function (array $terms, \WP_Taxonomy $taxonomy): void {};

        $args = $this->taxonomy()
            ->meta_box_cb($meta_box_cb)
            ->meta_box_sanitize_cb($meta_box_sanitize_cb)
            ->update_count_callback($update_count_callback)
            ->build()
            ->args();

        $this->assertSame(
            array(
                'meta_box_cb' => $meta_box_cb,
                'meta_box_sanitize_cb' => $meta_box_sanitize_cb,
                'update_count_callback' => $update_count_callback,
            ),
            $args
        );
    }

    public function testMetaBoxDisabled(): void
    {
        $this->assertSame(
            array('meta_box_cb' => false),
            $this->taxonomy()->disable_meta_box()->build()->args()
        );
    }

    public function testQueryVarDisabled(): void
    {
        $this->assertSame(
            array('query_var' => false),
            $this->taxonomy()->disable_query_var()->build()->args()
        );
    }

    public function testAllDocumentedLabels(): void
    {
        $keys = array(
            'name', 'singular_name', 'search_items', 'popular_items', 'all_items',
            'parent_item', 'parent_item_colon', 'name_field_description',
            'slug_field_description', 'parent_field_description',
            'desc_field_description', 'edit_item', 'view_item', 'update_item',
            'add_new_item', 'new_item_name', 'template_name',
            'separate_items_with_commas', 'add_or_remove_items',
            'choose_from_most_used', 'not_found', 'no_terms', 'filter_by_item',
            'items_list_navigation', 'items_list', 'most_used', 'back_to_items',
            'item_link', 'item_link_description', 'menu_name',
        );

        $args = $this->taxonomy()
            ->labels(function ($labels) use ($keys) {
                foreach ($keys as $key) {
                    $labels->{$key}("label {$key}");
                }
            })
            ->build()
            ->args();

        $this->assertSame(
            array('labels' => array_combine($keys, array_map(fn($key) => "label {$key}", $keys))),
            $args
        );
    }

    public function testAllDocumentedCapabilities(): void
    {
        $args = $this->taxonomy()
            ->capabilities(fn($caps) => $caps
                ->manage_terms('manage_genres')
                ->edit_terms('edit_genres')
                ->delete_terms('delete_genres')
                ->assign_terms('assign_genres')
            )
            ->build()
            ->args();

        $this->assertSame(
            array('capabilities' => array(
                'manage_terms' => 'manage_genres',
                'edit_terms' => 'edit_genres',
                'delete_terms' => 'delete_genres',
                'assign_terms' => 'assign_genres',
            )),
            $args
        );
    }

    public function testRewriteWithoutOptionsIsTrue(): void
    {
        $args = $this->taxonomy()->rewrite(fn($rewrite) => null)->build()->args();

        $this->assertSame(array('rewrite' => true), $args);
    }

    public function testRewriteDisabled(): void
    {
        $args = $this->taxonomy()
            ->rewrite(fn($rewrite) => $rewrite->disabled())
            ->build()
            ->args();

        $this->assertSame(array('rewrite' => false), $args);
    }

    public function testRewriteOptions(): void
    {
        $args = $this->taxonomy()
            ->rewrite(fn($rewrite) => $rewrite
                ->slug('genres')
                ->with_front(false)
                ->hierarchical(true)
                ->ep_mask(0)
            )
            ->build()
            ->args();

        $this->assertSame(
            array('rewrite' => array(
                'slug' => 'genres',
                'with_front' => false,
                'hierarchical' => true,
                'ep_mask' => 0,
            )),
            $args
        );
    }

    public function testDefaultTerm(): void
    {
        $args = $this->taxonomy()
            ->default_term(fn($term) => $term
                ->name('Fiction')
                ->slug('fiction')
                ->description('Made up stories')
            )
            ->build()
            ->args();

        $this->assertSame(
            array('default_term' => array(
                'name' => 'Fiction',
                'slug' => 'fiction',
                'description' => 'Made up stories',
            )),
            $args
        );
    }

    public function testManagePostsFilterIsNotARegistrationArg(): void
    {
        $taxonomy = $this->taxonomy()->manage_posts_filter(true)->build();

        $this->assertTrue($taxonomy->manage_posts_filter());
        $this->assertSame(array(), $taxonomy->args());
    }

    public function testNameIsRequired(): void
    {
        $this->expectException(Name_Exception::class);

        $this->taxonomy('');
    }

    public function testReservedNameIsRejected(): void
    {
        $this->expectException(Name_Exception::class);

        $this->taxonomy('category');
    }

    public function testNameLongerThan32CharactersIsRejected(): void
    {
        $this->expectException(Name_Exception::class);

        $this->taxonomy(str_repeat('a', 33));
    }

    public function testNameOf32CharactersIsAccepted(): void
    {
        $this->assertSame(str_repeat('a', 32), $this->taxonomy(str_repeat('a', 32))->build()->name());
    }

    public function testInvalidCharactersAreRejected(): void
    {
        $this->expectException(Name_Exception::class);

        $this->taxonomy('Book Genre');
    }

    public function testProviderReturnsSameBuilderAndBuildsByName(): void
    {
        $provider = $this->providers->taxonomies();

        $this->assertSame($provider->register('genre'), $provider->register('genre'));

        $provider->register('shelf');

        $this->assertSame(array('genre', 'shelf'), array_keys($provider->taxonomies()));
    }

    public function testTaxonomiesAreBuiltOnce(): void
    {
        $provider = $this->providers->taxonomies();
        $provider->register('genre');

        $this->assertSame($provider->taxonomies(), $provider->taxonomies());
    }

    /**
     * @return array<string, array{string}>
     */
    public static function lateRegistrations(): array
    {
        return array(
            'new taxonomy' => array('shelf'),
            'already registered taxonomy' => array('genre'),
        );
    }

    #[DataProvider('lateRegistrations')]
    public function testRegisteringAfterBuildThrows(string $name): void
    {
        $provider = $this->providers->taxonomies();
        $provider->register('genre');
        $provider->taxonomies();

        $this->expectException(Registration_Exception::class);
        $this->expectExceptionMessage("Taxonomy \"{$name}\" was registered after the taxonomies were built.");

        $provider->register($name);
    }

    public function testRegisteringAfterEmptyBuildThrows(): void
    {
        $provider = $this->providers->taxonomies();
        $provider->taxonomies();

        $this->expectException(Registration_Exception::class);

        $provider->register('genre');
    }

    public function testArgSetsArgWithoutMethod(): void
    {
        $this->assertSame(
            array('show_in_graphql' => true),
            $this->taxonomy()->arg('show_in_graphql', true)->build()->args()
        );
    }

    public function testArgRejectsArgWithMethod(): void
    {
        $this->expectException(Arg_Exception::class);

        $this->taxonomy()->arg('show_tagcloud', 'yes');
    }
}

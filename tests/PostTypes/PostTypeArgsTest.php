<?php

declare(strict_types=1);

namespace Reactor\Tests\PostTypes;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Exceptions\Arg_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Exceptions\Name_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Exceptions\Registration_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders\Post_Type_Builder;
use PHPUnit\Framework\Attributes\DataProvider;
use Reactor\Tests\Support\Builder_Test_Case;

/**
 * Asserts the $args shape against
 * https://developer.wordpress.org/reference/functions/register_post_type/
 */
final class PostTypeArgsTest extends Builder_Test_Case
{
    public function testBuildsNameAndEmptyArgsByDefault(): void
    {
        $post_type = $this->post_type('book')->build();

        $this->assertSame('book', $post_type->name());
        $this->assertSame(array(), $post_type->args());
        $this->assertSame(array(), $post_type->extension()->post_meta());
    }

    /**
     * @return array<string, array{0: callable(Post_Type_Builder): mixed, 1: string, 2: mixed}>
     */
    public static function scalarArgs(): array
    {
        return array(
            'label' => array(fn(Post_Type_Builder $b) => $b->label('Books'), 'label', 'Books'),
            'description' => array(fn(Post_Type_Builder $b) => $b->description('Library books'), 'description', 'Library books'),
            'public' => array(fn(Post_Type_Builder $b) => $b->public(true), 'public', true),
            'hierarchical' => array(fn(Post_Type_Builder $b) => $b->hierarchical(true), 'hierarchical', true),
            'exclude_from_search' => array(fn(Post_Type_Builder $b) => $b->exclude_from_search(true), 'exclude_from_search', true),
            'publicly_queryable' => array(fn(Post_Type_Builder $b) => $b->publicly_queryable(false), 'publicly_queryable', false),
            'show_ui' => array(fn(Post_Type_Builder $b) => $b->show_ui(true), 'show_ui', true),
            'show_in_menu' => array(fn(Post_Type_Builder $b) => $b->show_in_menu(false), 'show_in_menu', false),
            'show_in_nav_menus' => array(fn(Post_Type_Builder $b) => $b->show_in_nav_menus(true), 'show_in_nav_menus', true),
            'show_in_admin_bar' => array(fn(Post_Type_Builder $b) => $b->show_in_admin_bar(true), 'show_in_admin_bar', true),
            'show_in_rest' => array(fn(Post_Type_Builder $b) => $b->show_in_rest(true), 'show_in_rest', true),
            'rest_base' => array(fn(Post_Type_Builder $b) => $b->rest_base('books'), 'rest_base', 'books'),
            'rest_namespace' => array(fn(Post_Type_Builder $b) => $b->rest_namespace('library/v1'), 'rest_namespace', 'library/v1'),
            'rest_controller_class' => array(fn(Post_Type_Builder $b) => $b->rest_controller_class('Books_Controller'), 'rest_controller_class', 'Books_Controller'),
            'autosave_rest_controller_class' => array(fn(Post_Type_Builder $b) => $b->autosave_rest_controller_class('Autosaves_Controller'), 'autosave_rest_controller_class', 'Autosaves_Controller'),
            'revisions_rest_controller_class' => array(fn(Post_Type_Builder $b) => $b->revisions_rest_controller_class('Revisions_Controller'), 'revisions_rest_controller_class', 'Revisions_Controller'),
            'late_route_registration' => array(fn(Post_Type_Builder $b) => $b->late_route_registration(true), 'late_route_registration', true),
            'menu_position' => array(fn(Post_Type_Builder $b) => $b->menu_position(25), 'menu_position', 25),
            'menu_icon' => array(fn(Post_Type_Builder $b) => $b->menu_icon('dashicons-book'), 'menu_icon', 'dashicons-book'),
            'capability_type' => array(fn(Post_Type_Builder $b) => $b->capability_type('book'), 'capability_type', 'book'),
            'map_meta_cap' => array(fn(Post_Type_Builder $b) => $b->map_meta_cap(true), 'map_meta_cap', true),
            'taxonomies' => array(fn(Post_Type_Builder $b) => $b->taxonomies(array('genre')), 'taxonomies', array('genre')),
            'has_archive' => array(fn(Post_Type_Builder $b) => $b->has_archive(true), 'has_archive', true),
            'query_var' => array(fn(Post_Type_Builder $b) => $b->query_var('book'), 'query_var', 'book'),
            'can_export' => array(fn(Post_Type_Builder $b) => $b->can_export(false), 'can_export', false),
            'delete_with_user' => array(fn(Post_Type_Builder $b) => $b->delete_with_user(false), 'delete_with_user', false),
            'template' => array(fn(Post_Type_Builder $b) => $b->template(array(array('core/paragraph', array('placeholder' => 'Text')))), 'template', array(array('core/paragraph', array('placeholder' => 'Text')))),
        );
    }

    public function testRegisterMetaBoxCb(): void
    {
        $callback = function (\WP_Post $post): void {};

        $this->assertSame(
            array('register_meta_box_cb' => $callback),
            $this->post_type()->register_meta_box_cb($callback)->build()->args()
        );
    }

    /**
     * @return array<string, array{0: callable(Post_Type_Builder): mixed, 1: string, 2: mixed}>
     */
    public static function alternativeArgs(): array
    {
        return array(
            'show_in_menu as parent slug' => array(
                fn(Post_Type_Builder $b) => $b->show_in_parent_menu('tools.php'),
                'show_in_menu', 'tools.php',
            ),
            'autosave controller disabled' => array(
                fn(Post_Type_Builder $b) => $b->disable_autosave_rest_controller(),
                'autosave_rest_controller_class', false,
            ),
            'revisions controller disabled' => array(
                fn(Post_Type_Builder $b) => $b->disable_revisions_rest_controller(),
                'revisions_rest_controller_class', false,
            ),
            'capability_type singular and plural' => array(
                fn(Post_Type_Builder $b) => $b->capability_types('story', 'stories'),
                'capability_type', array('story', 'stories'),
            ),
            'has_archive as slug' => array(
                fn(Post_Type_Builder $b) => $b->archive_slug('library'),
                'has_archive', 'library',
            ),
            'query_var disabled' => array(
                fn(Post_Type_Builder $b) => $b->disable_query_var(),
                'query_var', false,
            ),
            'template_lock false' => array(
                fn(Post_Type_Builder $b) => $b->no_template_lock(),
                'template_lock', false,
            ),
            'template_lock all' => array(
                fn(Post_Type_Builder $b) => $b->template_lock_all(),
                'template_lock', 'all',
            ),
            'template_lock insert' => array(
                fn(Post_Type_Builder $b) => $b->template_lock_insert(),
                'template_lock', 'insert',
            ),
            'template_lock contentOnly' => array(
                fn(Post_Type_Builder $b) => $b->template_lock_content_only(),
                'template_lock', 'contentOnly',
            ),
        );
    }

    /**
     * @param callable(Post_Type_Builder): mixed $configure
     */
    #[DataProvider('scalarArgs')]
    #[DataProvider('alternativeArgs')]
    public function testArgMapsToDocumentedKey(callable $configure, string $key, mixed $expected): void
    {
        $builder = $this->post_type();
        $configure($builder);

        $this->assertSame(array($key => $expected), $builder->build()->args());
    }

    public function testLatestValueForTheSameKeyWins(): void
    {
        $args = $this->post_type()
            ->has_archive(true)
            ->archive_slug('library')
            ->build()
            ->args();

        $this->assertSame(array('has_archive' => 'library'), $args);
    }

    public function testAllDocumentedLabels(): void
    {
        $keys = array(
            'name', 'singular_name', 'add_new', 'add_new_item', 'edit_item',
            'new_item', 'view_item', 'view_items', 'search_items', 'not_found',
            'not_found_in_trash', 'parent_item_colon', 'all_items', 'archives',
            'attributes', 'insert_into_item', 'uploaded_to_this_item',
            'featured_image', 'set_featured_image', 'remove_featured_image',
            'use_featured_image', 'menu_name', 'filter_items_list',
            'filter_by_date', 'items_list_navigation', 'items_list',
            'item_published', 'item_published_privately', 'item_reverted_to_draft',
            'item_trashed', 'item_scheduled', 'item_updated', 'item_link',
            'item_link_description', 'template_name',
        );

        $args = $this->post_type()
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
        $keys = array(
            'edit_post', 'read_post', 'delete_post', 'edit_posts',
            'edit_others_posts', 'delete_posts', 'publish_posts',
            'read_private_posts', 'create_posts', 'read',
            'delete_private_posts', 'delete_published_posts',
            'delete_others_posts', 'edit_private_posts', 'edit_published_posts',
        );

        $args = $this->post_type()
            ->capabilities(function ($caps) use ($keys) {
                foreach ($keys as $key) {
                    $caps->{$key}("cap_{$key}");
                }
            })
            ->build()
            ->args();

        $this->assertSame(
            array('capabilities' => array_combine($keys, array_map(fn($key) => "cap_{$key}", $keys))),
            $args
        );
    }

    public function testSupportsCoreFeatures(): void
    {
        $args = $this->post_type()
            ->supports(fn($supports) => $supports
                ->title()
                ->editor()
                ->comments()
                ->revisions()
                ->trackbacks()
                ->author()
                ->excerpt()
                ->page_attributes()
                ->thumbnail()
                ->custom_fields()
                ->post_formats()
                ->autosave()
            )
            ->build()
            ->args();

        $expected = array(
            'title', 'editor', 'comments', 'revisions', 'trackbacks', 'author',
            'excerpt', 'page-attributes', 'thumbnail', 'custom-fields',
            'post-formats', 'autosave',
        );

        $this->assertSame(
            array_fill_keys($expected, true),
            self::wp_post_type_features($args)
        );
    }

    public function testSupportsCustomFeatureWithArgs(): void
    {
        $args = $this->post_type()
            ->supports(fn($supports) => $supports
                ->title()
                ->custom('my_feature', array('field' => 'value'))
                ->custom('plain_feature')
            )
            ->build()
            ->args();

        $this->assertSame(
            array(
                'title' => true,
                'my_feature' => array(array('field' => 'value')),
                'plain_feature' => true,
            ),
            self::wp_post_type_features($args)
        );
    }

    public function testSupportsDisabled(): void
    {
        $args = $this->post_type()
            ->supports(fn($supports) => $supports->title()->disabled())
            ->build()
            ->args();

        $this->assertSame(array('supports' => false), $args);
    }

    public function testRewriteWithoutOptionsIsTrue(): void
    {
        $args = $this->post_type()->rewrite(fn($rewrite) => null)->build()->args();

        $this->assertSame(array('rewrite' => true), $args);
    }

    public function testRewriteDisabled(): void
    {
        $args = $this->post_type()
            ->rewrite(fn($rewrite) => $rewrite->slug('ignored')->disabled())
            ->build()
            ->args();

        $this->assertSame(array('rewrite' => false), $args);
    }

    public function testRewriteOptions(): void
    {
        $args = $this->post_type()
            ->rewrite(fn($rewrite) => $rewrite
                ->slug('books')
                ->with_front(false)
                ->feeds(true)
                ->pages(false)
                ->ep_mask(1)
            )
            ->build()
            ->args();

        $this->assertSame(
            array('rewrite' => array(
                'slug' => 'books',
                'with_front' => false,
                'feeds' => true,
                'pages' => false,
                'ep_mask' => 1,
            )),
            $args
        );
    }

    public function testPostMetaKeepsDefaultSupportsAndAddsCustomFields(): void
    {
        $args = $this->post_type()
            ->register_post_meta('isbn', fn($meta) => $meta->string())
            ->build()
            ->args();

        $this->assertSame(
            array('title' => true, 'editor' => true, 'custom-fields' => true),
            self::wp_post_type_features($args)
        );
    }

    public function testPostMetaAddsCustomFieldsToConfiguredSupports(): void
    {
        $args = $this->post_type()
            ->supports(fn($supports) => $supports->title())
            ->register_post_meta('isbn', fn($meta) => $meta->string())
            ->build()
            ->args();

        $this->assertSame(
            array('title' => true, 'custom-fields' => true),
            self::wp_post_type_features($args)
        );
    }

    public function testPostMetaKeepsDisabledSupports(): void
    {
        $args = $this->post_type()
            ->supports(fn($supports) => $supports->disabled())
            ->register_post_meta('isbn', fn($meta) => $meta->string())
            ->build()
            ->args();

        $this->assertSame(array('supports' => false), $args);
    }

    public function testCombinedArgs(): void
    {
        $args = $this->post_type()
            ->label('Books')
            ->public(true)
            ->labels(fn($labels) => $labels->singular_name('Book'))
            ->rewrite(fn($rewrite) => $rewrite->slug('books'))
            ->build()
            ->args();

        $this->assertSame(
            array(
                'label' => 'Books',
                'public' => true,
                'labels' => array('singular_name' => 'Book'),
                'rewrite' => array('slug' => 'books'),
            ),
            $args
        );
    }

    public function testNameIsRequired(): void
    {
        $this->expectException(Name_Exception::class);

        $this->post_type('');
    }

    public function testReservedNameIsRejected(): void
    {
        $this->expectException(Name_Exception::class);

        $this->post_type('post');
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidNames(): array
    {
        return array(
            'uppercase' => array('Book'),
            'space' => array('book shelf'),
            'special character' => array('book!'),
            'longer than 20 characters' => array(str_repeat('a', 21)),
        );
    }

    #[DataProvider('invalidNames')]
    public function testInvalidNameIsRejected(string $name): void
    {
        $this->expectException(Name_Exception::class);

        $this->post_type($name);
    }

    public function testValidNameCharactersAndMaxLength(): void
    {
        $this->assertSame('book_shelf-2', $this->post_type('book_shelf-2')->build()->name());
        $this->assertSame(str_repeat('a', 20), $this->post_type(str_repeat('a', 20))->build()->name());
    }

    public function testProviderReturnsSameBuilderAndBuildsByName(): void
    {
        $provider = $this->providers->post_types();

        $this->assertSame($provider->register_post_type('book'), $provider->register_post_type('book'));

        $provider->register_post_type('author_profile');

        $this->assertSame(array('book', 'author_profile'), array_keys($provider->post_types()));
    }

    public function testPostTypesAreBuiltOnce(): void
    {
        $provider = $this->providers->post_types();
        $provider->register_post_type('book');

        $this->assertSame($provider->post_types(), $provider->post_types());
    }

    /**
     * @return array<string, array{string}>
     */
    public static function lateRegistrations(): array
    {
        return array(
            'new post type' => array('magazine'),
            'already registered post type' => array('book'),
        );
    }

    #[DataProvider('lateRegistrations')]
    public function testRegisteringAfterBuildThrows(string $name): void
    {
        $provider = $this->providers->post_types();
        $provider->register_post_type('book');
        $provider->post_types();

        $this->expectException(Registration_Exception::class);
        $this->expectExceptionMessage("Post type \"{$name}\" was registered after the post types were built.");

        $provider->register_post_type($name);
    }

    public function testRegisteringAfterEmptyBuildThrows(): void
    {
        $provider = $this->providers->post_types();
        $provider->post_types();

        $this->expectException(Registration_Exception::class);

        $provider->register_post_type('book');
    }

    public function testArgSetsArgWithoutMethod(): void
    {
        $args = $this->post_type()
            ->public(true)
            ->arg('show_in_graphql', true)
            ->arg('graphql_single_name', 'book')
            ->build()
            ->args();

        $this->assertSame(
            array('public' => true, 'show_in_graphql' => true, 'graphql_single_name' => 'book'),
            $args
        );
    }

    /**
     * @return array<string, array{string}>
     */
    public static function argsWithMethods(): array
    {
        return array(
            'scalar arg' => array('public'),
            'grouped arg' => array('labels'),
            'arg of the shared base' => array('show_in_rest'),
        );
    }

    #[DataProvider('argsWithMethods')]
    public function testArgRejectsArgWithMethod(string $key): void
    {
        $this->expectException(Arg_Exception::class);
        $this->expectExceptionMessage("Use {$key}() instead of arg( '{$key}' ), it checks the value type.");

        $this->post_type()->arg($key, 'yes');
    }
}

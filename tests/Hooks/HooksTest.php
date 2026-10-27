<?php

declare(strict_types=1);

namespace Reactor\Tests\Hooks;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Exceptions\Name_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\Hooks\Error_Reporter;
use FissioMedia\Reactor\PostTypesTaxonomies\Hooks\Exceptions\Meta_Register_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\Hooks\Exceptions\Register_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\Hooks\Post_Types_Hooks;
use FissioMedia\Reactor\PostTypesTaxonomies\Hooks\Taxonomies_Hooks;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Post_Types_Provider;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Taxonomies_Provider;
use PHPUnit\Framework\Attributes\DataProvider;
use Reactor\Tests\Support\Builder_Test_Case;
use Reactor_Post_Types_Taxonomies_Loader;
use WP_Stubs;

final class HooksTest extends Builder_Test_Case
{
    /**
     * @var list<\Throwable>
     */
    private array $errors;

    protected function setUp(): void
    {
        parent::setUp();

        WP_Stubs::reset();
        $this->errors = array();
    }

    private function reporter(): Error_Reporter
    {
        return new Error_Reporter(function (\Throwable $error) {
            $this->errors[] = $error;
        });
    }

    /**
     * @return list<string>
     */
    private function error_messages(): array
    {
        return array_map(fn(\Throwable $error) => $error->getMessage(), $this->errors);
    }

    /**
     * @param callable(Post_Types_Provider): mixed $register
     */
    private function init_post_types(callable $register): void
    {
        add_action('reactor_post_types_init', $register);

        (new Post_Types_Hooks($this->providers->post_types(), $this->reporter()))->init();
    }

    /**
     * @param callable(Taxonomies_Provider): mixed $register
     */
    private function init_taxonomies(callable $register): void
    {
        add_action('reactor_taxonomies_init', $register);

        (new Taxonomies_Hooks($this->providers->taxonomies(), $this->reporter()))->init();
    }

    public function testRegistersPostTypesAndMeta(): void
    {
        $this->init_post_types(fn($post_types) => $post_types
            ->register_post_type('book')
            ->public(true)
            ->register_post_meta('isbn', fn($meta) => $meta->string()->single(true))
        );

        $this->assertSame(
            array(array('book', array(
                'public' => true,
                'supports' => array('title' => 'title', 'editor' => 'editor', 'custom-fields' => 'custom-fields'),
            ))),
            WP_Stubs::calls('register_post_type')
        );
        $this->assertSame(
            array(array('book', 'isbn', array('type' => 'string', 'single' => true))),
            WP_Stubs::calls('register_post_meta')
        );
        $this->assertSame(array(), WP_Stubs::callbacks('doing_it_wrong_run'));
    }

    public function testPostTypeWithoutMetaRegistersNoMeta(): void
    {
        $this->init_post_types(fn($post_types) => $post_types->register_post_type('book'));

        $this->assertCount(1, WP_Stubs::calls('register_post_type'));
        $this->assertSame(array(), WP_Stubs::calls('register_post_meta'));
    }

    public function testFailingPostMetaIsReportedAndOtherMetaRegistered(): void
    {
        WP_Stubs::$doing_it_wrong_meta = array('isbn');

        $this->init_post_types(fn($post_types) => $post_types
            ->register_post_type('book')
            ->register_post_meta('isbn', fn($meta) => $meta->string())
            ->register_post_meta('pages', fn($meta) => $meta->integer())
            ->add_posts_list_table_column('pages', 'Pages', fn($c) => null)
        );

        $this->assertCount(1, $this->errors);
        $this->assertInstanceOf(Meta_Register_Exception::class, $this->errors[0]);
        $this->assertSame('Failed to register meta key "isbn" for post type "book".', $this->errors[0]->getMessage());
        $this->assertNotNull($this->errors[0]->getPrevious());
        $this->assertSame('Invalid meta "isbn".', $this->errors[0]->getPrevious()->getMessage());

        $this->assertSame(array('isbn', 'pages'), array_column(WP_Stubs::calls('register_post_meta'), 1));
        $this->assertCount(1, WP_Stubs::callbacks('manage_book_posts_columns'));
        $this->assertSame(array(), WP_Stubs::callbacks('doing_it_wrong_run'));
    }

    public function testFailingPostTypeIsReportedAndOthersRegistered(): void
    {
        WP_Stubs::$failing_types = array('book');

        $this->init_post_types(fn($post_types) => array(
            $post_types->register_post_type('book')
                ->register_post_meta('isbn', fn($meta) => $meta->string())
                ->add_posts_list_table_column('isbn', 'ISBN', fn($c) => null),
            $post_types->register_post_type('magazine'),
        ));

        $this->assertSame(array('book', 'magazine'), array_column(WP_Stubs::calls('register_post_type'), 0));
        $this->assertCount(1, $this->errors);
        $this->assertInstanceOf(Register_Exception::class, $this->errors[0]);
        $this->assertSame(array('Failed to register post type "book": Invalid type "book".'), $this->error_messages());

        $this->assertSame(array(), WP_Stubs::calls('register_post_meta'));
        $this->assertSame(array(), WP_Stubs::callbacks('manage_book_posts_columns'));
        $this->assertCount(1, WP_Stubs::callbacks('manage_magazine_posts_columns'));
    }

    public function testPostListTableFilters(): void
    {
        $this->init_post_types(fn($post_types) => $post_types
            ->register_post_type('book')
            ->add_posts_list_table_column('isbn', 'ISBN', fn($c) => $c
                ->after('title')
                ->sortable()
                ->primary()
                ->callback(function (int $post_id) {
                    echo "isbn {$post_id}";
                })
            )
        );

        $this->assertSame(
            array('title' => 'Title', 'isbn' => 'ISBN', 'date' => 'Date'),
            apply_filters('manage_book_posts_columns', array('title' => 'Title', 'date' => 'Date'))
        );
        $this->assertSame(
            array('isbn' => array('isbn')),
            apply_filters('manage_edit-book_sortable_columns', array())
        );
        $this->assertSame('isbn', apply_filters('list_table_primary_column', 'title', 'edit-book'));
        $this->assertSame('title', apply_filters('list_table_primary_column', 'title', 'edit-page'));

        $this->expectOutputString('isbn 7');
        do_action('manage_book_posts_custom_column', 'isbn', 7);
    }

    public function testRegistersTaxonomiesAndMeta(): void
    {
        $this->init_taxonomies(fn($taxonomies) => $taxonomies
            ->register('genre')
            ->object_type('book')
            ->hierarchical(true)
            ->register_term_meta('color', fn($meta) => $meta->string())
        );

        $this->assertSame(
            array(array('genre', array('book'), array('hierarchical' => true))),
            WP_Stubs::calls('register_taxonomy')
        );
        $this->assertSame(
            array(array('genre', 'color', array('type' => 'string'))),
            WP_Stubs::calls('register_term_meta')
        );
        $this->assertSame(array(), WP_Stubs::callbacks('doing_it_wrong_run'));
    }

    public function testFailingTermMetaIsReportedAndOtherMetaRegistered(): void
    {
        WP_Stubs::$doing_it_wrong_meta = array('color');

        $this->init_taxonomies(fn($taxonomies) => $taxonomies
            ->register('genre')
            ->register_term_meta('color', fn($meta) => $meta->string())
            ->register_term_meta('icon', fn($meta) => $meta->string())
        );

        $this->assertSame(array('Failed to register meta key "color" for taxonomy "genre".'), $this->error_messages());
        $this->assertSame(array('color', 'icon'), array_column(WP_Stubs::calls('register_term_meta'), 1));
        $this->assertCount(1, WP_Stubs::callbacks('manage_edit-genre_columns'));
        $this->assertSame(array(), WP_Stubs::callbacks('doing_it_wrong_run'));
    }

    public function testFailingTaxonomyIsReportedAndOthersRegistered(): void
    {
        WP_Stubs::$failing_types = array('genre');

        $this->init_taxonomies(fn($taxonomies) => array(
            $taxonomies->register('genre')
                ->manage_posts_filter(true)
                ->register_term_meta('color', fn($meta) => $meta->string()),
            $taxonomies->register('shelf'),
        ));

        $this->assertSame(array('genre', 'shelf'), array_column(WP_Stubs::calls('register_taxonomy'), 0));
        $this->assertSame(array('Failed to register taxonomy "genre": Invalid type "genre".'), $this->error_messages());

        $this->assertSame(array(), WP_Stubs::calls('register_term_meta'));
        $this->assertSame(array(), WP_Stubs::callbacks('restrict_manage_posts'));
        $this->assertSame(array(), WP_Stubs::callbacks('manage_edit-genre_columns'));
        $this->assertCount(1, WP_Stubs::callbacks('manage_edit-shelf_columns'));
    }

    public function testTermCustomColumnFilterReturnsOutput(): void
    {
        $this->init_taxonomies(fn($taxonomies) => $taxonomies
            ->register('genre')
            ->add_terms_list_table_column('color', 'Color', fn($c) => $c->callback(function (int $term_id) {
                echo "color {$term_id}";
            }))
        );

        $this->assertSame('prefix color 3', apply_filters('manage_genre_custom_column', 'prefix ', 'color', 3));
        $this->assertSame('untouched', apply_filters('manage_genre_custom_column', 'untouched', 'name', 3));
        $this->assertSame(array('name' => 'Name', 'color' => 'Color'), apply_filters('manage_edit-genre_columns', array('name' => 'Name')));
    }

    public function testNoManagePostsFilterByDefault(): void
    {
        $this->init_taxonomies(fn($taxonomies) => $taxonomies->register('genre'));

        $this->assertSame(array(), WP_Stubs::callbacks('restrict_manage_posts'));
    }

    public function testManagePostsFilterHook(): void
    {
        $this->init_taxonomies(fn($taxonomies) => $taxonomies->register('genre')->manage_posts_filter(true));

        $this->assertCount(1, WP_Stubs::callbacks('restrict_manage_posts'));
    }

    public function testExtendedPostTypeGetsMetaAndColumnsWithoutRegistration(): void
    {
        $this->init_post_types(fn(Post_Types_Provider $post_types) => $post_types
            ->extend_post_type('post')
            ->register_post_meta('source', fn($meta) => $meta->string())
            ->add_posts_list_table_column('source', 'Source', fn($column) => null)
        );

        $this->assertSame(array(), WP_Stubs::calls('register_post_type'));
        $this->assertSame(array(array('post', 'source', array('type' => 'string'))), WP_Stubs::calls('register_post_meta'));
        $this->assertSame(array(array('post', 'custom-fields')), WP_Stubs::calls('add_post_type_support'));
        $this->assertCount(1, WP_Stubs::callbacks('manage_post_posts_columns'));
    }

    public function testExtendedPostTypeWithoutMetaKeepsItsSupports(): void
    {
        $this->init_post_types(fn(Post_Types_Provider $post_types) => $post_types
            ->extend_post_type('page')
            ->remove_posts_list_table_column('comments')
        );

        $this->assertSame(array(), WP_Stubs::calls('add_post_type_support'));
        $this->assertSame(array('title' => 'Title'), apply_filters('manage_page_posts_columns', array('title' => 'Title', 'comments' => 'Comments')));
    }

    public function testExtendedTaxonomyGetsMetaAndColumnsWithoutRegistration(): void
    {
        $this->init_taxonomies(fn(Taxonomies_Provider $taxonomies) => $taxonomies
            ->extend('category')
            ->register_term_meta('color', fn($meta) => $meta->string())
            ->add_terms_list_table_column('color', 'Color', fn($column) => null)
        );

        $this->assertSame(array(), WP_Stubs::calls('register_taxonomy'));
        $this->assertSame(array(array('category', 'color', array('type' => 'string'))), WP_Stubs::calls('register_term_meta'));
        $this->assertCount(1, WP_Stubs::callbacks('manage_edit-category_columns'));
    }

    private function init_sortable_books(): void
    {
        $this->init_post_types(fn(Post_Types_Provider $post_types) => $post_types
            ->register_post_type('book')
            ->register_post_meta('pages', fn($meta) => $meta->integer())
            ->add_posts_list_table_column('pages', 'Pages', fn($column) => $column->sortable())
        );
    }

    public function testSortsAdminPostsListByColumnMeta(): void
    {
        $this->init_sortable_books();

        $query = new \WP_Query(array('post_type' => 'book', 'orderby' => 'pages', 'order' => 'desc'));
        do_action('pre_get_posts', $query);

        $this->assertSame('reactor_sort', $query->get('orderby'));
        $this->assertSame('desc', $query->get('order'));
        $this->assertSame(
            array('key' => 'pages', 'compare' => 'EXISTS', 'type' => 'NUMERIC'),
            self::at($query->query_vars, 'meta_query', 'reactor_sort')
        );
    }

    /**
     * @return array<string, array{\WP_Query, bool, bool}>
     */
    public static function unsortedQueries(): array
    {
        return array(
            'other post type' => array(new \WP_Query(array('post_type' => 'post', 'orderby' => 'pages')), true, true),
            'other orderby' => array(new \WP_Query(array('post_type' => 'book', 'orderby' => 'title')), true, true),
            'secondary query' => array(new \WP_Query(array('post_type' => 'book', 'orderby' => 'pages')), true, false),
            'front end' => array(new \WP_Query(array('post_type' => 'book', 'orderby' => 'pages')), false, true),
        );
    }

    #[DataProvider('unsortedQueries')]
    public function testLeavesOtherQueriesUnsorted(\WP_Query $query, bool $is_admin, bool $main_query): void
    {
        $this->init_sortable_books();

        WP_Stubs::$is_admin = $is_admin;
        WP_Stubs::$main_query = $main_query;
        $orderby = $query->get('orderby');
        do_action('pre_get_posts', $query);

        $this->assertSame($orderby, $query->get('orderby'));
        $this->assertSame('', $query->get('meta_query'));
    }

    public function testNoSortingHookWithoutMetaSortedColumns(): void
    {
        $this->init_post_types(fn(Post_Types_Provider $post_types) => $post_types
            ->register_post_type('book')
            ->add_posts_list_table_column('pages', 'Pages', fn($column) => null)
        );

        $this->assertSame(array(), WP_Stubs::callbacks('pre_get_posts'));
    }

    public function testSortsAdminTermsListByColumnMeta(): void
    {
        $this->init_taxonomies(fn(Taxonomies_Provider $taxonomies) => $taxonomies
            ->extend('category')
            ->add_terms_list_table_column('priority', 'Priority', fn($column) => $column->sortable())
        );

        $query = new \WP_Term_Query(array('taxonomy' => 'category', 'orderby' => 'priority'));
        do_action('parse_term_query', $query);

        $other = new \WP_Term_Query(array('taxonomy' => array('category', 'post_tag'), 'orderby' => 'priority'));
        do_action('parse_term_query', $other);

        $this->assertSame('reactor_sort', $query->query_vars['orderby']);
        $this->assertSame('priority', self::at($query->query_vars, 'meta_query', 'reactor_sort', 'key'));
        $this->assertSame('priority', $other->query_vars['orderby']);
    }

    public function testLoaderRejectsBuiltInNamesFromWordPress(): void
    {
        WP_Stubs::$built_in_post_types = array('wp_font_face');

        add_action('reactor_post_types_init', fn(Post_Types_Provider $post_types) => $post_types->register_post_type('wp_font_face'));

        $errors = array();

        Reactor_Post_Types_Taxonomies_Loader::instance()->init_hooks(
            function (\Throwable $error) use (&$errors) {
                $errors[] = $error->getMessage();
            }
        );

        $this->assertSame(
            array('"wp_font_face" is registered by WordPress. Use extend_post_type( \'wp_font_face\' ) to add columns or meta to it.'),
            $errors
        );
    }

    public function testLoaderPassesErrorsToHandler(): void
    {
        add_action('reactor_post_types_init', fn(Post_Types_Provider $post_types) => $post_types->register_post_type('post'));

        $errors = array();

        Reactor_Post_Types_Taxonomies_Loader::instance()->init_hooks(
            function (\Throwable $error) use (&$errors) {
                $errors[] = $error;
            }
        );

        $this->assertCount(1, $errors);
        $this->assertInstanceOf(Name_Exception::class, $errors[0]);
    }

    public function testLoaderInitializesTaxonomiesWhenPostTypesFail(): void
    {
        add_action('reactor_post_types_init', fn(Post_Types_Provider $post_types) => $post_types->register_post_type('post'));
        add_action('reactor_taxonomies_init', fn(Taxonomies_Provider $taxonomies) => $taxonomies->register('genre'));

        Reactor_Post_Types_Taxonomies_Loader::instance()->init_hooks(fn(\Throwable $error) => null);

        $this->assertSame(array('genre'), array_column(WP_Stubs::calls('register_taxonomy'), 0));
    }
}

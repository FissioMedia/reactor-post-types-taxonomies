<?php

declare(strict_types=1);

namespace Reactor\Tests\Columns;

use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders\Post_Type_Builder;
use Reactor\Tests\Support\Builder_Test_Case;

/**
 * Asserts the column arrays returned to the manage_{$post_type}_posts_columns
 * and manage_edit-{$screen}_sortable_columns filters, see
 * WP_List_Table::get_sortable_columns() for the sortable format.
 */
final class ListTableColumnsTest extends Builder_Test_Case
{
    private const COLUMNS = array(
        'cb' => '<input type="checkbox" />',
        'title' => 'Title',
        'author' => 'Author',
        'date' => 'Date',
    );

    /**
     * @param callable(Post_Type_Builder): mixed $configure
     * @return array<string, string>
     */
    private function columns(callable $configure): array
    {
        $builder = $this->post_type();
        $configure($builder);

        return $builder->build()->extension()->visit_columns(self::COLUMNS);
    }

    public function testAppendIsDefaultPosition(): void
    {
        $columns = $this->columns(fn($b) => $b->add_posts_list_table_column('isbn', 'ISBN', fn($c) => null));

        $this->assertSame(array('cb', 'title', 'author', 'date', 'isbn'), array_keys($columns));
        $this->assertSame('ISBN', $columns['isbn']);
    }

    public function testFirst(): void
    {
        $columns = $this->columns(fn($b) => $b->add_posts_list_table_column('isbn', 'ISBN', fn($c) => $c->first()));

        $this->assertSame(array('isbn', 'cb', 'title', 'author', 'date'), array_keys($columns));
    }

    public function testBeforeAndAfter(): void
    {
        $columns = $this->columns(fn($b) => $b
            ->add_posts_list_table_column('isbn', 'ISBN', fn($c) => $c->after('title'))
            ->add_posts_list_table_column('pages', 'Pages', fn($c) => $c->before('date'))
        );

        $this->assertSame(array('cb', 'title', 'isbn', 'author', 'pages', 'date'), array_keys($columns));
    }

    public function testRelativeToMissingColumnIsSkipped(): void
    {
        $columns = $this->columns(fn($b) => $b->add_posts_list_table_column('isbn', 'ISBN', fn($c) => $c->after('missing')));

        $this->assertSame(self::COLUMNS, $columns);
    }

    public function testRemoveIsHandledBeforeOtherPositions(): void
    {
        $columns = $this->columns(fn($b) => $b
            ->add_posts_list_table_column('isbn', 'ISBN', fn($c) => $c->first())
            ->remove_posts_list_table_column('cb')
        );

        $this->assertSame(array('isbn', 'title', 'author', 'date'), array_keys($columns));
    }

    public function testRenderCallsCallbackWithObjectId(): void
    {
        $post_type = $this->post_type()
            ->add_posts_list_table_column('isbn', 'ISBN', fn($c) => $c->callback(function (int $post_id) {
                echo "isbn of {$post_id}";
            }))
            ->build()
            ->extension();

        $this->expectOutputString('isbn of 42');

        $post_type->render_column('isbn', 42);
        $post_type->render_column('unknown', 42);
    }

    public function testNotSortableByDefault(): void
    {
        $post_type = $this->post_type()
            ->add_posts_list_table_column('isbn', 'ISBN', fn($c) => null)
            ->build()
            ->extension();

        $this->assertSame(array(), $post_type->visit_sortable_columns(array()));
    }

    public function testSortable(): void
    {
        $post_type = $this->post_type()
            ->add_posts_list_table_column('isbn', 'ISBN', fn($c) => $c->sortable())
            ->build()
            ->extension();

        $this->assertSame(
            array('title' => 'title', 'isbn' => array('isbn')),
            $post_type->visit_sortable_columns(array('title' => 'title'))
        );
    }

    public function testNoMetaSortWithoutSortable(): void
    {
        $post_type = $this->post_type()
            ->add_posts_list_table_column('isbn', 'ISBN', fn($c) => null)
            ->build()
            ->extension();

        $this->assertFalse($post_type->sorts_by_meta());
        $this->assertNull($post_type->meta_sort('isbn'));
    }

    public function testSortableSortsByMetaWithColumnKey(): void
    {
        $post_type = $this->post_type()
            ->register_post_meta('isbn', fn($meta) => $meta->string())
            ->add_posts_list_table_column('isbn', 'ISBN', fn($c) => $c->sortable())
            ->build()
            ->extension();

        $sort = $post_type->meta_sort('isbn');

        $this->assertTrue($post_type->sorts_by_meta());
        $this->assertNotNull($sort);
        $this->assertSame('reactor_sort', $sort->orderby());
        $this->assertSame(
            array(
                'relation' => 'OR',
                'reactor_sort' => array('key' => 'isbn', 'compare' => 'EXISTS', 'type' => 'CHAR'),
                'reactor_sort_missing' => array('key' => 'isbn', 'compare' => 'NOT EXISTS'),
            ),
            $sort->merge_meta_query('')
        );
        $this->assertNull($post_type->meta_sort('title'));
    }

    public function testNumericMetaSortsNumerically(): void
    {
        $post_type = $this->post_type()
            ->register_post_meta('pages', fn($meta) => $meta->integer())
            ->add_posts_list_table_column('pages', 'Pages', fn($c) => $c->sortable())
            ->build()
            ->extension();

        $sort = $post_type->meta_sort('pages');

        $this->assertNotNull($sort);
        $this->assertSame('NUMERIC', self::at($sort->merge_meta_query(array()), 'reactor_sort', 'type'));
    }

    public function testSortByOtherMetaKey(): void
    {
        $taxonomy = $this->taxonomy()
            ->register_term_meta('hex', fn($meta) => $meta->string())
            ->add_terms_list_table_column('color', 'Color', fn($c) => $c->sort_by_meta('hex'))
            ->build()
            ->extension();

        $sort = $taxonomy->meta_sort('color');

        $this->assertNotNull($sort);
        $this->assertSame(array('color' => array('color')), $taxonomy->visit_sortable_columns(array()));
        $this->assertSame('hex', self::at($sort->merge_meta_query(null), 'reactor_sort', 'key'));
    }

    public function testMetaSortKeepsExistingMetaQuery(): void
    {
        $post_type = $this->post_type()
            ->add_posts_list_table_column('isbn', 'ISBN', fn($c) => $c->sortable())
            ->build()
            ->extension();

        $sort = $post_type->meta_sort('isbn');
        $existing = array(array('key' => 'featured', 'value' => '1'));

        $this->assertNotNull($sort);

        $merged = $sort->merge_meta_query($existing);

        $this->assertSame('AND', $merged['relation']);
        $this->assertSame($existing, $merged[0]);
        $this->assertSame('OR', self::at($merged, '1', 'relation'));
    }

    public function testFullSortingFormat(): void
    {
        $post_type = $this->post_type()
            ->add_posts_list_table_column('isbn', 'ISBN', fn($c) => $c
                ->initial_order('DESC')
                ->sorted_description('Sorted by ISBN')
                ->sort_label('ISBN')
                ->initial_sort(true)
                ->sortable()
            )
            ->build()
            ->extension();

        $this->assertSame(
            array('isbn' => array('isbn', true, 'ISBN', 'Sorted by ISBN', 'desc')),
            $post_type->visit_sortable_columns(array())
        );
    }

    public function testSortingOptionImpliesSortable(): void
    {
        $post_type = $this->post_type()
            ->add_posts_list_table_column('isbn', 'ISBN', fn($c) => $c->initial_sort(true))
            ->build()
            ->extension();

        $this->assertSame(
            array('isbn' => array('isbn', true)),
            $post_type->visit_sortable_columns(array())
        );
    }

    public function testInvalidInitialOrderFallsBackToAsc(): void
    {
        $post_type = $this->post_type()
            ->add_posts_list_table_column('isbn', 'ISBN', fn($c) => $c->initial_order('sideways'))
            ->build()
            ->extension();

        $this->assertSame('asc', $post_type->visit_sortable_columns(array())['isbn'][4]);
    }

    public function testPrimaryColumn(): void
    {
        $plain = $this->post_type('book')->build()->extension();
        $primary = $this->post_type('magazine')
            ->add_posts_list_table_column('isbn', 'ISBN', fn($c) => $c->primary())
            ->build()
            ->extension();

        $this->assertSame('title', $plain->primary_column('title'));
        $this->assertSame('isbn', $primary->primary_column('title'));
    }

    public function testTaxonomyColumns(): void
    {
        $taxonomy = $this->taxonomy()
            ->add_terms_list_table_column('color', 'Color', fn($c) => $c->after('name')->sortable())
            ->remove_terms_list_table_column('slug')
            ->build()
            ->extension();

        $this->assertSame(
            array('cb' => '', 'name' => 'Name', 'color' => 'Color', 'posts' => 'Count'),
            $taxonomy->visit_columns(array('cb' => '', 'name' => 'Name', 'slug' => 'Slug', 'posts' => 'Count'))
        );
        $this->assertSame(array('color' => array('color')), $taxonomy->visit_sortable_columns(array()));
    }
}

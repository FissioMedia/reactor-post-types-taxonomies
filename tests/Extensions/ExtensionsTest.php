<?php

declare(strict_types=1);

namespace Reactor\Tests\Extensions;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Exceptions\Name_Exception;
use FissioMedia\Reactor\PostTypesTaxonomies\Common\Exceptions\Registration_Exception;
use Reactor\Tests\Support\Builder_Test_Case;

/**
 * Built-in types are extended instead of registered, see
 * https://developer.wordpress.org/reference/functions/register_post_type/#reserved-post-types
 */
final class ExtensionsTest extends Builder_Test_Case
{
    public function testBuiltInPostTypeIsRejectedWithExtendHint(): void
    {
        $this->expectException(Name_Exception::class);
        $this->expectExceptionMessage('"wp_font_family" is registered by WordPress. Use extend_post_type( \'wp_font_family\' ) to add columns or meta to it.');

        $this->post_type('wp_font_family');
    }

    public function testBuiltInTaxonomyIsRejectedWithExtendHint(): void
    {
        $this->expectException(Name_Exception::class);
        $this->expectExceptionMessage('"wp_theme" is registered by WordPress. Use extend( \'wp_theme\' ) to add columns or meta to it.');

        $this->taxonomy('wp_theme');
    }

    public function testReservedNameThatIsNotATypeIsRejected(): void
    {
        $this->expectException(Name_Exception::class);
        $this->expectExceptionMessage('"author" is a reserved name');

        $this->post_type('author');
    }

    public function testExtendBuiltInPostType(): void
    {
        $extension = $this->providers->post_types()
            ->extend_post_type('post')
            ->register_post_meta('source', fn($meta) => $meta->string())
            ->add_posts_list_table_column('source', 'Source', fn($column) => $column->after('title'))
            ->remove_posts_list_table_column('comments')
            ->build();

        $this->assertSame('post', $extension->name());
        $this->assertSame(array('source' => array('type' => 'string')), $extension->post_meta());
        $this->assertTrue($extension->has_post_meta());
        $this->assertSame(
            array('title' => 'Title', 'source' => 'Source', 'date' => 'Date'),
            $extension->visit_columns(array('title' => 'Title', 'comments' => 'Comments', 'date' => 'Date'))
        );
    }

    public function testExtendPostTypeOfAnotherPlugin(): void
    {
        $extensions = $this->providers->post_types();
        $extensions->extend_post_type('product');

        $this->assertSame(array('product'), array_keys($extensions->extensions()));
        $this->assertSame(array(), $extensions->post_types());
    }

    public function testExtendBuiltInTaxonomy(): void
    {
        $extension = $this->providers->taxonomies()
            ->extend('category')
            ->register_term_meta('color', fn($meta) => $meta->string())
            ->add_terms_list_table_column('color', 'Color', fn($column) => $column->after('name'))
            ->build();

        $this->assertSame('category', $extension->name());
        $this->assertSame(array('color' => array('type' => 'string')), $extension->term_meta());
        $this->assertSame(
            array('name' => 'Name', 'color' => 'Color'),
            $extension->visit_columns(array('name' => 'Name'))
        );
    }

    public function testExtendedNameMustBeAValidKey(): void
    {
        $this->expectException(Name_Exception::class);

        $this->providers->post_types()->extend_post_type('Post');
    }

    public function testRegisteredPostTypeCannotBeExtended(): void
    {
        $post_types = $this->providers->post_types();
        $post_types->register_post_type('book');

        $this->expectException(Registration_Exception::class);
        $this->expectExceptionMessage('Post type "book" is registered with register_post_type().');

        $post_types->extend_post_type('book');
    }

    public function testExtendedPostTypeCannotBeRegistered(): void
    {
        $post_types = $this->providers->post_types();
        $post_types->extend_post_type('product');

        $this->expectException(Registration_Exception::class);
        $this->expectExceptionMessage('Post type "product" is extended with extend_post_type()');

        $post_types->register_post_type('product');
    }

    public function testRegisteredTaxonomyCannotBeExtended(): void
    {
        $taxonomies = $this->providers->taxonomies();
        $taxonomies->register('genre');

        $this->expectException(Registration_Exception::class);

        $taxonomies->extend('genre');
    }

    public function testExtendingAfterBuildThrows(): void
    {
        $post_types = $this->providers->post_types();
        $post_types->extensions();

        $this->expectException(Registration_Exception::class);

        $post_types->extend_post_type('post');
    }

    public function testExtensionsAndPostTypesAreBuiltTogether(): void
    {
        $post_types = $this->providers->post_types();
        $post_types->register_post_type('book');
        $post_types->extend_post_type('post');

        $this->assertSame(array('book'), array_keys($post_types->post_types()));
        $this->assertSame(array('post'), array_keys($post_types->extensions()));
    }
}

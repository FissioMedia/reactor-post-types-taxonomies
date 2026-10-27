<?php

declare(strict_types=1);

namespace Reactor\Tests\Support;

use FissioMedia\Reactor\PostTypesTaxonomies\Common\Factories\Provider_Factory;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders\Post_Type_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders\Taxonomy_Builder;
use PHPUnit\Framework\TestCase;

abstract class Builder_Test_Case extends TestCase
{
    protected Provider_Factory $providers;

    protected function setUp(): void
    {
        $this->providers = new Provider_Factory(self::built_in_post_types(), self::built_in_taxonomies());
    }

    /**
     * A subset of the post types WordPress registers as built-in.
     *
     * @return list<string>
     */
    protected static function built_in_post_types(): array
    {
        return array('post', 'page', 'attachment', 'wp_block', 'wp_font_family');
    }

    /**
     * A subset of the taxonomies WordPress registers as built-in.
     *
     * @return list<string>
     */
    protected static function built_in_taxonomies(): array
    {
        return array('category', 'post_tag', 'wp_theme', 'wp_pattern_category');
    }

    protected function post_type(string $name = 'book'): Post_Type_Builder
    {
        return $this->providers->post_types()->register_post_type($name);
    }

    protected function taxonomy(string $name = 'genre'): Taxonomy_Builder
    {
        return $this->providers->taxonomies()->register($name);
    }

    /**
     * Reads a nested value, asserting each step is an array with the key.
     *
     * @param array<mixed> $array
     */
    protected static function at(array $array, string ...$keys): mixed
    {
        $value = $array;

        foreach ($keys as $key) {
            self::assertIsArray($value);
            self::assertArrayHasKey($key, $value);
            $value = $value[$key];
        }

        return $value;
    }

    /**
     * Mirrors WP_Post_Type::add_supports() and add_post_type_support()
     * (wp-includes/class-wp-post-type.php, wp-includes/post.php) to show
     * the feature map WordPress derives from the supports argument.
     *
     * @param array<string, mixed> $args Post type args.
     * @return array<string, mixed>
     */
    protected static function wp_post_type_features(array $args): array
    {
        $supports = $args['supports'];
        self::assertIsArray($supports);

        $features = array();

        foreach ($supports as $feature => $feature_args) {
            if (is_array($feature_args)) {
                $features[(string) $feature] = array($feature_args);
            } else {
                self::assertIsString($feature_args);
                $features[$feature_args] = true;
            }
        }

        return $features;
    }
}

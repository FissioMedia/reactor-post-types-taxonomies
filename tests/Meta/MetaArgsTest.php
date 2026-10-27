<?php

declare(strict_types=1);

namespace Reactor\Tests\Meta;

use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Builders\Object_Meta_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Meta\Builders\Schema_Field_Builder;
use PHPUnit\Framework\Attributes\DataProvider;
use Reactor\Tests\Support\Builder_Test_Case;

/**
 * Asserts the meta $args shape against
 * https://developer.wordpress.org/reference/functions/register_meta/
 * for both register_post_meta() and register_term_meta().
 */
final class MetaArgsTest extends Builder_Test_Case
{
    /**
     * @return array<string, array{string}>
     */
    public static function objects(): array
    {
        return array(
            'post meta' => array('post'),
            'term meta' => array('term'),
        );
    }

    /**
     * @param callable(Object_Meta_Builder): mixed $configure
     * @return array<string, array<string, mixed>>
     */
    private function meta(string $object, callable $configure, string $key = 'isbn'): array
    {
        if ('post' === $object) {
            return $this->post_type()->register_post_meta($key, $configure)->build()->extension()->post_meta();
        }

        return $this->taxonomy()->register_term_meta($key, $configure)->build()->extension()->term_meta();
    }

    /**
     * @return array<string, array{0: string, 1: callable(Object_Meta_Builder): mixed, 2: string}>
     */
    public static function types(): array
    {
        $types = array(
            'string' => fn(Object_Meta_Builder $meta) => $meta->string(),
            'boolean' => fn(Object_Meta_Builder $meta) => $meta->boolean(),
            'integer' => fn(Object_Meta_Builder $meta) => $meta->integer(),
            'number' => fn(Object_Meta_Builder $meta) => $meta->number(),
            'array' => fn(Object_Meta_Builder $meta) => $meta->array(),
            'object' => fn(Object_Meta_Builder $meta) => $meta->object(),
        );

        $cases = array();

        foreach (array('post', 'term') as $object) {
            foreach ($types as $type => $configure) {
                $cases["{$object} meta {$type}"] = array($object, $configure, $type);
            }
        }

        return $cases;
    }

    /**
     * @param callable(Object_Meta_Builder): mixed $configure
     */
    #[DataProvider('types')]
    public function testType(string $object, callable $configure, string $type): void
    {
        $this->assertSame(
            array('isbn' => array('type' => $type)),
            $this->meta($object, $configure)
        );
    }

    #[DataProvider('objects')]
    public function testScalarArgs(string $object): void
    {
        $meta = $this->meta($object, fn($meta) => $meta
            ->string()
            ->label('ISBN')
            ->description('International Standard Book Number')
            ->single(true)
            ->default('')
        );

        $this->assertSame(
            array('isbn' => array(
                'type' => 'string',
                'label' => 'ISBN',
                'description' => 'International Standard Book Number',
                'single' => true,
                'default' => '',
            )),
            $meta
        );
    }

    #[DataProvider('objects')]
    public function testCallbacks(string $object): void
    {
        $sanitize = fn(mixed $value): mixed => is_string($value) ? trim($value) : $value;
        $auth = fn(): bool => true;

        $meta = $this->meta($object, fn(Object_Meta_Builder $meta) => $meta
            ->sanitize_callback($sanitize)
            ->auth_callback($auth)
        );

        $this->assertSame(
            array('isbn' => array('sanitize_callback' => $sanitize, 'auth_callback' => $auth)),
            $meta
        );
    }

    #[DataProvider('objects')]
    public function testShowInRestBool(string $object): void
    {
        $this->assertSame(
            array('isbn' => array('show_in_rest' => true)),
            $this->meta($object, fn($meta) => $meta->show_in_rest(true))
        );
    }

    #[DataProvider('objects')]
    public function testPrepareCallbackAndSchemaShareShowInRest(string $object): void
    {
        $prepare = fn(mixed $value): mixed => $value;

        $meta = $this->meta($object, fn(Object_Meta_Builder $meta) => $meta
            ->show_in_rest(true)
            ->prepare_callback($prepare)
            ->schema(fn($schema) => $schema->array()->items(fn($items) => $items->string()))
        );

        $this->assertSame(
            array(
                'prepare_callback' => $prepare,
                'schema' => array('type' => 'array', 'items' => array('type' => 'string')),
            ),
            self::at($meta, 'isbn', 'show_in_rest')
        );
    }

    #[DataProvider('objects')]
    public function testRestOptionsImplyShowInRest(string $object): void
    {
        $meta = $this->meta($object, fn($meta) => $meta->schema(fn($schema) => $schema->object()));

        $this->assertSame(
            array('isbn' => array('show_in_rest' => array('schema' => array('type' => 'object')))),
            $meta
        );
    }

    #[DataProvider('objects')]
    public function testShowInRestFalseWinsOverRestOptions(string $object): void
    {
        $meta = $this->meta($object, fn($meta) => $meta
            ->show_in_rest(false)
            ->prepare_callback(fn($value) => $value)
            ->schema(fn($schema) => $schema->object())
        );

        $this->assertSame(array('isbn' => array('show_in_rest' => false)), $meta);
    }

    #[DataProvider('objects')]
    public function testObjectSchema(string $object): void
    {
        $meta = $this->meta($object, fn($meta) => $meta
            ->object()
            ->single(true)
            ->schema(fn($schema) => $schema
                ->object()
                ->property('email', fn($field) => $field->string()->email())
                ->property('updated', fn($field) => $field->string()->date_time())
                ->additional_properties(fn($field) => $field->integer())
            )
        );

        $this->assertSame(
            array('isbn' => array(
                'type' => 'object',
                'single' => true,
                'show_in_rest' => array(
                    'schema' => array(
                        'type' => 'object',
                        'additionalProperties' => array('type' => 'integer'),
                        'properties' => array(
                            'email' => array('type' => 'string', 'format' => 'email'),
                            'updated' => array('type' => 'string', 'format' => 'date-time'),
                        ),
                    ),
                ),
            )),
            $meta
        );
    }

    #[DataProvider('objects')]
    public function testArrayOfObjectsSchema(string $object): void
    {
        $meta = $this->meta($object, fn($meta) => $meta
            ->array()
            ->schema(fn($schema) => $schema
                ->array()
                ->unique_items(true)
                ->item_property('url', fn($field) => $field->string()->uri())
                ->item_property('color', fn($field) => $field->string()->hex_color())
            )
        );

        $this->assertSame(
            array(
                'type' => 'array',
                'uniqueItems' => true,
                'items' => array(
                    'type' => 'object',
                    'properties' => array(
                        'url' => array('type' => 'string', 'format' => 'uri'),
                        'color' => array('type' => 'string', 'format' => 'hex-color'),
                    ),
                ),
            ),
            self::at($meta, 'isbn', 'show_in_rest', 'schema')
        );
    }

    /**
     * @return array<string, array{0: callable(Schema_Field_Builder): mixed, 1: string}>
     */
    public static function formats(): array
    {
        return array(
            'hex_color' => array(fn(Schema_Field_Builder $field) => $field->hex_color(), 'hex-color'),
            'date_time' => array(fn(Schema_Field_Builder $field) => $field->date_time(), 'date-time'),
            'email' => array(fn(Schema_Field_Builder $field) => $field->email(), 'email'),
            'uri' => array(fn(Schema_Field_Builder $field) => $field->uri(), 'uri'),
            'ip' => array(fn(Schema_Field_Builder $field) => $field->ip(), 'ip'),
            'uuid' => array(fn(Schema_Field_Builder $field) => $field->uuid(), 'uuid'),
            'text_field' => array(fn(Schema_Field_Builder $field) => $field->text_field(), 'text-field'),
            'textarea_field' => array(fn(Schema_Field_Builder $field) => $field->textarea_field(), 'textarea-field'),
        );
    }

    /**
     * @param callable(Schema_Field_Builder): mixed $configure
     */
    #[DataProvider('formats')]
    public function testSchemaFieldFormats(callable $configure, string $format): void
    {
        $meta = $this->meta('post', fn(Object_Meta_Builder $meta) => $meta->schema(
            fn($schema) => $schema->object()->property('field', $configure)
        ));

        $this->assertSame(
            array('format' => $format),
            self::at($meta, 'isbn', 'show_in_rest', 'schema', 'properties', 'field')
        );
    }

    public function testRevisionsEnabledForPostMeta(): void
    {
        $this->assertSame(
            array('isbn' => array('revisions_enabled' => true)),
            $this->post_type()
                ->register_post_meta('isbn', fn($meta) => $meta->revisions_enabled(true))
                ->build()
                ->extension()
                ->post_meta()
        );
    }

    public function testMultipleMetaKeys(): void
    {
        $meta = $this->post_type()
            ->register_post_meta('isbn', fn($meta) => $meta->string())
            ->register_post_meta('pages', fn($meta) => $meta->integer())
            ->register_post_meta('isbn', fn($meta) => $meta->single(true))
            ->build()
            ->extension()
            ->post_meta();

        $this->assertSame(
            array(
                'isbn' => array('type' => 'string', 'single' => true),
                'pages' => array('type' => 'integer'),
            ),
            $meta
        );
    }
}

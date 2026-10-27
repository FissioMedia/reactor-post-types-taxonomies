<?php

declare(strict_types=1);

/**
 * State of the in-memory WordPress stand-ins in wp-stubs.php: registered
 * hooks, recorded calls and configured failures.
 */
final class WP_Stubs
{
    /**
     * @var array<string, array<int, array{0: callable, 1: int, 2: int}>>
     */
    public static array $hooks = array();

    /**
     * @var array<string, list<list<mixed>>>
     */
    public static array $calls = array();

    /**
     * @var list<string>
     */
    public static array $doing_it_wrong_meta = array();

    /**
     * @var list<string>
     */
    public static array $failing_types = array();

    /**
     * @var list<string>
     */
    public static array $built_in_post_types = array('post', 'page');

    /**
     * @var list<string>
     */
    public static array $built_in_taxonomies = array('category', 'post_tag');

    public static bool $is_admin = true;

    public static bool $main_query = true;

    public static function reset(): void
    {
        self::$hooks = array();
        self::$calls = array();
        self::$doing_it_wrong_meta = array();
        self::$failing_types = array();
        self::$built_in_post_types = array('post', 'page');
        self::$built_in_taxonomies = array('category', 'post_tag');
        self::$is_admin = true;
        self::$main_query = true;
    }

    /**
     * @param list<mixed> $args
     */
    public static function record(string $function, array $args): void
    {
        self::$calls[$function][] = $args;
    }

    /**
     * @return list<list<mixed>>
     */
    public static function calls(string $function): array
    {
        return self::$calls[$function] ?? array();
    }

    /**
     * @return list<array{0: callable, 1: int, 2: int}>
     */
    public static function callbacks(string $tag): array
    {
        $hooks = array_values(self::$hooks[$tag] ?? array());

        usort($hooks, fn(array $a, array $b): int => $a[1] <=> $b[1]);

        return $hooks;
    }

    /**
     * @param array{0: string, 1: mixed, 2?: mixed} $args
     */
    public static function register_type(string $function, array $args): object
    {
        self::record($function, $args);

        if (in_array($args[0], self::$failing_types, true)) {
            return new WP_Error('invalid', "Invalid type \"{$args[0]}\".");
        }

        return (object) array('name' => $args[0]);
    }

    /**
     * @param array{0: string, 1: string, 2: mixed} $args
     */
    public static function register_meta(string $function, array $args): bool
    {
        self::record($function, $args);

        if (in_array($args[1], self::$doing_it_wrong_meta, true)) {
            do_action('doing_it_wrong_run', 'register_meta', "Invalid meta \"{$args[1]}\".", '4.6.0');
        }

        return true;
    }
}

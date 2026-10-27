<?php

declare(strict_types=1);

/**
 * Minimal in-memory stand-ins for the WordPress functions the hooks classes
 * call, so registration can be asserted without loading WordPress. Their
 * state lives in WP_Stubs.
 */

function add_filter(string $tag, callable $callback, int $priority = 10, int $accepted_args = 1): bool
{
    WP_Stubs::$hooks[$tag][] = array($callback, $priority, $accepted_args);

    return true;
}

function add_action(string $tag, callable $callback, int $priority = 10, int $accepted_args = 1): bool
{
    return add_filter($tag, $callback, $priority, $accepted_args);
}

function remove_action(string $tag, callable $callback, int $priority = 10): bool
{
    foreach (WP_Stubs::$hooks[$tag] ?? array() as $index => $hook) {
        if ($hook[0] === $callback && $hook[1] === $priority) {
            unset(WP_Stubs::$hooks[$tag][$index]);

            return true;
        }
    }

    return false;
}

function apply_filters(string $tag, mixed $value, mixed ...$args): mixed
{
    foreach (WP_Stubs::callbacks($tag) as list($callback, , $accepted_args)) {
        $value = $callback(...array_slice(array($value, ...$args), 0, $accepted_args));
    }

    return $value;
}

function do_action(string $tag, mixed ...$args): void
{
    foreach (WP_Stubs::callbacks($tag) as list($callback, , $accepted_args)) {
        $callback(...array_slice($args, 0, $accepted_args));
    }
}

final class WP_Error
{
    public function __construct(
        private string $code,
        private string $message
    ) {}

    public function get_error_message(): string
    {
        return $this->message;
    }
}

function is_wp_error(mixed $thing): bool
{
    return $thing instanceof WP_Error;
}

function register_post_type(string $post_type, array $args = array()): object
{
    return WP_Stubs::register_type(__FUNCTION__, array($post_type, $args));
}

function register_taxonomy(string $taxonomy, array|string $object_type, array $args = array()): object
{
    return WP_Stubs::register_type(__FUNCTION__, array($taxonomy, $object_type, $args));
}

function register_post_meta(string $post_type, string $meta_key, array $args): bool
{
    return WP_Stubs::register_meta(__FUNCTION__, array($post_type, $meta_key, $args));
}

function register_term_meta(string $taxonomy, string $meta_key, array $args): bool
{
    return WP_Stubs::register_meta(__FUNCTION__, array($taxonomy, $meta_key, $args));
}

function get_post_types(array $args = array()): array
{
    return WP_Stubs::$built_in_post_types;
}

function get_taxonomies(array $args = array()): array
{
    return WP_Stubs::$built_in_taxonomies;
}

function add_post_type_support(string $post_type, string $feature): void
{
    WP_Stubs::record(__FUNCTION__, array($post_type, $feature));
}

function is_admin(): bool
{
    return WP_Stubs::$is_admin;
}

final class WP_Query
{
    /**
     * @param array<string, mixed> $query_vars
     */
    public function __construct(
        public array $query_vars = array()
    ) {}

    public function get(string $query_var): mixed
    {
        return $this->query_vars[$query_var] ?? '';
    }

    public function set(string $query_var, mixed $value): void
    {
        $this->query_vars[$query_var] = $value;
    }

    public function is_main_query(): bool
    {
        return WP_Stubs::$main_query;
    }
}

final class WP_Term_Query
{
    /**
     * @param array<string, mixed> $query_vars
     */
    public function __construct(
        public array $query_vars = array()
    ) {}
}

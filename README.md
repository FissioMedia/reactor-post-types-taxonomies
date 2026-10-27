# Reactor Post Types and Taxonomies

Fluent, fully typed builders for registering custom post types and taxonomies in WordPress, with their meta, admin list table columns and labels.

Every option of [`register_post_type()`](https://developer.wordpress.org/reference/functions/register_post_type/), [`register_taxonomy()`](https://developer.wordpress.org/reference/functions/register_taxonomy/) and [`register_meta()`](https://developer.wordpress.org/reference/functions/register_meta/) is a method, so your IDE completes and type checks them instead of you remembering array keys.

```php
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Post_Types_Provider;

add_action( 'reactor_post_types_init', function ( Post_Types_Provider $post_types ): void {
	$post_types->register_post_type( 'book' )
		->label( 'Books' )
		->public( true )
		->show_in_rest( true )
		->supports( fn( $supports ) => $supports->title()->editor()->thumbnail() );
} );
```

## Requirements

- WordPress 6.5 or later
- PHP 8.3 or later

## Installation

Install it as a regular plugin and activate it. The plugin can also be bundled in several plugins or themes: like Action Scheduler, each copy registers its version and only the latest one is loaded.

## Registering

Post types and taxonomies are registered on two actions, which run on `init` at priority 1, right after WordPress registers its own types:

| Action | Receives |
|---|---|
| `reactor_post_types_init` | `Post_Types_Provider` |
| `reactor_taxonomies_init` | `Taxonomies_Provider` |

Calling `register_post_type( 'book' )` again returns the same builder, so several features can add to one post type. Once the action has run, the types are built and registered, and registering more throws a `Registration_Exception` telling you to use the action.

### Post types

Scalar options are methods named after their `register_post_type()` key. Options with another value type have their own methods:

```php
$post_types->register_post_type( 'book' )
	->description( 'Books in the library.' )
	->public( true )
	->hierarchical( false )
	->show_in_rest( true )
	->menu_icon( 'dashicons-book' )
	->menu_position( 25 )
	->show_in_parent_menu( 'tools.php' )        // show_in_menu as a string
	->capability_types( 'book', 'books' )       // capability_type as an array
	->archive_slug( 'library' )                 // has_archive as a string
	->disable_query_var()                       // query_var => false
	->template( array( array( 'core/paragraph' ) ) )
	->template_lock_content_only();
```

Grouped options are configured with a callback, which receives a typed builder:

```php
$post_types->register_post_type( 'book' )
	->labels( fn( $labels ) => $labels
		->name( 'Books' )
		->singular_name( 'Book' )
	)
	->supports( fn( $supports ) => $supports
		->title()
		->editor()
		->custom( 'my_feature', array( 'option' => true ) )
	)
	->rewrite( fn( $rewrite ) => $rewrite->slug( 'books' )->with_front( false ) )
	->capabilities( fn( $capabilities ) => $capabilities->edit_posts( 'edit_books' ) );
```

`supports( fn( $supports ) => $supports->disabled() )` and `rewrite( fn( $rewrite ) => $rewrite->disabled() )` pass `false`.

### Taxonomies

```php
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Taxonomies_Provider;

add_action( 'reactor_taxonomies_init', function ( Taxonomies_Provider $taxonomies ): void {
	$taxonomies->register( 'genre' )
		->object_type( 'book' )
		->hierarchical( true )
		->show_in_rest( true )
		->show_admin_column( true )
		->manage_posts_filter( true )            // a dropdown filter on the posts list
		->default_term( fn( $term ) => $term->name( 'Fiction' )->slug( 'fiction' ) );
} );
```

### Names

Names are validated where you register them: lowercase letters, digits, `_` and `-`, at most 20 characters for post types and 32 for taxonomies. Names of types WordPress registers itself, e.g. `post` or `category`, and names WordPress reserves, e.g. `author`, are rejected.

## Labels

Write the labels by hand with `labels()`, or generate the labels containing the noun with a preset. Labels set with `labels()` always take precedence over the preset, and labels without the noun, e.g. "Add" or "Featured image", are left to WordPress and its translations.

```php
use FissioMedia\Reactor\PostTypesTaxonomies\Labels\Presets\English_Labels;
use FissioMedia\Reactor\PostTypesTaxonomies\Labels\Presets\Finnish_Labels;

$post_types->register_post_type( 'book' )
	->label_preset( new English_Labels( 'book', 'books' ) );

$post_types->register_post_type( 'event' )
	->label_preset( new English_Labels( 'event', 'events' ) );   // "A link to an event."

$taxonomies->register( 'shelf' )
	->label_preset( new Finnish_Labels(
		'hylly',      // nominative
		'hyllyt',     // nominative plural
		'hyllyä',     // partitive
		'hyllyjä',    // partitive plural
		'hyllyn',     // genitive
		'hyllyjen',   // genitive plural
		'hyllyyn'     // illative
	) )
	->labels( fn( $labels ) => $labels->menu_name( 'Kirjahyllyt' ) );
```

The nouns are given as they appear mid-sentence and capitalized where needed. Languages inflect nouns differently, so each language has its own preset: English needs the singular and plural, Finnish the seven cases its labels use. Other languages can be added by implementing `Label_Preset_Interface`.

## Meta

`register_post_meta()` and `register_term_meta()` take the meta key and a callback receiving a meta builder:

```php
$post_types->register_post_type( 'book' )
	->register_post_meta( 'isbn', fn( $meta ) => $meta
		->string()
		->single( true )
		->show_in_rest( true )
		->sanitize_callback( 'sanitize_text_field' )
	)
	->register_post_meta( 'authors', fn( $meta ) => $meta
		->array()
		->schema( fn( $schema ) => $schema
			->array()
			->item_property( 'name', fn( $field ) => $field->string() )
			->item_property( 'url', fn( $field ) => $field->string()->uri() )
		)
	);
```

A schema or `prepare_callback()` puts the meta in the REST API, unless you explicitly call `show_in_rest( false )`. Registering post meta adds the `custom-fields` support the REST API needs, keeping WordPress's default `title` and `editor` support when you have not configured supports yourself.

## List table columns

Add, move and remove columns of the admin posts and terms lists:

```php
$post_types->register_post_type( 'book' )
	->add_posts_list_table_column( 'isbn', 'ISBN', fn( $column ) => $column
		->after( 'title' )
		->sortable()
		->callback( function ( int $post_id ): void {
			echo esc_html( get_post_meta( $post_id, 'isbn', true ) );
		} )
	)
	->remove_posts_list_table_column( 'comments' );

$taxonomies->register( 'genre' )
	->add_terms_list_table_column( 'color', 'Color', fn( $column ) => $column->first()->primary() );
```

Positions are `first()`, `last()`, `before( $key )` and `after( $key )`; columns are appended by default.

### Sorting

`sortable()` sorts the column by the meta with the column's key, numerically when that meta is registered as an integer or number. Sort by another meta key with `sort_by_meta( 'other_key' )`. Posts and terms without the meta stay in the list. The sort indicator is configured with `initial_sort()`, `initial_order()`, `sort_label()` and `sorted_description()`, see `WP_List_Table::get_sortable_columns()`.

## Extending existing types

Add columns and meta to types registered elsewhere, by WordPress or another plugin:

```php
$post_types->extend_post_type( 'post' )
	->register_post_meta( 'source', fn( $meta ) => $meta->string()->single( true )->show_in_rest( true ) )
	->add_posts_list_table_column( 'source', 'Source', fn( $column ) => $column->after( 'title' )->sortable() );

$taxonomies->extend( 'category' )
	->register_term_meta( 'color', fn( $meta ) => $meta->string() )
	->add_terms_list_table_column( 'color', 'Color', fn( $column ) => $column->after( 'name' ) );
```

Registration options, labels and supports of existing types are not changed. A type can either be registered or extended here, not both.

## Unlisted args

For a registration arg without a method there is `arg()`, an unchecked escape hatch; see its docblock.

## Errors

A post type, taxonomy or meta key that fails to register is reported and skipped, and the rest are still registered. Errors are logged and shown as an admin notice.

## Development

The plugin keeps WordPress at its edges: builders and models are plain PHP, and the classes in `src/Hooks` hand them to WordPress. The tests run without WordPress.

```bash
composer install
composer test      # PHPUnit
composer analyse   # PHPStan at level max, src and tests
```

<?php

declare(strict_types=1);

namespace Reactor\Tests\Labels;

use FissioMedia\Reactor\PostTypesTaxonomies\Labels\Label_Preset_Interface;
use FissioMedia\Reactor\PostTypesTaxonomies\Labels\Presets\English_Labels;
use FissioMedia\Reactor\PostTypesTaxonomies\Labels\Presets\Finnish_Labels;
use FissioMedia\Reactor\PostTypesTaxonomies\PostTypes\Builders\Post_Type_Labels_Builder;
use FissioMedia\Reactor\PostTypesTaxonomies\Taxonomies\Builders\Taxonomy_Labels_Builder;
use PHPUnit\Framework\Attributes\DataProvider;
use Reactor\Tests\Support\Builder_Test_Case;

/**
 * The expected wording follows the WordPress core labels of posts, pages,
 * tags and categories, and their Finnish translation.
 */
final class LabelPresetsTest extends Builder_Test_Case
{
    private static function english(): English_Labels
    {
        return new English_Labels('book', 'books');
    }

    private static function finnish(): Finnish_Labels
    {
        return new Finnish_Labels('kirja', 'kirjat', 'kirjaa', 'kirjoja', 'kirjan', 'kirjojen', 'kirjaan');
    }

    public function testEnglishPostTypeLabels(): void
    {
        $this->assertSame(
            array(
                'name' => 'Books',
                'singular_name' => 'Book',
                'menu_name' => 'Books',
                'add_new_item' => 'Add Book',
                'edit_item' => 'Edit Book',
                'new_item' => 'New Book',
                'view_item' => 'View Book',
                'view_items' => 'View Books',
                'search_items' => 'Search Books',
                'not_found' => 'No books found.',
                'not_found_in_trash' => 'No books found in Trash.',
                'all_items' => 'All Books',
                'archives' => 'Book Archives',
                'attributes' => 'Book Attributes',
                'insert_into_item' => 'Insert into book',
                'uploaded_to_this_item' => 'Uploaded to this book',
                'filter_items_list' => 'Filter books list',
                'items_list_navigation' => 'Books list navigation',
                'items_list' => 'Books list',
                'item_published' => 'Book published.',
                'item_published_privately' => 'Book published privately.',
                'item_reverted_to_draft' => 'Book reverted to draft.',
                'item_trashed' => 'Book trashed.',
                'item_scheduled' => 'Book scheduled.',
                'item_updated' => 'Book updated.',
                'item_link' => 'Book Link',
                'item_link_description' => 'A link to a book.',
            ),
            self::english()->post_type_labels(false)
        );
    }

    public function testFinnishPostTypeLabels(): void
    {
        $this->assertSame(
            array(
                'name' => 'Kirjat',
                'singular_name' => 'Kirja',
                'menu_name' => 'Kirjat',
                'add_new_item' => 'Lisää kirja',
                'edit_item' => 'Muokkaa kirjaa',
                'new_item' => 'Uusi kirja',
                'view_item' => 'Näytä kirja',
                'view_items' => 'Näytä kirjat',
                'search_items' => 'Etsi kirjoja',
                'not_found' => 'Kirjoja ei löytynyt.',
                'not_found_in_trash' => 'Kirjoja ei löytynyt roskakorista.',
                'all_items' => 'Kaikki kirjat',
                'archives' => 'Kirjojen arkisto',
                'attributes' => 'Kirjan ominaisuudet',
                'insert_into_item' => 'Lisää kirjaan',
                'uploaded_to_this_item' => 'Liitetty tähän kirjaan',
                'filter_items_list' => 'Suodata kirjoja',
                'items_list_navigation' => 'Kirjojen selaus',
                'items_list' => 'Kirjojen listaus',
                'item_published' => 'Kirja on julkaistu.',
                'item_published_privately' => 'Kirja on julkaistu yksityisesti.',
                'item_reverted_to_draft' => 'Kirja on muunnettu luonnokseksi.',
                'item_trashed' => 'Kirja on siirretty roskakoriin.',
                'item_scheduled' => 'Kirja on ajastettu.',
                'item_updated' => 'Kirja on päivitetty.',
                'item_link' => 'Linkki kirjaan',
                'item_link_description' => 'Linkki kirjaan.',
            ),
            self::finnish()->post_type_labels(false)
        );
    }

    public function testHierarchicalPostTypeAddsParentLabel(): void
    {
        $this->assertSame('Parent Book:', self::english()->post_type_labels(true)['parent_item_colon']);
        $this->assertSame('Ylätason kirja:', self::finnish()->post_type_labels(true)['parent_item_colon']);
        $this->assertArrayNotHasKey('parent_item_colon', self::english()->post_type_labels(false));
    }

    public function testEnglishTaxonomyLabels(): void
    {
        $labels = (new English_Labels('genre', 'genres'))->taxonomy_labels(false);

        $this->assertSame('Genres', $labels['name']);
        $this->assertSame('Popular Genres', $labels['popular_items']);
        $this->assertSame('Separate genres with commas', $labels['separate_items_with_commas']);
        $this->assertSame('Choose from the most used genres', $labels['choose_from_most_used']);
        $this->assertSame('New Genre Name', $labels['new_item_name']);
        $this->assertSame('&larr; Go to Genres', $labels['back_to_items']);

        $hierarchical = (new English_Labels('genre', 'genres'))->taxonomy_labels(true);

        $this->assertSame('Parent Genre', $hierarchical['parent_item']);
        $this->assertSame('Filter by genre', $hierarchical['filter_by_item']);
    }

    public function testFinnishTaxonomyLabels(): void
    {
        $preset = new Finnish_Labels('kategoria', 'kategoriat', 'kategoriaa', 'kategorioita', 'kategorian', 'kategorioiden', 'kategoriaan');

        $labels = $preset->taxonomy_labels(false);

        $this->assertSame('Kategoriat', $labels['name']);
        $this->assertSame('Etsi kategorioita', $labels['search_items']);
        $this->assertSame('Muokkaa kategoriaa', $labels['edit_item']);
        $this->assertSame('Uusi kategorian nimi', $labels['new_item_name']);
        $this->assertSame('Kategorioita ei löytynyt.', $labels['not_found']);
        $this->assertSame('Ei kategorioita', $labels['no_terms']);
        $this->assertSame('Kategorioiden listaus', $labels['items_list']);
        $this->assertSame('Valitse eniten käytettyjen kategorioiden joukosta', $labels['choose_from_most_used']);

        $hierarchical = $preset->taxonomy_labels(true);

        $this->assertSame('Ylätason kategoria', $hierarchical['parent_item']);
        $this->assertSame('Suodata kategorian mukaan', $hierarchical['filter_by_item']);
    }

    /**
     * @return array<string, array{Label_Preset_Interface}>
     */
    public static function presetKeys(): array
    {
        return array(
            'english' => array(self::english()),
            'finnish' => array(self::finnish()),
        );
    }

    /**
     * WordPress uses some taxonomy labels only for hierarchical or only for
     * flat taxonomies, e.g. a set popular_items shows a tag cloud.
     */
    #[DataProvider('presetKeys')]
    public function testTaxonomyLabelsDependOnHierarchy(Label_Preset_Interface $preset): void
    {
        $flat_only = array('popular_items', 'separate_items_with_commas', 'add_or_remove_items', 'choose_from_most_used');
        $hierarchical_only = array('parent_item', 'parent_item_colon', 'filter_by_item');

        $flat = array_keys($preset->taxonomy_labels(false));
        $hierarchical = array_keys($preset->taxonomy_labels(true));

        $this->assertSame($flat_only, array_values(array_intersect($flat, $flat_only)));
        $this->assertSame(array(), array_values(array_intersect($flat, $hierarchical_only)));
        $this->assertSame($hierarchical_only, array_values(array_intersect($hierarchical, $hierarchical_only)));
        $this->assertSame(array(), array_values(array_intersect($hierarchical, $flat_only)));
    }

    #[DataProvider('presetKeys')]
    public function testPresetKeysAreDocumentedLabels(Label_Preset_Interface $preset): void
    {
        foreach (array_keys($preset->post_type_labels(true)) as $key) {
            $this->assertTrue(method_exists(Post_Type_Labels_Builder::class, $key), "Unknown post type label {$key}.");
        }

        foreach (array_keys($preset->taxonomy_labels(true) + $preset->taxonomy_labels(false)) as $key) {
            $this->assertTrue(method_exists(Taxonomy_Labels_Builder::class, $key), "Unknown taxonomy label {$key}.");
        }
    }

    public function testArticleIsGuessedAndCanBeGiven(): void
    {
        $this->assertSame('A link to an event.', (new English_Labels('event', 'events'))->post_type_labels(false)['item_link_description']);
        $this->assertSame('A link to a unit.', (new English_Labels('unit', 'units', 'a'))->post_type_labels(false)['item_link_description']);
    }

    public function testMultiWordAndNonAsciiNouns(): void
    {
        $this->assertSame('Case Studies', (new English_Labels('case study', 'case studies'))->post_type_labels(false)['name']);

        $preset = new Finnish_Labels('äänite', 'äänitteet', 'äänitettä', 'äänitteitä', 'äänitteen', 'äänitteiden', 'äänitteeseen');

        $this->assertSame('Äänitteet', $preset->post_type_labels(false)['name']);
        $this->assertSame('Äänitteitä ei löytynyt.', $preset->post_type_labels(false)['not_found']);
    }

    public function testPostTypeBuilderAppliesPresetWithExplicitLabelsWinning(): void
    {
        $args = $this->post_type()
            ->labels(fn($labels) => $labels->archives('Kirja-arkisto'))
            ->label_preset(self::finnish())
            ->hierarchical(true)
            ->build()
            ->args();

        $labels = self::at($args, 'labels');
        $this->assertIsArray($labels);

        $this->assertSame('Kirja-arkisto', $labels['archives']);
        $this->assertSame('Kirjat', $labels['name']);
        $this->assertSame('Ylätason kirja:', $labels['parent_item_colon']);
        $this->assertArrayNotHasKey('add_new', $labels);
    }

    public function testTaxonomyBuilderAppliesPresetForItsHierarchy(): void
    {
        $flat = $this->taxonomy('genre')->label_preset(new English_Labels('genre', 'genres'))->build()->args();
        $hierarchical = $this->taxonomy('shelf')
            ->label_preset(new English_Labels('shelf', 'shelves'))
            ->hierarchical(true)
            ->labels(fn($labels) => $labels->name('Bookshelves'))
            ->build()
            ->args();

        $flat_labels = self::at($flat, 'labels');
        $this->assertIsArray($flat_labels);
        $this->assertSame('Popular Genres', $flat_labels['popular_items']);
        $this->assertArrayNotHasKey('parent_item', $flat_labels);

        $hierarchical_labels = self::at($hierarchical, 'labels');
        $this->assertIsArray($hierarchical_labels);
        $this->assertSame('Bookshelves', $hierarchical_labels['name']);
        $this->assertSame('Parent Shelf', $hierarchical_labels['parent_item']);
        $this->assertArrayNotHasKey('popular_items', $hierarchical_labels);
    }
}

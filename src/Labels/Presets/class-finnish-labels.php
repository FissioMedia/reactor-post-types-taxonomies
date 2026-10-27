<?php

declare(strict_types=1);

namespace FissioMedia\Reactor\PostTypesTaxonomies\Labels\Presets;

use FissioMedia\Reactor\PostTypesTaxonomies\Labels\Label_Preset_Interface;

/**
 * Finnish labels following the wording of the WordPress Finnish
 * translation of the post, page, tag and category labels.
 *
 * Finnish nouns inflect by case, so the labels need the noun in each case
 * they use, given as they appear mid-sentence, e.g. for "kirja":
 * kirja, kirjat, kirjaa, kirjoja, kirjan, kirjojen, kirjaan.
 *
 * Compound words, e.g. "Kirja-arkisto", are not generated. Labels that
 * core translates as compounds use a genitive phrase instead.
 */
final class Finnish_Labels implements Label_Preset_Interface
{
	public function __construct(
		private string $nominative,
		private string $nominative_plural,
		private string $partitive,
		private string $partitive_plural,
		private string $genitive,
		private string $genitive_plural,
		private string $illative
	) {}

	public function post_type_labels( bool $hierarchical ): array
	{
		$labels = array(
			'name' => $this->capitalize( $this->nominative_plural ),
			'singular_name' => $this->capitalize( $this->nominative ),
			'menu_name' => $this->capitalize( $this->nominative_plural ),
			'add_new_item' => "Lisää {$this->nominative}",
			'edit_item' => "Muokkaa {$this->partitive}",
			'new_item' => "Uusi {$this->nominative}",
			'view_item' => "Näytä {$this->nominative}",
			'view_items' => "Näytä {$this->nominative_plural}",
			'search_items' => "Etsi {$this->partitive_plural}",
			'not_found' => "{$this->capitalize( $this->partitive_plural )} ei löytynyt.",
			'not_found_in_trash' => "{$this->capitalize( $this->partitive_plural )} ei löytynyt roskakorista.",
			'all_items' => "Kaikki {$this->nominative_plural}",
			'archives' => "{$this->capitalize( $this->genitive_plural )} arkisto",
			'attributes' => "{$this->capitalize( $this->genitive )} ominaisuudet",
			'insert_into_item' => "Lisää {$this->illative}",
			'uploaded_to_this_item' => "Liitetty tähän {$this->illative}",
			'filter_items_list' => "Suodata {$this->partitive_plural}",
			'items_list_navigation' => "{$this->capitalize( $this->genitive_plural )} selaus",
			'items_list' => "{$this->capitalize( $this->genitive_plural )} listaus",
			'item_published' => "{$this->capitalize( $this->nominative )} on julkaistu.",
			'item_published_privately' => "{$this->capitalize( $this->nominative )} on julkaistu yksityisesti.",
			'item_reverted_to_draft' => "{$this->capitalize( $this->nominative )} on muunnettu luonnokseksi.",
			'item_trashed' => "{$this->capitalize( $this->nominative )} on siirretty roskakoriin.",
			'item_scheduled' => "{$this->capitalize( $this->nominative )} on ajastettu.",
			'item_updated' => "{$this->capitalize( $this->nominative )} on päivitetty.",
			'item_link' => "Linkki {$this->illative}",
			'item_link_description' => "Linkki {$this->illative}.",
		);

		if ( $hierarchical ) {
			$labels['parent_item_colon'] = "Ylätason {$this->nominative}:";
		}

		return $labels;
	}

	public function taxonomy_labels( bool $hierarchical ): array
	{
		$labels = array(
			'name' => $this->capitalize( $this->nominative_plural ),
			'singular_name' => $this->capitalize( $this->nominative ),
			'menu_name' => $this->capitalize( $this->nominative_plural ),
			'search_items' => "Etsi {$this->partitive_plural}",
			'all_items' => "Kaikki {$this->nominative_plural}",
			'edit_item' => "Muokkaa {$this->partitive}",
			'view_item' => "Näytä {$this->nominative}",
			'update_item' => "Päivitä {$this->nominative}",
			'add_new_item' => "Lisää {$this->nominative}",
			'new_item_name' => "Uusi {$this->genitive} nimi",
			'not_found' => "{$this->capitalize( $this->partitive_plural )} ei löytynyt.",
			'no_terms' => "Ei {$this->partitive_plural}",
			'items_list_navigation' => "{$this->capitalize( $this->genitive_plural )} selaus",
			'items_list' => "{$this->capitalize( $this->genitive_plural )} listaus",
			'back_to_items' => "&larr; Siirry {$this->genitive_plural} listaukseen",
			'item_link' => "Linkki {$this->illative}",
			'item_link_description' => "Linkki {$this->illative}.",
		);

		if ( $hierarchical ) {
			return $labels + array(
				'parent_item' => "Ylätason {$this->nominative}",
				'parent_item_colon' => "Ylätason {$this->nominative}:",
				'filter_by_item' => "Suodata {$this->genitive} mukaan",
			);
		}

		return $labels + array(
			'popular_items' => "Suositut {$this->nominative_plural}",
			'separate_items_with_commas' => "Erottele {$this->nominative_plural} pilkulla",
			'add_or_remove_items' => "Lisää tai poista {$this->partitive_plural}",
			'choose_from_most_used' => "Valitse eniten käytettyjen {$this->genitive_plural} joukosta",
		);
	}

	/**
	 * Multibyte safe ucfirst(), e.g. for nouns starting with Ä or Ö.
	 */
	private function capitalize( string $noun ): string
	{
		return mb_strtoupper( mb_substr( $noun, 0, 1 ) ) . mb_substr( $noun, 1 );
	}
}

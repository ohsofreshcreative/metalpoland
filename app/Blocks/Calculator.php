<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;
use App\Support\SectionBackgrounds;
use App\Support\SectionClasses;

class Calculator extends Block
{
	public $name = 'Kalkulator wag';
	public $description = 'calculator - przelicznik wagi wyrobów hutniczych';
	public $slug = 'calculator';
	public $category = 'formatting';
	public $icon = 'calculator';
	public $keywords = ['kalkulator', 'przelicznik', 'waga'];
	public $mode = 'edit';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
	];

	/**
	 * Domyślne metale (gęstość w kg/dm³) – używane, gdy repeater w bloku jest pusty.
	 */
	public const DEFAULT_METALS = [
		['name' => 'Aluminium', 'density' => '2.7'],
		['name' => 'Brąz aluminiowy', 'density' => '7.6'],
		['name' => 'Brąz cynowy', 'density' => '8.8'],
		['name' => 'Miedź', 'density' => '8.9'],
		['name' => 'Mosiądz', 'density' => '8.5'],
		['name' => 'Nikiel', 'density' => '8.6'],
		['name' => 'Nowe srebro', 'density' => '8.5'],
		['name' => 'Ołów', 'density' => '11.6'],
		['name' => 'Srebro', 'density' => '10.5'],
		['name' => 'Stal', 'density' => '7.85'],
		['name' => 'Stal nierdzewna', 'density' => '8.05'],
		['name' => 'Stopy Cu-Ni', 'density' => '8.9'],
		['name' => 'Tytan', 'density' => '4.51'],
		['name' => 'Żeliwo', 'density' => '7.2'],
	];

	/**
	 * Kształty: klucz => [nazwa, grafika, pola]. Wzory liczone w resources/js/blocks/calculator.js.
	 */
	protected function shapes(): array
	{
		$d = 'Średnica zew.';
		$h = 'Wysokość';
		$w = 'Szerokość';
		$t = 'Grubość ściany';
		$l = 'Długość';

		return [
			'prety_okragly' => ['name' => 'Pręty okrągłe', 'image' => 'walec', 'fields' => ['srednica_zew' => $d, 'dlugosc' => $l]],
			'rura_okragla' => ['name' => 'Rura okrągła', 'image' => 'o', 'fields' => ['srednica_zew' => $d, 'grubosc_sciany' => $t, 'dlugosc' => $l]],
			'tuleja' => ['name' => 'Tuleja', 'image' => 'tuleja', 'fields' => ['srednica_zew' => $d, 'srednica_wew' => 'Średnica wew.', 'dlugosc' => $l]],
			'prety_szesciokatne' => ['name' => 'Pręty sześciokątne', 'image' => 'szesciokat', 'fields' => ['wysokosc' => $h, 'dlugosc' => $l]],
			'kwadrat' => ['name' => 'Kwadrat', 'image' => 'kwadrat', 'fields' => ['szerokosc' => $w, 'dlugosc' => $l]],
			'blacha_plaskownik' => ['name' => 'Blacha / Płaskownik', 'image' => 'plaski', 'fields' => ['grubosc' => 'Grubość', 'szerokosc' => $w, 'dlugosc' => $l]],
			'profil_zamkniety' => ['name' => 'Profil zamknięty', 'image' => 'kwadrat-rura', 'fields' => ['wysokosc' => $h, 'szerokosc' => $w, 'grubosc_sciany' => $t, 'dlugosc' => $l]],
			'katownik' => ['name' => 'Kątownik', 'image' => 'l', 'fields' => ['wysokosc' => $h, 'szerokosc' => $w, 'grubosc_sciany' => $t, 'dlugosc' => $l]],
			'ceownik' => ['name' => 'Ceownik', 'image' => 'u', 'fields' => ['wysokosc' => $h, 'szerokosc' => $w, 'grubosc_sciany' => $t, 'dlugosc' => $l]],
			'teownik' => ['name' => 'Teownik', 'image' => 't', 'fields' => ['wysokosc' => $h, 'szerokosc' => $w, 'grubosc_sciany' => $t, 'dlugosc' => $l]],
			'dwuteownik' => ['name' => 'Dwuteownik', 'image' => '2t', 'fields' => ['wysokosc' => $h, 'szerokosc' => $w, 'grubosc_sciany' => $t, 'dlugosc' => $l]],
		];
	}

	public function fields()
	{
		$calculator = new FieldsBuilder('calculator');

		$calculator
			->setLocation('block', '==', 'acf/calculator') // ważne!
			/*--- TAB #1 ---*/
			->addTab('Treści', ['placement' => 'top'])
			->addGroup('g_calculator', ['label' => ''])
			->addText('header', ['label' => 'Nagłówek'])
			->addTextarea('text', [
				'label' => 'Opis',
				'rows' => 4,
				'new_lines' => 'br',
			])
			->endGroup()

			/*--- TAB #2 ---*/
			->addTab('Metale', ['placement' => 'top'])
			->addRepeater('r_metals', [
				'label' => 'Metale i gęstości',
				'instructions' => 'Gęstość w kg/dm³ (np. 7,85). Gdy lista jest pusta, kalkulator używa domyślnej listy 14 metali.',
				'layout' => 'table',
				'button_label' => 'Dodaj metal',
			])
			->addText('name', ['label' => 'Metal'])
			->addText('density', ['label' => 'Gęstość [kg/dm³]'])
			->endRepeater()

			/*--- USTAWIENIA BLOKU ---*/
			->addTab('Ustawienia bloku', ['placement' => 'top'])
			->addText('section_id', [
				'label' => 'ID',
			])
			->addText('section_class', [
				'label' => 'Dodatkowe klasy CSS',
			])
			->addTrueFalse('nomt', [
				'label' => 'Usunięcie marginesu górnego',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addSelect('background', [
				'label' => 'Kolor tła',
				'choices' => SectionBackgrounds::choices(),
				'default_value' => 'none',
				'ui' => 0,
				'allow_null' => 0,
			]);

		return $calculator;
	}

	/**
	 * Metale z repeatera (albo domyślne), z gęstością jako liczbą i etykietą „Nazwa 7,85 kg/dm³”.
	 */
	protected function metals(): array
	{
		$rows = get_field('r_metals');
		$rows = is_array($rows) && !empty($rows) ? $rows : self::DEFAULT_METALS;
		$out = [];

		foreach ($rows as $row) {
			$name = trim((string) ($row['name'] ?? ''));
			$density = (float) str_replace(',', '.', (string) ($row['density'] ?? ''));

			if ($name === '' || $density <= 0) {
				continue;
			}

			$out[] = [
				'name' => $name,
				'density' => $density,
				'label' => sprintf('%s %s kg/dm³', $name, str_replace('.', ',', (string) $density)),
			];
		}

		return $out;
	}

	public function with(): array
	{
		$shapes = $this->shapes();
		$images = get_template_directory_uri() . '/resources/images/calculator';

		foreach ($shapes as $key => $shape) {
			$shapes[$key]['icon'] = "{$images}/icons/{$shape['image']}.png";
			$shapes[$key]['shape'] = "{$images}/shapes/{$shape['image']}.png";
		}

		$fields = [
			'g_calculator' => get_field('g_calculator'),
			'shapes' => $shapes,
			'metals' => $this->metals(),

			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),

			'nomt' => (bool) get_field('nomt'),

			'background' => get_field('background') ?: 'none',
		];

		$fields['sectionClass'] = SectionClasses::fromMap($fields, [
			'nomt' => '!mt-0',
		]);

		return $fields;
	}
}

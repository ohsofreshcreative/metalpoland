<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;
use App\Support\SectionBackgrounds;
use App\Support\SectionClasses;

class Table extends Block
{
	public $name = 'Tabela specyfikacji';
	public $description = 'table - tabela specyfikacji';
	public $slug = 'table';
	public $category = 'formatting';
	public $icon = 'ellipsis';
	public $keywords = ['table', 'tabela'];
	public $mode = 'edit';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
	];

	public function fields()
	{
		$table = new FieldsBuilder('table');

		$table
			->setLocation('block', '==', 'acf/table') // ważne!
			/*--- TAB #1 ---*/
			->addTab('Treści', ['placement' => 'top'])
			->addGroup('g_table', ['label' => ''])
			->addText('header', ['label' => 'Nagłówek'])
			->addTextarea('text', [
				'label' => 'Opis',
				'rows' => 4,
				'new_lines' => 'br',
			])
			->endGroup()
			->addSelect('layout', [
				'label' => 'Układ tabeli',
				'choices' => [
					'grades' => 'Gatunki (PN / PN-EN / DIN)',
					'drawn' => 'Stan utwardzenia – wyroby ciągnione',
					'rolled' => 'Stan utwardzenia – wyroby walcowane',
					'custom' => 'Tabela własna (dowolne kolumny)',
				],
				'default_value' => 'grades',
				'ui' => 0,
				'allow_null' => 0,
			])
			->addText('standard', [
				'label' => 'Nagłówek kolumny normy',
				'instructions' => 'np. PN-EN 12164',
				'default_value' => 'PN-EN',
			])
			->conditional('layout', '!=', 'grades')
			->and('layout', '!=', 'custom')

			/*--- TAB #2 ---*/
			->addTab('Tabela specyfikacji', ['placement' => 'top'])
			->addRepeater('r_table', [
				'label' => 'Tabela specyfikacji',
				'layout' => 'table', // 'row', 'block', albo 'table'
				'min' => 1,
				'button_label' => 'Dodaj wiersz'
			])
			->addText('pn', [
				'label' => 'PN',
			])
			->addText('symbol', [
				'label' => 'Symbol',
			])
			->addText('number', [
				'label' => 'Numer',
			])
			->addText('symbol2', [
				'label' => 'Symbol',
			])
			->addText('number2', [
				'label' => 'Numer',
			])

			->endRepeater()

			->addRepeater('r_table_drawn', [
				'label' => 'Wyroby ciągnione',
				'instructions' => 'Kolejne wiersze z tym samym PN i normą zostaną scalone. Gdy „powyżej” i „do” są puste, wartość „od” zajmie całą grupę (np. „wszystkie wymiary / all sizes”).',
				'layout' => 'table',
				'button_label' => 'Dodaj wiersz'
			])
			->addText('pn', ['label' => 'PN'])
			->addText('standard', ['label' => 'PN-EN'])
			->addText('temper', ['label' => 'Stan'])
			->addText('d_from', ['label' => 'Średnica od'])
			->addText('d_over', ['label' => 'Średnica powyżej'])
			->addText('d_to', ['label' => 'Średnica do'])
			->addText('w_from', ['label' => 'Klucz od'])
			->addText('w_over', ['label' => 'Klucz powyżej'])
			->addText('w_to', ['label' => 'Klucz do'])
			->endRepeater()

			->addRepeater('r_table_rolled', [
				'label' => 'Wyroby walcowane',
				'instructions' => 'Kolejne wiersze z tym samym PN i normą zostaną scalone.',
				'layout' => 'table',
				'button_label' => 'Dodaj wiersz'
			])
			->addText('pn', ['label' => 'PN'])
			->addText('standard', ['label' => 'PN-EN'])
			->addText('temper', ['label' => 'Stan'])
			->addText('thickness', ['label' => 'Grubość nominalna [mm]'])
			->addText('grain', ['label' => 'Wielkość ziarna [mm]'])
			->endRepeater()

			->addTextarea('custom_head', [
				'label' => 'Nagłówek tabeli',
				'instructions' => 'Każda linia = jeden wiersz nagłówka. Komórki oddzielaj znakiem | (albo wklej z Excela – tabulatory). Scalanie: {c3} = komórka na 3 kolumny, {r2} = na 2 wiersze, np. „{r2}Stop | {c5}Analiza”.',
				'rows' => 4,
				'new_lines' => '',
			])
			->conditional('layout', '==', 'custom')
			->addTextarea('custom_body', [
				'label' => 'Wiersze tabeli',
				'instructions' => 'Każda linia = jeden wiersz. Te same zasady co w nagłówku. Komórki zajęte przez {r…} z wiersza wyżej pomijasz.',
				'rows' => 14,
				'new_lines' => '',
			])
			->conditional('layout', '==', 'custom')
			->addTextarea('custom_note', [
				'label' => 'Przypis pod tabelą',
				'rows' => 2,
				'new_lines' => 'br',
			])
			->conditional('layout', '==', 'custom')
			->addTrueFalse('custom_center', [
				'label' => 'Wyśrodkuj krótkie wartości (np. +, –, liczby)',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->conditional('layout', '==', 'custom')

			/*--- USTAWIENIA BLOKU ---*/

			->addTab('Ustawienia bloku', ['placement' => 'top'])
			->addText('section_id', [
				'label' => 'ID',
			])
			->addText('section_class', [
				'label' => 'Dodatkowe klasy CSS',
			])
			->addTrueFalse('flip', [
				'label' => 'Odwrotna kolejność',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('wide', [
				'label' => 'Szeroka kolumna',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('nomt', [
				'label' => 'Usunięcie marginesu górnego',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('gap', [
				'label' => 'Większy odstęp',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addSelect('background', [
				'label' => 'Kolor tła',
				'choices' => SectionBackgrounds::choices(),
				'default_value' => 'none',
				'ui' => 0, // Ulepszony interfejs
				'allow_null' => 0,
			]);

		$table->getField('r_table')->conditional('layout', '==', 'grades');
		$table->getField('r_table_drawn')->conditional('layout', '==', 'drawn');
		$table->getField('r_table_rolled')->conditional('layout', '==', 'rolled');

		return $table;
	}

	/**
	 * Grupuje kolejne wiersze o tym samym PN + normie (rowspan) i ustala pasy tła per grupa.
	 */
	protected function groupRows($rows): array
	{
		$rows = is_array($rows) ? array_values($rows) : [];
		$out = [];
		$group = -1;
		$start = 0;
		$prevKey = null;

		foreach ($rows as $row) {
			$key = trim((string) ($row['pn'] ?? '')) . '|' . trim((string) ($row['standard'] ?? ''));

			if ($key !== $prevKey) {
				$group++;
				$start = count($out);
				$row['rowspan'] = 1;
			} else {
				$out[$start]['rowspan']++;
				$row['rowspan'] = 0;
			}

			$row['stripe'] = $group % 2 === 0;
			$out[] = $row;
			$prevKey = $key;
		}

		return $out;
	}

	/**
	 * Parsuje tabelę własną: linie = wiersze, komórki rozdzielone | lub tabulatorem, {cN}/{rN} = colspan/rowspan.
	 * Dla wierszy treści ustala pasy tła per grupa (grupa = rowspan pierwszej kolumny).
	 */
	protected function parseCustom($text, bool $center = false): array
	{
		$rows = [];
		$cover = 0;
		$group = -1;

		foreach (preg_split('/\r\n|\r|\n/', (string) $text) as $line) {
			if (trim($line) === '') {
				continue;
			}

			$cells = [];
			foreach (str_contains($line, "\t") ? explode("\t", $line) : explode('|', $line) as $i => $raw) {
				$colspan = $rowspan = 1;
				$value = preg_replace_callback('/\{([cr])(\d+)\}/i', function ($m) use (&$colspan, &$rowspan) {
					strtolower($m[1]) === 'c' ? $colspan = max(1, (int) $m[2]) : $rowspan = max(1, (int) $m[2]);
					return '';
				}, $raw);
				$value = trim($value);

				$cells[] = [
					'text' => $value,
					'colspan' => $colspan,
					'rowspan' => $rowspan,
					'center' => $colspan > 1 || ($center && $i > 0 && $value !== '' && mb_strlen($value) <= 12 && ! preg_match('/[a-ząćęłńóśźż]{4,}/iu', $value)),
				];
			}

			// Wiersz-sekcja: jedna komórka na całą szerokość (np. „{c6}BRĄZ CYNOWY”).
			$section = count($cells) === 1 && $cells[0]['colspan'] > 1;
			$span = max(array_map(fn ($c) => $c['rowspan'], $cells)) - 1;

			if ($section) {
				$group = -1;
				$cover = 0;
			} elseif ($cover > 0) {
				$cover = max($cover - 1, $span);
			} else {
				$group++;
				$cover = $span;
			}

			$rows[] = ['cells' => $cells, 'stripe' => ! $section && $group % 2 === 1, 'section' => $section];
		}

		return $rows;
	}

	public function with(): array
	{
		$fields = [
			'g_table' => get_field('g_table'),
			'r_table' => get_field('r_table') ?: [],
			'layout' => get_field('layout') ?: 'grades',
			'standard' => get_field('standard') ?: 'PN-EN',
			'r_table_drawn' => $this->groupRows(get_field('r_table_drawn')),
			'r_table_rolled' => $this->groupRows(get_field('r_table_rolled')),
			'custom_head' => $this->parseCustom(get_field('custom_head')),
			'custom_body' => $this->parseCustom(get_field('custom_body'), (bool) get_field('custom_center')),
			'custom_note' => get_field('custom_note'),

			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),

			'flip' => (bool) get_field('flip'),
			'wide' => (bool) get_field('wide'),
			'nomt' => (bool) get_field('nomt'),
			'gap' => (bool) get_field('gap'),

			'background' => get_field('background') ?: 'none',
		];

		$fields['sectionClass'] = SectionClasses::fromMap($fields, [
			'flip' => 'order-flip',
			'wide' => 'wide',
			'nomt' => '!mt-0',
			'gap' => 'wider-gap',
		]);

		return $fields;
	}
}

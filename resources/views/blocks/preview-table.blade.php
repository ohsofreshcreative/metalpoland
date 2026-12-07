<!--- table preview --->

@php
$preview_layout = $layout ?? 'grades';
$preview_layouts = [
	'grades' => 'Gatunki (PN / PN-EN / DIN)',
	'drawn' => 'Stan utwardzenia – wyroby ciągnione',
	'rolled' => 'Stan utwardzenia – wyroby walcowane',
	'custom' => 'Tabela własna (dowolne kolumny)',
];
$preview_join = fn (array $values) => implode(' · ', array_filter(array_map(fn ($v) => trim((string) $v), $values), 'strlen'));
$preview_rows = [];

if ($preview_layout === 'custom') {
	foreach ((array) ($custom_body ?? []) as $preview_row) {
		$preview_cells = array_column((array) ($preview_row['cells'] ?? []), 'text');
		$preview_rows[] = [
			'title' => (string) array_shift($preview_cells),
			'text' => $preview_join($preview_cells),
		];
	}
} else {
	$preview_source = match ($preview_layout) {
		'drawn' => $r_table_drawn ?? [],
		'rolled' => $r_table_rolled ?? [],
		default => $r_table ?? [],
	};
	$preview_keys = match ($preview_layout) {
		'drawn' => ['standard', 'temper', 'd_from', 'd_over', 'd_to', 'w_from', 'w_over', 'w_to'],
		'rolled' => ['standard', 'temper', 'thickness', 'grain'],
		default => ['symbol', 'number', 'symbol2', 'number2'],
	};
	foreach ((array) $preview_source as $preview_row) {
		if (!is_array($preview_row)) {
			continue;
		}
		$preview_rows[] = [
			'title' => (string) ($preview_row['pn'] ?? ''),
			'text' => $preview_join(array_map(fn ($key) => $preview_row[$key] ?? '', $preview_keys)),
		];
	}
}
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Tabela specyfikacji</div>
			<span class="acf-preview__slug">acf/table</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $preview_layouts[$preview_layout] ?? null,
			'header' => $g_table['header'] ?? null,
			'text' => $g_table['text'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $preview_rows,
			'previewLabel' => 'Wiersze tabeli',
		])
	</div>
</div>

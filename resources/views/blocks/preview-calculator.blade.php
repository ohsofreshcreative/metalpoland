<!--- calculator preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Kalkulator wag</div>
			<span class="acf-preview__slug">acf/calculator</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => count($shapes ?? []) . ' kształtów',
			'header' => $g_calculator['header'] ?? null,
			'text' => $g_calculator['text'] ?? null,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => array_map(fn ($m) => ['title' => $m['name'], 'text' => str_replace('.', ',', (string) $m['density']) . ' kg/dm³'], $metals ?? []),
			'previewLabel' => 'Metale',
			'previewLimit' => 20,
		])
	</div>
</div>

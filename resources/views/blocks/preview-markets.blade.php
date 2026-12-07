<!--- markets preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Tekst, zdjęcie i kafelki</div>
			<span class="acf-preview__slug">acf/markets</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_markets['header'] ?? null,
			'html' => $g_markets['text'] ?? null,
			'image' => $g_markets['image'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_markets ?? [],
			'previewLabel' => 'Kafelki',
			'previewTextKey' => 'desc',
		])
	</div>
</div>

<!--- carousel preview --->

@php
$carouselItems = [];
foreach ((array) ($materials ?? []) as $material) {
	$materialId = is_object($material) ? ($material->ID ?? null) : (is_numeric($material) ? (int) $material : null);
	if (!$materialId) {
		continue;
	}
	$carouselItems[] = [
		'title' => get_the_title($materialId),
		'text' => get_the_excerpt($materialId),
		'image' => ['ID' => get_post_thumbnail_id($materialId)],
	];
}
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Materiały - Slider</div>
			<span class="acf-preview__slug">acf/carousel</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_carousel['title'] ?? null,
			'text' => $g_carousel['text'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $carouselItems,
			'previewLabel' => 'Materiały',
		])
	</div>
</div>

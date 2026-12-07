<!--- materials preview --->

@php
$preview_materials = [];
foreach ((array) ($materials ?? []) as $material) {
	if (!$material instanceof \WP_Post) {
		continue;
	}
	$thumbnail_id = ($show_image ?? true) ? get_post_thumbnail_id($material->ID) : 0;
	$preview_materials[] = [
		'title' => get_the_title($material->ID),
		'text' => ($show_excerpt ?? false) ? get_the_excerpt($material->ID) : null,
		'image' => $thumbnail_id ? ['ID' => $thumbnail_id] : null,
	];
}
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Materiały</div>
			<span class="acf-preview__slug">acf/materials</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $materials_settings['title'] ?? null,
			'lines' => [$materials_settings['text'] ?? null],
			'buttons' => [$materials_settings['button'] ?? null],
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $preview_materials,
			'previewLabel' => 'Materiały',
		])
	</div>
</div>

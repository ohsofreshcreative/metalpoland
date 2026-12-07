<!--- services preview --->

@php
$preview_links = [];
foreach ((array) ($g_services['links'] ?? []) as $preview_link) {
	if (!is_array($preview_link)) {
		continue;
	}
	$preview_page = $preview_link['page'] ?? null;
	$preview_page_id = is_object($preview_page) ? ($preview_page->ID ?? null) : $preview_page;
	$preview_links[] = [
		'title' => filled($preview_link['label'] ?? null) ? $preview_link['label'] : ($preview_page_id ? get_the_title($preview_page_id) : null),
	];
}
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Nagłówek, tło i linki</div>
			<span class="acf-preview__slug">acf/services</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_services['title'] ?? null,
			'html' => $g_services['text'] ?? null,
			'image' => $g_services['image'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $preview_links,
			'previewLabel' => 'Linki',
		])
	</div>
</div>

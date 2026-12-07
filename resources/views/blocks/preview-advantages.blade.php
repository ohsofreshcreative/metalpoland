<!--- advantages preview --->

@php
$advantagesItems = array_map(fn ($row) => [
	'title' => $row['card_title'] ?? null,
	'text' => $row['card_text'] ?? null,
	'image' => $row['card_image'] ?? null,
], array_filter((array) ($r_advantages ?? []), 'is_array'));
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Treść, zdjęcie i kafelki (advantages)</div>
			<span class="acf-preview__slug">acf/advantages</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_advantages['title'] ?? null,
			'html' => $g_advantages['txt'] ?? null,
			'image' => $g_advantages['image'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $advantagesItems,
			'previewLabel' => 'Kafelki',
		])
	</div>
</div>

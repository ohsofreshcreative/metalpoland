<!--- contact preview --->

@php
$contactForm = (filled($g_contact_2['title'] ?? null) || filled($g_contact_2['shortcode'] ?? null))
	? [['title' => $g_contact_2['title'] ?? null, 'text' => $g_contact_2['shortcode'] ?? null]]
	: [];
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Kontakt</div>
			<span class="acf-preview__slug">acf/contact</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_contact_1['header'] ?? null,
			'subheader' => $g_contact_1['text'] ?? null,
			'lines' => [$g_contact_1['address'] ?? null, $g_contact_1['phone'] ?? null, $g_contact_1['mail'] ?? null],
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $contactForm,
			'previewLabel' => 'Formularz',
		])
	</div>
</div>

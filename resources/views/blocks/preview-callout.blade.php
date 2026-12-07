<!--- callout preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Treść CTA (Callout)</div>
			<span class="acf-preview__slug">acf/callout</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $callout['header'] ?? null,
			'html' => $callout['txt'] ?? null,
			'buttons' => [$callout['button'] ?? null],
			'image' => $callout['image'] ?? null,
			'flip' => $flip ?? false,
		]])
	</div>
</div>

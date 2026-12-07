<!--- highlight preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Nagłówek i tło</div>
			<span class="acf-preview__slug">acf/highlight</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_highlight['title'] ?? null,
			'image' => $g_highlight['image'] ?? null,
			'flip' => $flip ?? false,
		]])
	</div>
</div>

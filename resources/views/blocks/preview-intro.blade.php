<!--- intro preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Treść</div>
			<span class="acf-preview__slug">acf/intro</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_intro['title'] ?? null,
			'html' => $g_intro['text'] ?? null,
			'image' => $g_intro['image'] ?? null,
			'flip' => $flip ?? false,
		]])
	</div>
</div>

<!--- info preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Logo oraz dane firmy</div>
			<span class="acf-preview__slug">acf/info</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_info['header'] ?? null,
			'lines' => [$g_info['text_address'] ?? null, $g_info['text_info'] ?? null],
			'html' => $g_info['text'] ?? null,
			'image' => $g_info['logo'] ?? null,
			'flip' => $flip ?? false,
		]])
	</div>
</div>

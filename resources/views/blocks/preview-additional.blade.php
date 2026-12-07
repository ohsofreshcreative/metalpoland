<!--- additional preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Usługi dodatkowe</div>
			<span class="acf-preview__slug">acf/additional</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_additional['header'] ?? null,
			'html' => $g_additional['text'] ?? null,
			'buttons' => [$g_additional['button1'] ?? null, $g_additional['button2'] ?? null],
			'image' => $g_additional['image'] ?? null,
			'flip' => $flip ?? false,
		]])
	</div>
</div>

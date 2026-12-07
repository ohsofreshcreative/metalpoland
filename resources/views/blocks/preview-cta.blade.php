<!--- cta preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Wezwanie do działania</div>
			<span class="acf-preview__slug">acf/cta</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $cta['header'] ?? null,
			'html' => $cta['txt'] ?? null,
			'buttons' => [$cta['button'] ?? null],
			'image' => $cta['image'] ?? null,
			'flip' => $flip ?? false,
		]])
	</div>
</div>

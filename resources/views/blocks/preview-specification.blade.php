<!--- specification preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Tabela specyfikacji</div>
			<span class="acf-preview__slug">acf/specification</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_specification['header'] ?? null,
			'text' => $g_specification['text'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_specification ?? [],
			'previewLabel' => 'Specyfikacja',
		])
	</div>
</div>

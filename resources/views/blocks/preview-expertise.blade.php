<!--- expertise preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Ekspertyza</div>
			<span class="acf-preview__slug">acf/expertise</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-items', [
			'previewItems' => $r_expertise ?? [],
			'previewLabel' => 'Sekcje',
		])
	</div>
</div>

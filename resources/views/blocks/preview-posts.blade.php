<!--- posts preview --->

@php
$preview_posts = [];
foreach ((array) ($posts ?? []) as $preview_post) {
	if (!$preview_post instanceof \WP_Post) {
		continue;
	}
	$preview_posts[] = [
		'title' => get_the_title($preview_post),
		'excerpt' => !empty($show_excerpt) ? get_the_excerpt($preview_post) : null,
		'image_url' => ($show_image ?? true) ? (get_the_post_thumbnail_url($preview_post, 'thumbnail') ?: null) : null,
	];
}
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Baza wiedzy - Ostatnie wpisy</div>
			<span class="acf-preview__slug">acf/posts</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $posts_settings['title'] ?? null,
			'text' => $posts_settings['text'] ?? null,
			'buttons' => [$posts_settings['button'] ?? null],
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $preview_posts,
			'previewLabel' => 'Wpisy',
		])
	</div>
</div>

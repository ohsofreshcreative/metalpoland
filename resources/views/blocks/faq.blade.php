@if ($block->preview)
    @include('blocks.preview-faq')
@else
<!--- faq --->
@php($faqId = 'faq-' . uniqid())

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-faq relative -spt -spb' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	<div class="__wrapper c-main">

		@if (!empty($g_faq['header']) || !empty($g_faq['text']) || !empty($g_faq['button']))
		<div class="__head flex flex-col items-start lg:flex-row lg:justify-between lg:items-end gap-6 lg:gap-16 mb-10">
			@if (!empty($g_faq['header']))
			<h2 data-gsap-element="header" class="text-h3 custom_header">{{ $g_faq['header'] }}</h2>
			@endif
			@if (!empty($g_faq['text']) || !empty($g_faq['button']))
			<div class="flex flex-col items-start gap-6 lg:max-w-xl">
				@if (!empty($g_faq['text']))
				<div data-gsap-element="text">{!! $g_faq['text'] !!}</div>
				@endif
				@if (!empty($g_faq['button']))
				<x-button :href="$g_faq['button']['url']" variant="primary" data-gsap-element="btn">
					{{ $g_faq['button']['title'] }}
				</x-button>
				@endif
			</div>
			@endif
		</div>
		@endif

		<div @class(['grid grid-cols-1 gap-10', 'lg:grid-cols-[minmax(0,1fr)_minmax(0,2fr)]' => !empty($g_faq['image'])])>
			@if (!empty($g_faq['image']))
			<div data-gsap-element="img" class="__img">
				<img class="w-full h-full object-cover" src="{{ $g_faq['image']['url'] }}" alt="{{ $g_faq['image']['alt'] ?? '' }}">
			</div>
			@endif

			<div data-gsap-element="tabs" class="tabs-wrapper border-t border-secondary-100">
				@foreach ((array) $r_faq as $item)
				<div class="tabs border-b border-secondary-100">
					<input class="tab-check" type="checkbox" id="{{ $faqId }}-{{ $loop->index }}">
					<label class="tabs-label flex items-center justify-between gap-6" for="{{ $faqId }}-{{ $loop->index }}">
						<span class="__question text-base md:text-lg text-black">{{ $item['title'] }}</span>
						<x-icon.arrow-up class="__arrow w-3 h-4 shrink-0 text-brand" />
					</label>
					<div class="tabs-content">
						{!! $item['txt'] !!}
					</div>
				</div>
				@endforeach
			</div>
		</div>

	</div>

</section>
@endif

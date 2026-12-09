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
				<img class="w-full h-full object-cover rounded-[4px]" src="{{ $g_faq['image']['url'] }}" alt="{{ $g_faq['image']['alt'] ?? '' }}">
			</div>
			@endif

			<div data-gsap-element="tabs" class="tabs-wrapper flex flex-col gap-4">
				@foreach ((array) $r_faq as $item)
				<div class="tabs bg-white rounded-[4px] border border-secondary-100 shadow-sm">
					<input class="tab-check" type="checkbox" id="{{ $faqId }}-{{ $loop->index }}">
					<label class="tabs-label flex items-center justify-between gap-6" for="{{ $faqId }}-{{ $loop->index }}">
						<span class="flex items-center gap-4 md:gap-6">
							<span class="__num font-bold text-brand shrink-0">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
							<span class="__question font-semibold text-base md:text-lg text-black">{{ $item['title'] }}</span>
						</span>
						<span class="__icon flex items-center justify-center w-10 h-10 shrink-0 rounded-[4px] bg-primary text-white transition-colors">
							<x-icon.arrow-up class="__arrow w-3 h-4" />
						</span>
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

@if ($block->preview)
    @include('blocks.preview-calculator')
@else
<!--- calculator --->
<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-calculator relative -spt -spb' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>
	<div class="__wrapper c-main">
		@if(!empty($g_calculator['header']) || !empty($g_calculator['text']))
		<div class="flex flex-col items-start lg:flex-row lg:justify-between lg:items-end gap-6 lg:gap-16 mb-10">
			@if(!empty($g_calculator['header']))
			<h2 data-gsap-element="header" class="text-h3 custom_header">
				{{ $g_calculator['header'] }}
			</h2>
			@endif
			@if(!empty($g_calculator['text']))
			<div data-gsap-element="text" class="lg:max-w-xl">
				{!! $g_calculator['text'] !!}
			</div>
			@endif
		</div>
		@endif

		@php($firstShape = array_key_first($shapes))
		@php($calcId = 'calc-' . uniqid())
		<div data-gsap-element="box" class="js-calculator bg-white shadow-sm" data-shapes='@json($shapes)'>

			{{-- 01: kształt --}}
			<div class="__panel bg-white border-b border-secondary-100 p-6 md:p-10">
				<div class="__step"><span class="__step-num">01</span>Wybierz kształt</div>
				<div class="grid grid-cols-4 sm:grid-cols-6 lg:grid-cols-11 gap-2 md:gap-3" role="radiogroup" aria-label="Kształt wyrobu">
					@foreach ($shapes as $key => $shape)
					<button type="button"
						role="radio"
						aria-checked="{{ $key === $firstShape ? 'true' : 'false' }}"
						data-shape="{{ $key }}"
						title="{{ $shape['name'] }}"
						@class(['__shape flex items-center justify-center aspect-square p-2 bg-bg rounded-[4px] cursor-pointer', 'is-active' => $key === $firstShape])>
						<img src="{{ $shape['icon'] }}" alt="{{ $shape['name'] }}" width="100" height="100" class="w-full h-auto" loading="lazy">
					</button>
					@endforeach
				</div>
			</div>

			<div class="grid grid-cols-1 lg:grid-cols-2">

				{{-- rysunek --}}
				<div class="__visual relative bg-bg flex flex-col p-6 md:p-10">
					<img class="absolute top-0 right-0 w-10 md:w-14 pointer-events-none" src="/wp-content/uploads/2026/06/blue-corner-t.svg" alt="">
					<div class="__title js-calculator-title text-h4 text-black">{{ $shapes[$firstShape]['name'] }}</div>
					<div class="flex flex-1 items-center justify-center py-6">
						<img class="js-calculator-image w-full max-w-[380px] h-auto" src="{{ $shapes[$firstShape]['shape'] }}" alt="{{ $shapes[$firstShape]['name'] }}" width="500" height="500">
					</div>
				</div>

				{{-- formularz --}}
				<div class="__form flex flex-col gap-8 p-6 md:p-10">
					<div>
						<label class="__step" for="{{ $calcId }}-metal"><span class="__step-num">02</span>Wybierz metal</label>
						<select id="{{ $calcId }}-metal" class="js-calculator-metal">
							@foreach ($metals as $metal)
							<option value="{{ $metal['density'] }}">{{ $metal['label'] }}</option>
							@endforeach
						</select>
					</div>

					<div>
						<div class="__step"><span class="__step-num">03</span>Podaj wymiary</div>
						<div class="js-calculator-fields grid grid-cols-1 sm:grid-cols-2 gap-4">
							@foreach ($shapes[$firstShape]['fields'] as $fieldKey => $fieldLabel)
							<label class="__field block">
								<span class="__label">{{ $fieldLabel }}</span>
								<span class="relative block">
									<input type="text" inputmode="decimal" autocomplete="off" placeholder="0" data-field="{{ $fieldKey }}">
									<span class="__unit">mm</span>
								</span>
							</label>
							@endforeach
						</div>
						<template class="js-calculator-field-tpl">
							<label class="__field block">
								<span class="__label"></span>
								<span class="relative block">
									<input type="text" inputmode="decimal" autocomplete="off" placeholder="0" data-field="">
									<span class="__unit">mm</span>
								</span>
							</label>
						</template>
					</div>

					<div>
						<div class="__step"><span class="__step-num">04</span>Cena <span class="__step-hint">(opcjonalnie)</span></div>
						<label class="__field block">
							<span class="__label">Cena za kg</span>
							<span class="relative block">
								<input type="text" inputmode="decimal" autocomplete="off" placeholder="0" class="js-calculator-price">
								<span class="__unit">zł/kg</span>
							</span>
						</label>
					</div>

					{{-- wynik --}}
					<div class="__result relative overflow-hidden bg-darken grid grid-cols-1 sm:grid-cols-2 gap-6 p-6 md:p-8" aria-live="polite">
						<div class="absolute -bottom-40 -left-20 w-[360px] h-[360px] rounded-full bg-brand opacity-40 blur-[110px] pointer-events-none"></div>
						<div class="relative z-10">
							<div class="__result-label">Waga</div>
							<div class="__result-value"><output class="js-calculator-weight">–</output> <span class="__result-unit">kg</span></div>
						</div>
						<div class="relative z-10 sm:border-l sm:border-white/20 sm:pl-6">
							<div class="__result-label">Wartość</div>
							<div class="__result-value"><output class="js-calculator-total">–</output> <span class="__result-unit">zł</span></div>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
</section>
@endif

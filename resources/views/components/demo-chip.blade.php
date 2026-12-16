@props(['label' => 'Representative image'])
{{-- Marks temporary stock photography so visitors are not led to think it shows the clinic, doctor, patients or products. Parent must be positioned. --}}
<span {{ $attributes->merge(['class' => 'pointer-events-none absolute right-3 bottom-3 z-10 rounded-full bg-ink/45 px-2.5 py-1 max-w-[calc(100%-1.5rem)] text-center text-base leading-tight font-medium wrap-anywhere text-white backdrop-blur-sm']) }}>{{ $label }}</span>

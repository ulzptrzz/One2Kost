@props([
    'status',
])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-[#5C402C] bg-[#F3ECE0] px-3.5 py-2.5 rounded-xl border border-[#E2D6C3]']) }}>
        {{ $status }}
    </div>
@endif

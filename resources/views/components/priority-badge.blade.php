@props(['priority'])

@php
$colors = [
    'low' => 'bg-gray-100 text-gray-700',
    'medium' => 'bg-blue-100 text-blue-700',
    'high' => 'bg-orange-100 text-orange-700',
    'urgent' => 'bg-red-100 text-red-700',
];

$colorClass = $colors[$priority->value] ?? 'bg-gray-100 text-gray-700';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium $colorClass"]) }}>
    {{ $priority->label() }}
</span>
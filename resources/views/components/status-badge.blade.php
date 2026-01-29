@props(['status'])

@php
$colors = [
    'open' => 'bg-blue-100 text-blue-800',
    'assigned' => 'bg-yellow-100 text-yellow-800',
    'in_progress' => 'bg-orange-100 text-orange-800',
    'solved' => 'bg-green-100 text-green-800',
    'closed' => 'bg-gray-100 text-gray-800',
    'reopened' => 'bg-red-100 text-red-800',
];

$colorClass = $colors[$status->value] ?? 'bg-gray-100 text-gray-800';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium $colorClass"]) }}>
    {{ $status->label() }}
</span>
{{-- resources/views/components/stat-card.blade.php --}}
@props(['label', 'value', 'icon' => '📊', 'color' => 'blue', 'href' => null])

@php
$colors = [
    'blue'   => 'bg-blue-50 border-blue-100 text-blue-700',
    'indigo' => 'bg-indigo-50 border-indigo-100 text-indigo-700',
    'green'  => 'bg-green-50 border-green-100 text-green-700',
    'amber'  => 'bg-amber-50 border-amber-100 text-amber-700',
    'red'    => 'bg-red-50 border-red-100 text-red-700',
];
$cls = $colors[$color] ?? $colors['blue'];
@endphp

<a href="{{ $href ?? '#' }}"
   class="block bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition group">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500">{{ $label }}</p>
            <p class="text-3xl font-bold text-gray-800 mt-1 group-hover:text-blue-600 transition">
                {{ number_format($value) }}
            </p>
        </div>
        <div class="w-12 h-12 {{ $cls }} rounded-xl flex items-center justify-center text-2xl border">
            {{ $icon }}
        </div>
    </div>
</a>

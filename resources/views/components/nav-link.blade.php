{{-- resources/views/components/nav-link.blade.php --}}
@props(['active' => false])

<a {{ $attributes }}
   class="{{ $active
       ? 'flex items-center gap-2 px-3 py-2 rounded-lg bg-blue-700 text-white font-medium text-sm'
       : 'flex items-center gap-2 px-3 py-2 rounded-lg text-blue-200 hover:bg-blue-800 hover:text-white transition text-sm'
   }}">
    {{ $slot }}
</a>

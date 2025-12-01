@props(['active' => false])

@php
$classes = $active
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#1C4E80] text-start text-base font-medium text-[#1C4E80] bg-[#F3EDE2] focus:outline-none focus:text-[#1C4E80] focus:bg-[#E6D8C3] transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-[#1C4E80] hover:bg-[#F3EDE2] focus:outline-none focus:text-[#1C4E80] focus:bg-[#F3EDE2] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
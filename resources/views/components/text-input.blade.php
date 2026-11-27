@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border border-gray-300 rounded-md p-2 shadow-sm focus:border-blue-500 focus:ring-blue-500']) !!}>

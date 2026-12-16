@props(['name'])
@php $key = str_replace(['[', ']'], ['.', ''], $name); @endphp
@error($key)<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror

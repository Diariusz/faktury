@props([
    'size' => '7xl',
    'padded' => true,
])

@php
    $sizes = [
        'sm'=>'max-w-sm','md'=>'max-w-md','lg'=>'max-w-lg','xl'=>'max-w-xl',
        '2xl'=>'max-w-2xl','3xl'=>'max-w-3xl','4xl'=>'max-w-4xl',
        '5xl'=>'max-w-5xl','6xl'=>'max-w-6xl','7xl'=>'max-w-7xl',
    ];
    $max = $sizes[$size] ?? 'max-w-7xl';
    $pad = $padded ? 'sm:px-6 lg:px-8' : '';
@endphp

<div {{ $attributes->class("$max mx-auto $pad") }}>
    {{ $slot }}
</div>

@props(['user', 'fallbackClass' => 'bg-blue-100 text-blue-700'])

@php
    $baseUrl = config('app.url') ?? 'http://127.0.0.1:8000';
    $imageUrl = $user->avatar ? (str_starts_with($user->avatar, 'http') ? $user->avatar : asset('storage/' . $user->avatar)) : null;
@endphp

@if($imageUrl)
    <img src="{{ $imageUrl }}" alt="{{ $user->name }}" {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <div {{ $attributes->merge(['class' => 'flex items-center justify-center font-bold shrink-0 ' . $fallbackClass]) }}>
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </div>
@endif
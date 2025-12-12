@props(['highlight'=>false])

<div @class(['highlight' => $highlight, 'card'])>
    {{ $slot }}
    <a {{ $attributes }} class="btn">View details</a>
    {{-- <a href="{{ $attributes->get('href') }}" class="btn">View details</a> --}}
</div>
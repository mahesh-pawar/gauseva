@props(['href', 'active' => false])

<a href="{{ $href }}" @if ($active) style="font-weight: bold;" @endif>
    {{ $slot }}
</a>
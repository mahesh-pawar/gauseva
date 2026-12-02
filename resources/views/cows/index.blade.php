<x-layout title="Our Cows">
    <h1>Our Cows</h1>
    @forelse ( $cows as $slug => $cow)
    <p>
        {{$loop->iteration}}.
        <a href="{{ route('cows.show', $slug) }}">{{$cow['name']}}</a>
        ({{$cow['breed']}})
    </p>
    @empty
    <p>No cows yet.</p>
    @endforelse

    <p>Total: {{count($cows)}} cows.</p>
</x-layout>
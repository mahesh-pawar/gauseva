<x-layout :title="$cow['name']">
    <h1>{{ $cow['name'] }}</h1>
    <p>Breed: {{$cow['breed']}}</p>
    <p>Age: {{$cow['age']}}</p>

    @if ($cow['age'] < 4)
    <p>🐄 Young calf — needs extra care.</p>
    @elseif ($cow['age'] <= 6)
    <p>🐄 Healthy adult.</p>
    @else
    <p>🐄 Senior cow — sponsor her care.</p>
    @endif

    <p>Language: {{ $lang }}</p>

    <a href="{{ route('cows.index') }}">← All cows</a>
</x-layout>
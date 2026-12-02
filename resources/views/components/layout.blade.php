@props(['title' => 'GauSeva'])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — GauSeva</title>
</head>

<body>
    <header>
        <nav>
            <x-nav-link :href="route('home')" :active="request()->routeIs('home')">GauSeva</x-nav-link> |
            <x-nav-link :href="route('cows.index')" :active="request()->routeIs('cows.*')">Our Cows</x-nav-link> |
            <x-nav-link :href="route('about')" :active="request()->routeIs('about')">About</x-nav-link>
        </nav>
        <hr>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer>
        <hr>
        <p>&copy; {{ date('Y') }} GauSeva — Jai Gau Mata</p>
    </footer>
</body>

</html>
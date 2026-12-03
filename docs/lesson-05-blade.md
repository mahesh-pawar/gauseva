# Lesson 05 — Blade Layouts & Components

**Status:** ✅ Done (2026-12-03)

## What I built

| File | Purpose |
|---|---|
| `resources/views/components/layout.blade.php` | `<x-layout>` — head, navbar, footer, `{{ $slot }}`, `title` prop |
| `resources/views/components/nav-link.blade.php` | `<x-nav-link>` — bold when `:active` is true |
| `resources/views/about.blade.php` | Uses `<x-layout title="About">` |
| `resources/views/cows/index.blade.php` | `@forelse` list with `$loop->iteration` |
| `resources/views/cows/show.blade.php` | `:title="$cow['name']"`, age `@if/@elseif/@else`, `?lang` |
| `resources/views/layouts/admin.blade.php` + `admin/dashboard.blade.php` | Older `@extends` / `@section` / `@yield` style |
| `CowController` | No HTML left — returns `view('cows.index', …)` / `view('cows.show', …)` |

Tested 2026-12-02: correct `<title>` on every page; "Our Cows" bold on `/cows` and `/cows/gauri` (`routeIs('cows.*')`); Gauri = Healthy adult, Nandini = Young calf, Kamdhenu = Senior; `/cows/xyz` 404; `/admin/dashboard` uses the admin layout. XSS experiment reverted.

**Review notes**
- Write `{{ $x }}` with spaces inside the braces, consistently.
- Indent content inside `@forelse` / `@if` blocks like PHP code.
- Pint formats PHP only — Blade files are your responsibility.

**Goal:** stop building HTML strings in controllers. Create one shared GauSeva layout (head, navbar, footer) and real Blade views for the cow pages.
Frontend decision for the whole project: **Blade** (+ Livewire later).

## CI4 → Laravel

| What | CI4 | Laravel Blade |
|---|---|---|
| Render a view | `return view('cows/index', $data);` | `return view('cows.index', ['cows' => $cows]);` (dots, no `.blade.php`) |
| Print + escape | `<?= esc($cow['name']) ?>` | `{{ $cow['name'] }}` (escaped automatically) |
| Print raw HTML | `<?= $html ?>` | `{!! $html !!}` (⚠️ not escaped) |
| Loop | `<?php foreach ($cows as $cow): ?> … <?php endforeach ?>` | `@foreach ($cows as $cow) … @endforeach` |
| Condition | `<?php if (...): ?>` | `@if (...) … @elseif … @else … @endif` |
| Layout | `$this->extend('layouts/main')` + `$this->section('content')` | `@extends('layouts.main')` + `@section('content')` **or** a component `<x-layout>` |
| Output a section | `$this->renderSection('content')` | `@yield('content')` **or** `{{ $slot }}` |
| Partial | `$this->include('partials/nav')` | `@include('partials.nav')` |
| Reusable widget | View Cells | **Components** (`<x-nav-link>`) |
| URL | `url_to('cows.show', $slug)` | `{{ route('cows.show', $slug) }}` |

Laravel supports both layout styles. Modern Laravel (and the starter kits in Lesson 22) use **components**, so that's what we build. `@extends` is shown once at the end so you recognise it.

---

## Task 1 — Create the layout component

Create the file `resources/views/components/layout.blade.php` (create the `components` folder):

```blade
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
            <a href="{{ route('home') }}">GauSeva</a> |
            <a href="{{ route('cows.index') }}">Our Cows</a> |
            <a href="{{ route('about') }}">About</a>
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
```

- Any file in `resources/views/components/` is automatically a component: `layout.blade.php` → `<x-layout>`.
- `{{ $slot }}` = whatever you put **between** `<x-layout>` and `</x-layout>` (CI4: `renderSection('content')`).
- `@props(['title' => 'GauSeva'])` = the component accepts a `title` attribute, default `'GauSeva'`.

(No CSS yet — Tailwind arrives in Lesson 6. Plain HTML is fine.)

## Task 2 — Use the layout on the About page

Replace the content of `resources/views/about.blade.php` with:

```blade
<x-layout title="About">
    <h1>About GauSeva</h1>
    <p>GauSeva is a gaushala caring for desi cows. Buy fresh milk, ghee and more — or feed a cow.</p>
</x-layout>
```

**Test:** `/about` → navbar + footer appear, browser tab title `About — GauSeva`.
Click the navbar links — they work because they use `route()`.

## Task 3 — Cow list view

1. Create `resources/views/cows/index.blade.php`:

```blade
<x-layout title="Our Cows">
    <h1>Our Cows</h1>

    @forelse ($cows as $slug => $cow)
        <p>
            {{ $loop->iteration }}.
            <a href="{{ route('cows.show', $slug) }}">{{ $cow['name'] }}</a>
            ({{ $cow['breed'] }})
        </p>
    @empty
        <p>No cows yet.</p>
    @endforelse

    <p>Total: {{ count($cows) }} cows</p>
</x-layout>
```

2. In `CowController::index()`, **delete** the `$html` string building and return the view instead:

```php
public function index()
{
    return view('cows.index', ['cows' => $this->cows]);
}
```

- `view('cows.index', [...])` → `resources/views/cows/index.blade.php`, with `$cows` available inside.
- `@forelse … @empty … @endforelse` = foreach with a built-in "nothing found" branch.
- `$loop->iteration` = 1, 2, 3 … (Blade gives every loop a `$loop` object: `$loop->first`, `$loop->last`, `$loop->count`).

**Test:** `/cows` → numbered list inside the layout.
**Experiment:** temporarily pass `['cows' => []]` → "No cows yet." Then put it back.

## Task 4 — Cow detail view

1. Create `resources/views/cows/show.blade.php`:

```blade
<x-layout :title="$cow['name']">
    <h1>{{ $cow['name'] }}</h1>

    <p>Breed: {{ $cow['breed'] }}</p>
    <p>Age: {{ $cow['age'] }} years</p>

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
```

2. Update `CowController::show()` — keep the 404 check, remove the HTML string, and fix last lesson's variable-reuse smell:

```php
public function show(Request $request, string $cow)
{
    if (! isset($this->cows[$cow])) {
        abort(404);
    }

    return view('cows.show', [
        'cow' => $this->cows[$cow],
        'lang' => $request->query('lang', 'en'),
    ]);
}
```

Notice `:title="$cow['name']"` — the **colon** means "this is PHP, evaluate it". Without the colon, `title="About"` is a plain string.

**Test:** `/cows/gauri` (Healthy adult), `/cows/nandini` (Young calf), `/cows/kamdhenu` (Senior), `/cows/gauri?lang=hi`, `/cows/xyz` → 404.

## Task 5 — Escaping experiment (security)

In `CowController`, temporarily change Gauri's name to:

```php
'name' => '<b>Gauri</b><script>alert("hacked")</script>',
```

1. Open `/cows/gauri` — the tags show as **text**, no alert. `{{ }}` escaped them (= CI4 `esc()`).
2. In `show.blade.php`, temporarily change the heading to `{!! $cow['name'] !!}` and reload — the alert **runs**. That's an XSS attack.
3. **Put both back** (`'name' => 'Gauri'` and `{{ }}`).

Rule: always `{{ }}`. Use `{!! !!}` only for HTML **you** created and trust — never for user input.

## Task 6 — A reusable nav-link component (with active state)

1. Create `resources/views/components/nav-link.blade.php`:

```blade
@props(['href', 'active' => false])

<a href="{{ $href }}" @if ($active) style="font-weight: bold;" @endif>
    {{ $slot }}
</a>
```

2. In `layout.blade.php`, replace the three navbar `<a>` tags with:

```blade
<x-nav-link :href="route('home')" :active="request()->routeIs('home')">GauSeva</x-nav-link> |
<x-nav-link :href="route('cows.index')" :active="request()->routeIs('cows.*')">Our Cows</x-nav-link> |
<x-nav-link :href="route('about')" :active="request()->routeIs('about')">About</x-nav-link>
```

- `request()->routeIs('cows.*')` → true for `cows.index` **and** `cows.show` (named routes pay off again).
- Component file name `nav-link.blade.php` → tag `<x-nav-link>`.

**Test:** on `/cows` and `/cows/gauri` "Our Cows" is bold; on `/about` "About" is bold.

## Task 7 — Recognise the older `@extends` style (read + try)

Many existing projects use this. Create `resources/views/layouts/admin.blade.php`:

```blade
<!DOCTYPE html>
<html>
<head><title>@yield('title', 'Admin') — GauSeva Admin</title></head>
<body>
    <h2>GauSeva Admin</h2>
    <hr>
    @yield('content')
</body>
</html>
```

Create `resources/views/admin/dashboard.blade.php`:

```blade
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1>Admin Dashboard</h1>
    <p>Welcome, admin.</p>
@endsection
```

In `routes/web.php`, change the admin dashboard route to `Route::view('/dashboard', 'admin.dashboard')->name('dashboard');`

**Test:** `/admin/dashboard`. Compare with CI4: `$this->extend()` = `@extends`, `$this->section()` = `@section`, `renderSection()` = `@yield`.

## Task 8 — Tidy up

```powershell
vendor\bin\pint          # formats the PHP files (Pint does NOT format .blade.php)
git status
git diff
```

`CowController` should now contain **no HTML at all**. Retest every page.

---

## Questions & answers

**1. Difference between `{{ $x }}` and `{!! $x !!}`? When is `{!! !!}` dangerous?**
My answer: `{{ }}` prints a variable and escapes it (half right — missed the other half).
- `{{ $x }}` prints **and escapes** (`htmlspecialchars`, = CI4 `esc()`): `<script>` → `&lt;script&gt;`, shown as text.
- `{!! $x !!}` prints **raw** (= CI4 `<?= $x ?>`): the browser runs any HTML/JS → **XSS** (Task 5: the alert ran).
- Rule: `{{ }}` by default; `{!! !!}` only for HTML your own code generated — never user input.

**2. Why `:title="$cow['name']"` with a colon but `title="About"` without?**
My answer: "like if/else — show value or default" ❌ — that's `@props(['title' => 'GauSeva'])`, not the colon.
- No colon → plain **string**, exactly as typed. Colon → **PHP expression**, evaluated, result passed.
- `title="$cow['name']"` without colon would literally show `$cow['name']`.
- `active="request()->routeIs('about')"` without colon = non-empty string = always true → every link bold.

**3. Where does `$slot` get its value?**
Everything written **between** `<x-layout>` and `</x-layout>`. The component prints it with `{{ $slot }}`. Same for `<x-nav-link>Our Cows</x-nav-link>` → `$slot` = `Our Cows`. CI4: like `section('content')`, but unnamed and automatic.

**4. Which CI4 feature do `@extends` / `@section` / `@yield` match? Why components?**
CI4 view layouts: `extend()` = `@extends`, `section()…endSection()` = `@section…@endsection`, `renderSection()` = `@yield`.
Components preferred because: (1) they read like normal HTML tags; (2) one system for whole layouts **and** small pieces (`<x-nav-link>`, `<x-button>`); (3) `@props` declares inputs + defaults like function parameters; (4) starter kits and modern packages use them.

## Useful commands

| Command | What it does |
|---|---|
| `php artisan view:clear` | Delete compiled Blade cache (`storage/framework/views`) if a view looks stale |
| `php artisan make:component Name --view` | Generate an anonymous component file |

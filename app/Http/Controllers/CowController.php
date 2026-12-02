<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CowController extends Controller
{
    private array $cows = [
        'gauri' => ['name' => 'Gauri',  'breed' => 'Gir',     'age' => 5],
        'kamdhenu' => ['name' => 'Kamdhenu', 'breed' => 'Sahiwal', 'age' => 7],
        'nandini' => ['name' => 'Nandini', 'breed' => 'Tharparkar', 'age' => 3],
    ];

    public function index()
    {
        return view('cows.index', ['cows' => $this->cows]);
    }

    public function show(Request $request, string $cow)
    {
        if (! isset($this->cows[$cow])) {
            abort(404);
        }

        $lang = $request->query('lang', 'en');

        return view('cows.show',
            ['cow' => $this->cows[$cow], 'lang' => $lang]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LinkController extends Controller
{
    public function index()
    {
        $links = Link::latest()->get();

        return view('home', ['links' => $links]);
    }

    public function store(Request $request)
    {
        $request->validate(['url' => 'required|url']);
        $urlDigitada = $request->input('url');

        do {
            $codigo = Str::random(6);
        } while (Link::where('codigo', $codigo)->exists());

        Link::create([
            'url_original' => $urlDigitada,
            'codigo' => $codigo,
        ]);

        return redirect('/')->with('sucesso', 'Link criado!');
    }

    public function redirecionar($codigo)
    {
        $link = Link::where('codigo', $codigo)->firstOrFail();

        $link->increment('cliques');

        return redirect()->away($link->url_original);
    }
}

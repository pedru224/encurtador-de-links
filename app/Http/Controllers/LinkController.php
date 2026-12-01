<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LinkController extends Controller
{
    public function index(){
        return 'pagina inicial';
    }

    public function store(Request $request){
        $request->validate(['url' => 'required|url']);
        $urlDigitada = $request->input('url');

        do {
            $codigo = Str::random(6);}
            while (Link::where('codigo', $codigo)->exists());

        }
        public function redirecionar($codigo){
            $Link::where('codigo', $codigo)->firstOrfail();
            $Link->increment('cliques');
            return redirect()->away();
        }
    }


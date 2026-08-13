<?php

namespace App\Http\Controllers;

use App\Models\Postagem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostagemController extends Controller
{
    public function index()
    {
        $postagens = Postagem::with('user')->latest()->get();

        return view('postagens.index', compact('postagens'));
    }

    public function create()
    {
        return view('postagens.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required',
            'comentario' => 'required',
            'imagens' => 'required|array|min:1|max:10',
            'imagens.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $imagensSalvas = [];

        if ($request->hasFile('imagens')) {
            foreach ($request->file('imagens') as $imagem) {
                $path = $imagem->store('postagens', 'public');
                $imagensSalvas[] = $path;
            }
        }

        Postagem::create([
            'titulo' => $request->titulo,
            'comentario' => $request->comentario,
            'imagem' => json_encode($imagensSalvas),
            'user_id' => Auth::id()
        ]);

        return redirect()->route('postagens.index');
    }

    public function show(Postagem $postagem)
    {
        return view('postagens.show', compact('postagem'));
    }

    public function edit(Postagem $postagem)
    {
        return view('postagens.edit', compact('postagem'));
    }

    public function update(Request $request, Postagem $postagem)
    {
        $request->validate([
            'titulo' => 'required',
            'comentario' => 'required',
            'imagens' => 'nullable|array|max:10',
            'imagens.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

     

    public function update(Request $request, Postagem $postagem)
    {
        // Agora os 3 campos também são obrigatórios na edição
        $request->validate([
            'titulo' => 'required',
            'comentario' => 'required',
            'imagens' => 'required|array|min:1|max:10',
            'imagens.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $imagensSalvas = [];
        foreach ($request->file('imagens') as $file) {
            $path = $file->store('postagens', 'public');
            $imagensSalvas[] = $path;
        }

        $postagem->update([
            'titulo' => $request->titulo,
            'comentario' => $request->comentario,
            'imagem' => json_encode($imagensSalvas)
        ]);

        return redirect()->route('postagens.index');
    }

        $imagem = $postagem->imagem;

        if ($request->hasFile('imagens')) {
            $imagensSalvas = [];
            foreach ($request->file('imagens') as $file) {
                $path = $file->store('postagens', 'public');
                $imagensSalvas[] = $path;
            }
            $imagem = json_encode($imagensSalvas);
        }

        $postagem->update([
            'titulo' => $request->titulo,
            'comentario' => $request->comentario,
            'imagem' => $imagem
        ]);

        return redirect()->route('postagens.index');
    }

    public function destroy(Postagem $postagem)
    {
        $postagem->delete();

        return redirect()->route('postagens.index');
    }
}
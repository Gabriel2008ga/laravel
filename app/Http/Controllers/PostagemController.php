<?php

namespace App\Http\Controllers;

use App\Models\Postagem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostagemController extends Controller
{
    public function index()
    {
        $postagens = Postagem::with('user')->latest()->get();

        return view('postagens.index', compact('postagens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required',
            'categoria' => 'required|in:Beth Indica,Beth nas Estrelas,Beth Anatomy',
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
            'categoria' => $request->categoria,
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

    public function update(Request $request, Postagem $postagem)
    {
        $request->validate([
            'titulo' => 'required',
            'categoria' => 'required|in:Beth Indica,Beth nas Estrelas,Beth Anatomy',
            'comentario' => 'required',
            'imagens' => 'nullable|array|max:10',
            'imagens.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'remover_imagens' => 'nullable|array'
        ]);

        // Carrega as fotos salvas
        $fotosAtuais = json_decode($postagem->imagem, true) ?? [];
        if (!is_array($fotosAtuais)) {
            $fotosAtuais = $postagem->imagem ? [$postagem->imagem] : [];
        }

        // Apaga do storage as imagens selecionadas no checkbox
        if ($request->has('remover_imagens')) {
            $fotosParaRemover = $request->input('remover_imagens');

            foreach ($fotosParaRemover as $foto) {
                if (Storage::disk('public')->exists($foto)) {
                    Storage::disk('public')->delete($foto);
                }
            }

            $fotosAtuais = array_values(array_filter($fotosAtuais, function ($foto) use ($fotosParaRemover) {
                return !in_array($foto, $fotosParaRemover);
            }));
        }

        // Salva novas imagens enviadas
        if ($request->hasFile('imagens')) {
            foreach ($request->file('imagens') as $file) {
                $path = $file->store('postagens', 'public');
                $fotosAtuais[] = $path;
            }
        }

        $postagem->update([
            'titulo' => $request->titulo,
            'categoria' => $request->categoria,
            'comentario' => $request->comentario,
            'imagem' => json_encode($fotosAtuais)
        ]);

        return redirect()->route('postagens.index');
    }

    public function destroy(Postagem $postagem)
    {
        $fotos = json_decode($postagem->imagem, true) ?? [];
        if (is_array($fotos)) {
            foreach ($fotos as $foto) {
                if (Storage::disk('public')->exists($foto)) {
                    Storage::disk('public')->delete($foto);
                }
            }
        }

        $postagem->delete();

        return redirect()->route('postagens.index');
    }
}
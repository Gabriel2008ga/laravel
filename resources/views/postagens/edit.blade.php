<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Postagem</title>
</head>
<body>

    <h2>Editar Postagem</h2>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('postagens.update', ['postagem' => $postagem->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label for="titulo">Título:</label><br>
            <input type="text" id="titulo" name="titulo" value="{{ old('titulo', $postagem->titulo) }}" required>
        </div>

        <br>

        <div>
            <label for="comentario">Comentário:</label><br>
            <textarea id="comentario" name="comentario" rows="4" required>{{ old('comentario', $postagem->comentario) }}</textarea>
        </div>

        <br>

        <div>
            <label>Fotos Atuais:</label><br>
            @if($postagem->imagem)
                @php
                    $fotosAtuais = json_decode($postagem->imagem, true) ?? [];
                    if(!is_array($fotosAtuais)) { $fotosAtuais = [$postagem->imagem]; }
                @endphp
                <div>
                    @foreach($fotosAtuais as $foto)
                        <img src="{{ asset('storage/' . $foto) }}" alt="Foto Atual" width="100">
                    @endforeach
                </div>
            @else
                <p>Nenhuma foto cadastrada.</p>
            @endif

            <br>
            <label for="input-imagem">Substituir por novas fotos (deixe em branco para manter as atuais):</label><br>
            <input type="file" name="imagens[]" id="input-imagem" multiple accept="image/*"><br>
            
            <span id="erro-limite" hidden>Você só pode selecionar no máximo 10 imagens!</span>

            <div id="container-preview"></div>
        </div>

        <br>

        <button type="submit">Salvar Alterações</button>
        <a href="{{ route('postagens.index') }}">Cancelar</a>
    </form>

    <script>
        const inputImagem = document.getElementById('input-imagem');
        const containerPreview = document.getElementById('container-preview');
        const erroLimite = document.getElementById('erro-limite');

        let acumuladorArquivos = new DataTransfer();

        inputImagem.addEventListener('change', function() {
            const novosArquivos = Array.from(this.files);

            if (acumuladorArquivos.files.length + novosArquivos.length > 10) {
                erroLimite.hidden = false;
                this.files = acumuladorArquivos.files;
                return;
            }

            erroLimite.hidden = true;

            novosArquivos.forEach(arquivo => {
                if (arquivo.type.startsWith('image/')) {
                    acumuladorArquivos.items.add(arquivo);
                }
            });

            this.files = acumuladorArquivos.files;
            renderizarPreview();
        });

        function renderizarPreview() {
            containerPreview.innerHTML = '';

            Array.from(acumuladorArquivos.files).forEach((arquivo, index) => {
                const leitor = new FileReader();
                leitor.onload = function(e) {
                    const div = document.createElement('div');
                    div.innerHTML = `
                        <img src="${e.target.result}" alt="Nova Foto ${index + 1}" width="100">
                        <button type="button" onclick="removerImagem(${index})">Remover</button>
                    `;
                    containerPreview.appendChild(div);
                }
                leitor.readAsDataURL(arquivo);
            });
        }

        function removerImagem(index) {
            const dt = new DataTransfer();
            const arquivos = acumuladorArquivos.files;

            for (let i = 0; i < arquivos.length; i++) {
                if (i !== index) { dt.items.add(arquivos[i]); }
            }

            acumuladorArquivos = dt;
            inputImagem.files = acumuladorArquivos.files;

            if (acumuladorArquivos.files.length <= 10) {
                erroLimite.hidden = true;
            }

            renderizarPreview();
        }
    </script>

</body>
</html>
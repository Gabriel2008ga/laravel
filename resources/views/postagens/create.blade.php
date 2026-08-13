<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Nova Postagem</title>
</head>
<body>

    <h1>Nova Postagem</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('postagens.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="titulo">Título</label><br>
        <input type="text" id="titulo" name="titulo" value="{{ old('titulo') }}" required><br><br>

        <label for="comentario">Comentário</label><br>
        <textarea id="comentario" name="comentario" rows="5" required>{{ old('comentario') }}</textarea><br><br>

        <label for="input-imagem">Imagens (máximo 10)</label><br>
        <input type="file" name="imagens[]" id="input-imagem" multiple accept="image/*" required><br>
                
        <span id="erro-limite" hidden>Você só pode selecionar no máximo 10 imagens!</span>

        <div id="container-preview"></div><br>

        <button type="submit">Postar</button>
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
                        <img src="${e.target.result}" alt="Foto ${index + 1}" width="100">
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
                if (i !== index) {
                    dt.items.add(arquivos[i]);
                }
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
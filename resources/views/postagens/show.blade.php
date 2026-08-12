<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>{{ $postagem->titulo }}</title>
</head>
<body>

    <a href="{{ route('postagens.index') }}">Voltar para a lista</a>

    <h1>{{ $postagem->titulo }}</h1>
    <p><strong>Autor:</strong> {{ $postagem->user->name ?? 'Anônimo' }}</p>
    <p>{{ $postagem->comentario }}</p>

    @if($postagem->imagem)
        @php
            $fotos = json_decode($postagem->imagem, true) ?? [];
            if (!is_array($fotos)) {
                $fotos = [$postagem->imagem];
            }
        @endphp

        @if(count($fotos) > 0)
            <div id="carrossel-single" data-index="0">
                <div>
                    @foreach($fotos as $idx => $foto)
                        <div class="slide-single" {{ $idx !== 0 ? 'hidden' : '' }}>
                            <img src="{{ asset('storage/' . $foto) }}" alt="Foto {{ $idx + 1 }}" width="300">
                        </div>
                    @endforeach
                </div>

                @if(count($fotos) > 1)
                    <br>
                    <button type="button" onclick="moverSlideShow(-1)">Anterior</button>
                    <button type="button" onclick="moverSlideShow(1)">Próximo</button>
                    <span id="indicador-show">1 / {{ count($fotos) }}</span>
                @endif
            </div>
        @endif
    @endif

    <script>
        function moverSlideShow(direcao) {
            const container = document.getElementById('carrossel-single');
            const slides = container.querySelectorAll('.slide-single');
            const indicador = document.getElementById('indicador-show');
            
            let indexAtual = parseInt(container.getAttribute('data-index')) || 0;
            slides[indexAtual].hidden = true;

            indexAtual += direcao;

            if (indexAtual >= slides.length) {
                indexAtual = 0;
            } else if (indexAtual < 0) {
                indexAtual = slides.length - 1;
            }

            slides[indexAtual].hidden = false;
            container.setAttribute('data-index', indexAtual);

            if (indicador) {
                indicador.innerText = (indexAtual + 1) + ' / ' + slides.length;
            }
        }
    </script>

</body>
</html>
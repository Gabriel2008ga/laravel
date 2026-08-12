<style>
    /* Estilo exclusivo para o Carrossel e Setinhas */
    .carrossel-container {
        position: relative;
        display: inline-block;
        max-width: 300px;
    }

    .carrossel-container img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 8px;
        display: block;
    }

    .btn-seta {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(0, 0, 0, 0.6);
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        cursor: pointer;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease, transform 0.2s ease;
        user-select: none;
    }

    .btn-seta:hover {
        background: rgba(0, 0, 0, 0.9);
        transform: translateY(-50%) scale(1.1);
    }

    .btn-anterior {
        left: 8px;
    }

    .btn-proximo {
        right: 8px;
    }

    .indicador-contador {
        display: block;
        text-align: center;
        font-size: 12px;
        margin-top: 6px;
        font-weight: bold;
        color: #555;
    }
</style>

<h1>Postagens</h1>

<a href="{{ route('postagens.create') }}">Nova Postagem</a>

<hr>

@foreach($postagens as $postagem)
    <div>
        <p><strong>Postado por:</strong> {{ $postagem->user->name ?? 'Anônimo' }}</p>

        <h2>{{ $postagem->titulo }}</h2>

        <p>{{ $postagem->comentario }}</p>

        @if($postagem->imagem)
            @php
                $fotos = json_decode($postagem->imagem, true) ?? [];
                if (!is_array($fotos)) {
                    $fotos = [$postagem->imagem];
                }
            @endphp

            @if(count($fotos) > 0)
                <div class="carrossel-container carrossel-post" data-index="0">
                    <div>
                        @foreach($fotos as $foto)
                            <div class="slide">
                                <img src="{{ asset('storage/' . $foto) }}" alt="Foto da postagem">
                            </div>
                        @endforeach
                    </div>

                    @if(count($fotos) > 1)
                        <button type="button" class="btn-seta btn-anterior" onclick="moverSlide(this, -1)">❮</button>
                        <button type="button" class="btn-seta btn-proximo" onclick="moverSlide(this, 1)">❯</button>
                        <span class="indicador-contador indicador">1 / {{ count($fotos) }}</span>
                    @endif
                </div>
            @endif
        @endif

        <br><br>
        <a href="{{ route('postagens.edit', ['postagem' => $postagem->id]) }}">Editar</a>

        <form action="{{ route('postagens.destroy', ['postagem' => $postagem->id]) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Excluir</button>
        </form>
    </div>
    <hr>
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.carrossel-post').forEach(carrossel => {
            const slides = carrossel.querySelectorAll('.slide');
            slides.forEach((slide, idx) => {
                if (idx !== 0) slide.hidden = true;
            });
        });
    });

    function moverSlide(btn, direcao) {
        const carrossel = btn.closest('.carrossel-post');
        const slides = carrossel.querySelectorAll('.slide');
        const indicador = carrossel.querySelector('.indicador');
        
        let indexAtual = parseInt(carrossel.getAttribute('data-index')) || 0;
        slides[indexAtual].hidden = true;

        indexAtual += direcao;

        if (indexAtual >= slides.length) {
            indexAtual = 0;
        } else if (indexAtual < 0) {
            indexAtual = slides.length - 1;
        }

        slides[indexAtual].hidden = false;
        carrossel.setAttribute('data-index', indexAtual);

        if (indicador) {
            indicador.innerText = (indexAtual + 1) + ' / ' + slides.length;
        }
    }
</script>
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

    .btn-anterior { left: 8px; }
    .btn-proximo { right: 8px; }

    .indicador-contador {
        display: block;
        text-align: center;
        font-size: 12px;
        margin-top: 6px;
        font-weight: bold;
        color: #555;
    }

    /* Estilos dos Modais (Janela Flutuante) */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }

    .modal-card {
        background: #fff;
        width: 90%;
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        position: relative;
        font-family: Arial, sans-serif;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .modal-header h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-fechar {
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
        color: #666;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 6px;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background-color: #f9fafb;
        box-sizing: border-box;
        font-size: 14px;
    }

    .form-control:focus {
        outline: none;
        background-color: #fff;
        border-color: #000;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 24px;
    }

    .btn-cancelar {
        background: #fff;
        border: 1px solid #d1d5db;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
    }

    .btn-salvar {
        background: #000;
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
    }

    /* Grid das fotos existentes no modal de edição */
    .fotos-atuais-grid {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 8px;
    }

    .foto-item {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        border: 1px solid #e5e7eb;
        padding: 4px;
        border-radius: 8px;
        background: #fafafa;
    }

    .foto-item img {
        width: 75px;
        height: 75px;
        object-fit: cover;
        border-radius: 6px;
    }

    .foto-item label {
        font-size: 11px;
        color: #dc2626;
        font-weight: bold;
        margin-top: 4px;
        cursor: pointer;
    }

    .preview-grid {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 10px;
    }

    .preview-item {
        position: relative;
        display: inline-block;
    }

    .preview-item img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
    }

    .btn-remove-img {
        position: absolute;
        top: -5px;
        right: -5px;
        background: red;
        color: white;
        border: none;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        font-size: 10px;
        cursor: pointer;
    }
</style>

<h1>Postagens</h1>

<!-- EXIBE MENSAGEM DE ERRO CASO O LIMITE SEJA ULTRAPASSADO -->
@if(session('erro'))
    <div style="background-color: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 16px; border: 1px solid #fecaca;">
        {{ session('erro') }}
    </div>
@endif

<!-- EXIBE ERROS DE VALIDAÇÃO DO LARAVEL -->
@if($errors->any())
    <div style="background-color: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 16px; border: 1px solid #fecaca;">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<button type="button" onclick="abrirModalCriar()" class="btn-salvar">+ Criar Nova Publicação</button>

<hr>

@foreach($postagens as $postagem)
    <div>
        <p><strong>Postado por:</strong> {{ $postagem->user->name ?? 'Anônimo' }}</p>
        <p><strong>Categoria:</strong> {{ $postagem->categoria ?? 'Não informada' }}</p>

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

        <button type="button" class="btn-cancelar" 
            onclick="abrirModalEditar({{ $postagem->id }}, '{{ addslashes($postagem->titulo) }}', '{{ $postagem->categoria }}', '{{ addslashes($postagem->comentario) }}', {{ json_encode($fotos) }})">
            Editar
        </button>

        <form action="{{ route('postagens.destroy', ['postagem' => $postagem->id]) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-cancelar" style="color: red; border-color: red;">Excluir</button>
        </form>
    </div>
    <hr>
@endforeach

<!-- MODAL CRIAR -->
<div id="modalCriar" class="modal-overlay" style="display: none;">
    <div class="modal-card">
        <div class="modal-header">
            <h2>CRIAR NOVA PUBLICAÇÃO</h2>
            <button type="button" class="btn-fechar" onclick="fecharModalCriar()">✕</button>
        </div>

        <form action="{{ route('postagens.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="titulo">Título</label>
                <input type="text" id="titulo" name="titulo" class="form-control" placeholder="Digite o título" required>
            </div>

            <div class="form-group">
                <label for="categoria">Categoria</label>
                <select id="categoria" name="categoria" class="form-control" required>
                    <option value="" disabled selected>Selecione uma categoria</option>
                    <option value="Beth Indica">Beth Indica</option>
                    <option value="Beth nas Estrelas">Beth nas Estrelas</option>
                    <option value="Beth Anatomy">Beth Anatomy</option>
                </select>
            </div>

            <div class="form-group">
                <label for="comentario">Conteúdo</label>
                <textarea id="comentario" name="comentario" rows="4" class="form-control" placeholder="Escreva o conteúdo..." required></textarea>
            </div>

            <div class="form-group">
                <label for="input-imagem">Imagens (máximo 10) em jpg</label>
                <input type="file" name="imagens[]" id="input-imagem" multiple accept="image/*" class="form-control" required onchange="validarInputCriar(this)">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancelar" onclick="fecharModalCriar()">Cancelar</button>
                <button type="submit" class="btn-salvar">Publicar</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDITAR -->
<div id="modalEditar" class="modal-overlay" style="display: none;">
    <div class="modal-card">
        <div class="modal-header">
            <h2>EDITAR PUBLICAÇÃO</h2>
            <button type="button" class="btn-fechar" onclick="fecharModalEditar()">✕</button>
        </div>

        <form id="formEditar" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="edit_titulo">Título</label>
                <input type="text" id="edit_titulo" name="titulo" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="edit_categoria">Categoria</label>
                <select id="edit_categoria" name="categoria" class="form-control" required>
                    <option value="" disabled>Selecione uma categoria</option>
                    <option value="Beth Indica">Beth Indica</option>
                    <option value="Beth nas Estrelas">Beth nas Estrelas</option>
                    <option value="Beth Anatomy">Beth Anatomy</option>
                </select>
            </div>

            <div class="form-group">
                <label for="edit_comentario">Conteúdo</label>
                <textarea id="edit_comentario" name="comentario" rows="4" class="form-control" required></textarea>
            </div>

            <!-- Seleção de remoção de imagens atuais -->
            <div class="form-group">
                <label>Fotos Atuais (Marque para remover):</label>
                <div id="container-fotos-atuais" class="fotos-atuais-grid"></div>
            </div>

            <!-- Adição de novas fotos -->
            <div class="form-group">
                <label for="edit_imagens">Adicionar Novas Fotos (Opcional):</label>
                <input type="file" name="imagens[]" id="edit_imagens" multiple accept="image/*" class="form-control">
                <span id="erro-limite-edit" style="color: red; font-size: 12px;" hidden>Máximo de 10 imagens excedido!</span>
                <div id="preview-edit" class="preview-grid"></div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancelar" onclick="fecharModalEditar()">Cancelar</button>
                <button type="submit" class="btn-salvar">Salvar Alterações</button>
            </div>
        </form>
    </div>
</div>

<script>
    function abrirModalCriar() {
        document.getElementById('modalCriar').style.display = 'flex';
    }

    function fecharModalCriar() {
        document.getElementById('modalCriar').style.display = 'none';
    }

    // Trava instantânea no input de criação para não passar de 10
    function validarInputCriar(input) {
        if (input.files.length > 10) {
            alert("Você só pode selecionar no máximo 10 imagens por postagem!");
            input.value = ""; // Limpa a seleção
        }
    }

    let dtEdit = new DataTransfer();
    const inputEditImagens = document.getElementById('edit_imagens');
    const containerPreviewEdit = document.getElementById('preview-edit');
    const erroLimiteEdit = document.getElementById('erro-limite-edit');

    function abrirModalEditar(id, titulo, categoria, comentario, fotosAtuais) {
        document.getElementById('formEditar').action = `/postagens/${id}`;
        document.getElementById('edit_titulo').value = titulo;
        document.getElementById('edit_categoria').value = categoria;
        document.getElementById('edit_comentario').value = comentario;

        // Renderiza as fotos atuais com opção de marcar para remover
        const containerFotosAtuais = document.getElementById('container-fotos-atuais');
        containerFotosAtuais.innerHTML = '';

        if (fotosAtuais && fotosAtuais.length > 0) {
            fotosAtuais.forEach((fotoPath, idx) => {
                const item = document.createElement('div');
                item.className = 'foto-item';
                item.innerHTML = `
                    <img src="/storage/${fotoPath}" alt="Foto">
                    <label>
                        <input type="checkbox" name="remover_imagens[]" value="${fotoPath}"> Remover
                    </label>
                `;
                containerFotosAtuais.appendChild(item);
            });
        } else {
            containerFotosAtuais.innerHTML = '<p style="font-size: 12px; color: #777;">Nenhuma foto salva.</p>';
        }

        dtEdit = new DataTransfer();
        inputEditImagens.value = '';
        containerPreviewEdit.innerHTML = '';
        erroLimiteEdit.hidden = true;

        document.getElementById('modalEditar').style.display = 'flex';
    }

    function fecharModalEditar() {
        document.getElementById('modalEditar').style.display = 'none';
    }

    if(inputEditImagens) {
        inputEditImagens.addEventListener('change', function() {
            const novosArquivos = Array.from(this.files);

            if (dtEdit.files.length + novosArquivos.length > 10) {
                erroLimiteEdit.hidden = false;
                this.files = dtEdit.files;
                return;
            }

            erroLimiteEdit.hidden = true;

            novosArquivos.forEach(arquivo => {
                if (arquivo.type.startsWith('image/')) {
                    dtEdit.items.add(arquivo);
                }
            });

            this.files = dtEdit.files;
            renderizarPreviewEdit();
        });
    }

    function renderizarPreviewEdit() {
        containerPreviewEdit.innerHTML = '';
        Array.from(dtEdit.files).forEach((arquivo, index) => {
            const leitor = new FileReader();
            leitor.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'preview-item';
                div.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                    <button type="button" class="btn-remove-img" onclick="removerImagemEdit(${index})">✕</button>
                `;
                containerPreviewEdit.appendChild(div);
            }
            leitor.readAsDataURL(arquivo);
        });
    }

    function removerImagemEdit(index) {
        const auxDt = new DataTransfer();
        const arquivos = dtEdit.files;

        for (let i = 0; i < arquivos.length; i++) {
            if (i !== index) { auxDt.items.add(arquivos[i]); }
        }

        dtEdit = auxDt;
        inputEditImagens.files = dtEdit.files;

        if (dtEdit.files.length <= 10) {
            erroLimiteEdit.hidden = true;
        }

        renderizarPreviewEdit();
    }

    window.onclick = function(event) {
        const modalCriar = document.getElementById('modalCriar');
        const modalEditar = document.getElementById('modalEditar');
        if (event.target === modalCriar) fecharModalCriar();
        if (event.target === modalEditar) fecharModalEditar();
    }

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
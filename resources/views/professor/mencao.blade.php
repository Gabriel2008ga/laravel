<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menções Honrosas | Beth Cientista</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<style>
/* =========================
   GERAL
========================= */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: linear-gradient(180deg, #6f0ea7 0%, #b217c7 55%, #ea6b72 100%);
    color: #fff;
    min-height: 100vh;
}

/* =========================
   HEADER
========================= */
header {
    width: 100%;
    background: #ff7700;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 70px;
    position: sticky;
    top: 0;
    z-index: 999;
    box-shadow: 0 5px 15px rgba(0, 0, 0, .25);
}

.logo {
    display: flex;
    align-items: center;
    gap: 15px;
}

.logo img {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    background: white;
    object-fit: cover;
}

.logo h2 {
    font-size: 28px;
    font-weight: 800;
}

.logo p {
    font-size: 13px;
}

/* =========================
   MENU
========================= */
nav {
    display: flex;
    gap: 10px;
    align-items: center;
}

nav a {
    text-decoration: none;
    background: white;
    color: #ff7300;
    padding: 10px 18px;
    border-radius: 25px;
    cursor: pointer;
    font-weight: 600;
    transition: .3s;
}

nav a:hover {
    transform: translateY(-3px);
    background: #ffe5cb;
}

nav .active {
    background: #ffd343;
    color: #663b00;
}

/* =========================
   MAIN
========================= */
main {
    width: 85%;
    margin: auto;
    padding: 50px 0;
}

/* =========================
   TITULO
========================= */
.titulo {
    text-align: center;
    margin-bottom: 35px;
}

.titulo h1 {
    font-size: 55px;
    font-weight: 800;
}

.titulo p {
    margin-top: 10px;
    font-size: 20px;
}

/* =========================
   BOTÃO ADICIONAR
========================= */
.area-adicionar {
    display: flex;
    justify-content: center;
    margin-bottom: 35px;
}

.btn-adicionar {
    border: none;
    background: #ff7700;
    color: white;
    padding: 15px 28px;
    border-radius: 30px;
    font-size: 17px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(0, 0, 0, .20);
    transition: .3s;
}

.btn-adicionar:hover {
    background: #ff9500;
    transform: translateY(-3px);
}

/* =========================
   FORMULÁRIO
========================= */
.formulario-container {
    display: none;
    max-width: 750px;
    margin: 0 auto 45px;
    background: white;
    color: #222;
    padding: 35px;
    border-radius: 25px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, .25);
}

.formulario-container.aberto {
    display: block;
    animation: aparecer .4s ease;
}

@keyframes aparecer {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.formulario-container h2 {
    color: #7b1fa2;
    margin-bottom: 25px;
    text-align: center;
}

.campo {
    margin-bottom: 18px;
}

.campo label {
    display: block;
    font-weight: 700;
    color: #333;
    margin-bottom: 7px;
}

.campo input,
.campo textarea,
.campo select {
    width: 100%;
    padding: 13px 15px;
    border: 2px solid #e3e3e3;
    border-radius: 12px;
    font-size: 15px;
    outline: none;
    transition: .3s;
}

.campo textarea {
    min-height: 120px;
    resize: vertical;
}

.campo input:focus,
.campo textarea:focus,
.campo select:focus {
    border-color: #ff7700;
    box-shadow: 0 0 0 3px rgba(255, 119, 0, .12);
}

/* =========================
   BOTÕES FORMULÁRIO
========================= */
.botoes-formulario {
    display: flex;
    gap: 15px;
    margin-top: 25px;
}

.btn-salvar,
.btn-cancelar {
    flex: 1;
    border: none;
    padding: 14px;
    border-radius: 30px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: .3s;
}

.btn-salvar {
    background: #ff7700;
    color: white;
}

.btn-salvar:hover {
    background: #ff9500;
    transform: translateY(-2px);
}

.btn-cancelar {
    background: #ececec;
    color: #555;
}

.btn-cancelar:hover {
    background: #ddd;
}

/* =========================
   MENSAGENS
========================= */
.mensagem-sucesso {
    background: #d9f8df;
    color: #24733a;
    border: 1px solid #8bd39b;
    padding: 14px;
    border-radius: 12px;
    text-align: center;
    font-weight: 600;
    margin-bottom: 20px;
}

.mensagem-erro {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
    padding: 14px;
    border-radius: 12px;
    font-weight: 600;
    margin-bottom: 20px;
}

.mensagem-erro ul {
    margin-left: 20px;
}

/* =========================
   CARDS
========================= */
.mencoes {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 30px;
}

.card {
    background: white;
    color: #222;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 12px 25px rgba(0, 0, 0, .25);
    transition: .35s;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.card:hover {
    transform: translateY(-8px);
}

.topo {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.topo i {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #ff8b00;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 20px;
}

.topo span {
    background: #ff8b00;
    color: white;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.card h2 {
    font-size: 25px;
    margin-bottom: 12px;
    line-height: 34px;
}

.card h4 {
    color: #666;
    margin-bottom: 15px;
}

.card p {
    color: #555;
    line-height: 28px;
}

/* =========================
   AÇÕES DO PROFESSOR (EDITAR / EXCLUIR)
========================= */
.acoes-professor {
    display: flex;
    gap: 10px;
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.btn-editar {
    flex: 1;
    text-align: center;
    background: #ff7700;
    color: white;
    padding: 9px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: .3s;
}

.btn-editar:hover {
    background: #e06900;
}

.form-excluir {
    flex: 1;
}

.btn-excluir {
    width: 100%;
    background: #dc3545;
    color: white;
    border: none;
    padding: 9px;
    border-radius: 20px;
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
    transition: .3s;
}

.btn-excluir:hover {
    background: #bd2130;
}

/* =========================
   PARABÉNS
========================= */
.parabens {
    display: flex;
    justify-content: center;
    margin-top: 70px;
}

.caixa {
    width: 700px;
    background: rgba(255, 255, 255, .12);
    border: 2px solid rgba(255, 255, 255, .25);
    backdrop-filter: blur(8px);
    padding: 45px;
    border-radius: 25px;
    text-align: center;
    box-shadow: 0 12px 25px rgba(0, 0, 0, .25);
}

.icone {
    width: 80px;
    height: 80px;
    background: #ff8b00;
    color: white;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 38px;
    margin: auto;
    margin-bottom: 20px;
}

.caixa h2 {
    font-size: 38px;
    margin-bottom: 20px;
}

.caixa p {
    line-height: 30px;
}

/* =========================
   FOOTER
========================= */
footer {
    margin-top: 70px;
    text-align: center;
    padding: 30px;
    background: rgba(0, 0, 0, .12);
}

/* =========================
   RESPONSIVO
========================= */
@media(max-width:1000px) {
    header {
        flex-direction: column;
        padding: 20px;
    }

    nav {
        flex-wrap: wrap;
        justify-content: center;
        margin-top: 15px;
    }

    main {
        width: 92%;
    }

    .mencoes {
        grid-template-columns: 1fr;
    }

    .caixa {
        width: 100%;
    }

    .titulo h1 {
        font-size: 42px;
    }

    .card h2 {
        font-size: 22px;
    }
}

@media(max-width:600px) {
    .formulario-container {
        padding: 25px 20px;
    }

    .botoes-formulario,
    .acoes-professor {
        flex-direction: column;
    }

    .titulo h1 {
        font-size: 34px;
    }
}
</style>

<body>

<header>
    <div class="logo">
        <img src="{{ asset('img/logo.png') }}" alt="Beth Cientista">
        <div>
            <h2>BETH CIENTISTA</h2>
            <p>Divulgação Científica</p>
        </div>
    </div>

    <nav>
        <a href="#">Início</a>
        <a href="#">Sobre Nós</a>
        <a href="#">Galeria</a>
        <a href="#">Biblioteca</a>
        <a class="active" href="#">Menções honrosas</a>
        <a href="#">Minha Area</a>
        <a href="#">Sair</a>
    </nav>
</header>

<main>

<section class="titulo">
    <h1>MENÇÕES HONROSAS</h1>
    <p>Celebrando as conquistas e realizações dos nossos Clubistas!</p>
</section>

<!-- BOTÃO PARA PROFESSOR -->
<section class="area-adicionar">
    <button type="button" class="btn-adicionar" onclick="abrirFormulario()">
        <i class="bi bi-plus-circle-fill"></i> Adicionar Nova Menção
    </button>
</section>

<!-- FORMULÁRIO COM ENVIO PARA O LARAVEL -->
<section class="formulario-container {{ session('sucesso') || $errors->any() ? 'aberto' : '' }}" id="formularioContainer">
    <h2>Adicionar Nova Menção</h2>

    @if(session('sucesso'))
        <div class="mensagem-sucesso">
            {{ session('sucesso') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mensagem-erro">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mencao.store') }}" method="POST" id="formMencao">
        @csrf

        <div class="campo">
            <label for="tituloMencao">Título da conquista</label>
            <input type="text" name="titulo" id="tituloMencao" value="{{ old('titulo') }}" placeholder="Ex: Medalha de Ouro na Olimpíada" required>
        </div>

        <div class="campo">
            <label for="nomeAluno">Nome do Clubista</label>
            <input type="text" name="autor" id="nomeAluno" value="{{ old('autor') }}" placeholder="Digite o nome do aluno" required>
        </div>

        <div class="campo">
            <label for="dataMencao">Data de reconhecimento</label>
            <input type="date" name="data_reconhecimento" id="dataMencao" value="{{ old('data_reconhecimento') }}" required>
        </div>

        <div class="campo">
            <label for="iconeMencao">Tipo de conquista</label>
            <select name="icone" id="iconeMencao">
                <option value="bi-trophy-fill" {{ old('icone') == 'bi-trophy-fill' ? 'selected' : '' }}>Troféu</option>
                <option value="bi-award-fill" {{ old('icone') == 'bi-award-fill' ? 'selected' : '' }}>Medalha / Prêmio</option>
                <option value="bi-star-fill" {{ old('icone') == 'bi-star-fill' ? 'selected' : '' }}>Destaque</option>
                <option value="bi-lightbulb-fill" {{ old('icone') == 'bi-lightbulb-fill' ? 'selected' : '' }}>Projeto Científico</option>
                <option value="bi-person-fill-check" {{ old('icone') == 'bi-person-fill-check' ? 'selected' : '' }}>Reconhecimento</option>
            </select>
        </div>

        <div class="campo">
            <label for="descricaoMencao">Descrição</label>
            <textarea name="descricao" id="descricaoMencao" placeholder="Descreva a conquista do Clubista..." required>{{ old('descricao') }}</textarea>
        </div>

        <div class="botoes-formulario">
            <button type="button" class="btn-cancelar" onclick="fecharFormulario()">Cancelar</button>
            <button type="submit" class="btn-salvar">
                <i class="bi bi-check-circle-fill"></i> Salvar Menção
            </button>
        </div>
    </form>
</section>

<!-- LISTA DE MENÇÕES BANCO DE DADOS -->
<section class="mencoes" id="listaMencoes">
    @forelse($mencoes as $mencao)
        <div class="card">
            <div>
                <div class="topo">
                    <i class="bi {{ $mencao->icone ?? 'bi-trophy-fill' }}"></i>
                    <span>{{ \Carbon\Carbon::parse($mencao->data_reconhecimento)->format('d/m/Y') }}</span>
                </div>
                <h2>{{ $mencao->titulo }}</h2>
                <h4>{{ $mencao->autor }}</h4>
                <p>{{ $mencao->descricao }}</p>
            </div>

            <!-- AÇÕES EXCLUSIVAS DO PROFESSOR (EDITAR E EXCLUIR) -->
            <div class="acoes-professor">
                <a href="{{ route('mencao.edit', $mencao->id) }}" class="btn-editar">
                    <i class="bi bi-pencil-square"></i> Editar
                </a>

                <form action="{{ route('mencao.destroy', $mencao->id) }}" method="POST" class="form-excluir" onsubmit="return confirm('Tem certeza que deseja excluir esta menção? Ela deixará de aparecer para os alunos.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-excluir">
                        <i class="bi bi-trash-fill"></i> Excluir
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="card" style="grid-column: 1 / -1; text-align: center;">
            <h2>Nenhuma menção honrosa cadastrada ainda.</h2>
        </div>
    @endforelse
</section>

<section class="parabens">
    <div class="caixa">
        <div class="icone">
            <i class="bi bi-trophy-fill"></i>
        </div>
        <h2>CONTINUE BRILHANDO!</h2>
        <p>
            Cada conquista é resultado de dedicação, curiosidade e paixão pela ciência.
            <br><br>
            Parabéns a todos os Clubistas!
        </p>
    </div>
</section>

</main>

<footer>
    <p>© 2026 Beth Cientista</p>
</footer>

<script>
function abrirFormulario() {
    const formulario = document.getElementById("formularioContainer");
    formulario.classList.add("aberto");
    formulario.scrollIntoView({ behavior: "smooth", block: "start" });
}

function fecharFormulario() {
    const formulario = document.getElementById("formularioContainer");
    formulario.classList.remove("aberto");
    document.getElementById("formMencao").reset();
}
</script>

</body>
</html>
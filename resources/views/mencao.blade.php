<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menções Honrosas | Beth Cientista</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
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
        }

        .logo h2 {
            font-size: 28px;
            font-weight: 800;
        }

        .logo p {
            font-size: 13px;
        }

        nav {
            display: flex;
            gap: 10px;
        }

        nav a {
            border: none;
            background: white;
            color: #ff7300;
            padding: 10px 18px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            transition: .3s;
        }

        nav a:hover {
            transform: translateY(-3px);
            background: #ffe5cb;
        }

        nav a.active {
            background: #ffd343;
            color: #222;
        }

        main {
            width: 85%;
            margin: auto;
            padding: 50px 0;
        }

        .titulo {
            text-align: center;
            margin-bottom: 40px;
        }

        .titulo h1 {
            font-size: 55px;
            font-weight: 800;
        }

        .titulo p {
            margin-top: 10px;
            font-size: 20px;
        }

        /* Estilização do Formulário de Cadastro */
        .area-cadastro {
            background: #ffffff;
            color: #222222;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 12px 25px rgba(0, 0, 0, .25);
            margin-bottom: 50px;
        }

        .area-cadastro h2 {
            color: #6f0ea7;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .mensagem-sucesso {
            background: #28a745;
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .campo-grupo {
            margin-bottom: 15px;
        }

        .campo-grupo label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #444;
        }

        .campo-grupo input,
        .campo-grupo textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: .3s;
        }

        .campo-grupo input:focus,
        .campo-grupo textarea:focus {
            border-color: #ff7700;
        }

        .btn-cadastrar {
            background: #ff7700;
            color: #ffffff;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: .3s;
        }

        .btn-cadastrar:hover {
            background: #e06800;
            transform: translateY(-2px);
        }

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

        footer {
            margin-top: 70px;
            text-align: center;
            padding: 30px;
            background: rgba(0, 0, 0, .12);
        }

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
    </style>
</head>

<body>

    <header>
        <div class="logo">
            <img src="{{ asset('img/logo.png') }}" alt="Logo Beth Cientista">
            <div>
                <h2>BETH CIENTISTA</h2>
                <p>Divulgação Científica</p>
            </div>
        </div>

        <nav>
            <a href="{{ route('inicio') }}">Início</a>
            <a href="{{ route('sobre') }}">Sobre Nós</a>
            <a href="{{ route('galeria') }}">Galeria</a>
            <a href="{{ route('biblioteca') }}">Biblioteca</a>
            <a class="active" href="{{ route('mencao') }}">Menções honrosas</a>
            <a href="{{ route('escolha') }}">Faça Parte</a>
            <a href="{{ route('entrar') }}">Entrar</a>
        </nav>
    </header>

    <main>
        <section class="titulo">
            <h1>MENÇÕES HONROSAS</h1>
            <p>Celebrando as conquistas e realizações dos nossos Clubistas!</p>
        </section>

        <!-- Formulário para Cadastrar Novo Aluno -->
        <section class="area-cadastro">
            <h2>Cadastrar Menção Honrosa</h2>

            @if(session('sucesso'))
                <div class="mensagem-sucesso">
                    {{ session('sucesso') }}
                </div>
            @endif

            <form action="{{ route('mencao.store') }}" method="POST">
                @csrf
                <div class="campo-grupo">
                    <label for="titulo">Título do Reconhecimento / Prêmio:</label>
                    <input type="text" id="titulo" name="titulo" placeholder="Ex: Medalha de Ouro na Olimpíada de Física" required>
                </div>

                <div class="campo-grupo">
                    <label for="autor">Nome do Aluno:</label>
                    <input type="text" id="autor" name="autor" placeholder="Ex: Lucas Andrade" required>
                </div>

                <div class="campo-grupo">
                    <label for="data_reconhecimento">Data do Reconhecimento:</label>
                    <input type="date" id="data_reconhecimento" name="data_reconhecimento" required>
                </div>

                <div class="campo-grupo">
                    <label for="descricao">Descrição do Reconhecimento:</label>
                    <textarea id="descricao" name="descricao" rows="3" placeholder="Descreva os detalhes da conquista..." required></textarea>
                </div>

                <button type="submit" class="btn-cadastrar">Cadastrar Aluno</button>
            </form>
        </section>

        <!-- Lista de Cards das Menções Honrosas -->
        <section class="mencoes">
            @forelse($mencoes as $mencao)
                <div class="card">
                    <div class="topo">
                        <i class="bi {{ $mencao->icone }}"></i>
                        <span>
                            @if(strtotime($mencao->data_reconhecimento))
                                {{ \Carbon\Carbon::parse($mencao->data_reconhecimento)->format('d/m/Y') }}
                            @else
                                {{ $mencao->data_reconhecimento }}
                            @endif
                        </span>
                    </div>
                    <h2>{{ $mencao->titulo }}</h2>
                    <h4>{{ $mencao->autor }}</h4>
                    <p>{{ $mencao->descricao }}</p>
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
                    <br>
                    Parabéns a todos os Clubistas!
                </p>
            </div>
        </section>
    </main>

    <footer>
        <p>© 2026 Beth Cientista</p>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
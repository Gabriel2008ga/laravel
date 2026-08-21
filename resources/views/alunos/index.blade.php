@if(session('sucesso'))
    <div style="background-color: #d1fae5; color: #065f46; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
        {{ session('sucesso') }}
    </div>
@endif
<div style="margin-top: 15px;">
    {{ $alunos->links() }}
</div>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Alunos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        /* Alerta de Sucesso */
        .alert-sucesso {
            background-color: #d1fae5;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: bold;
            font-size: 14px;
        }

        /* Barra Superior (Busca + Botão) */
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
        }

        .input-busca {
            padding: 10px 16px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            width: 300px;
            font-size: 14px;
            outline: none;
            background-color: #fff;
        }

        .btn-adicionar {
            background: #000;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Tabela */
        .tabela-container {
            background: #fff;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 12px 16px;
            font-size: 13px;
            color: #6b7280;
            font-weight: 600;
            border-bottom: 1px solid #e5e7eb;
        }

        td {
            padding: 16px;
            font-size: 14px;
            color: #111827;
            border-bottom: 1px solid #f3f4f6;
        }

        .badge-nivel {
            background-color: #1d4ed8;
            color: #fff;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        .badge-monitor {
            background-color: #059669;
        }

        .btn-acao {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 6px 10px;
            cursor: pointer;
            margin-left: 4px;
        }

        /* Modais */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-card {
            background: #fff;
            width: 100%;
            max-width: 450px;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-fechar {
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            color: #9ca3af;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 13px;
            color: #374151;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid transparent;
            border-radius: 12px;
            background-color: #f8fafc;
            box-sizing: border-box;
            font-size: 14px;
        }

        .form-control:focus {
            outline: none;
            background-color: #fff;
            border-color: #d1d5db;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 28px;
        }

        .btn-cancelar {
            background: #fff;
            border: 1px solid #d1d5db;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 13px;
            color: #374151;
        }

        .btn-salvar {
            background: #000;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 13px;
        }

        .paginacao {
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <div class="container">

        @if(session('sucesso'))
            <div class="alert-sucesso">
                {{ session('sucesso') }}
            </div>
        @endif

        <div class="header-container">
            <form action="{{ route('alunos.index') }}" method="GET">
                <input type="text" name="busca" class="input-busca" placeholder="Buscar por nome ou e-mail..." value="{{ request('busca') }}">
            </form>

            <button type="button" onclick="abrirModalCriar()" class="btn-adicionar">
                <span>+</span> Adicionar Aluno
            </button>
        </div>

        <div class="tabela-container">
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Nível de Acesso</th>
                        <th>Data de Cadastro</th>
                        <th style="text-align: right;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alunos as $aluno)
                        <tr>
                            <td>{{ $aluno->nome }}</td>
                            <td>{{ $aluno->email }}</td>
                            <td>
                                <span class="badge-nivel {{ $aluno->nivel_acesso === 'Monitor' ? 'badge-monitor' : '' }}">
                                    {{ $aluno->nivel_acesso }}
                                </span>
                            </td>
                            <td>{{ $aluno->created_at->format('d/m/Y') }}</td>
                            <td style="text-align: right;">
                                <button type="button" class="btn-acao" 
                                    onclick="abrirModalEditar({{ $aluno->id }}, '{{ addslashes($aluno->nome) }}', '{{ $aluno->email }}', '{{ $aluno->nivel_acesso }}')">
                                    ✏️
                                </button>

                                <form action="{{ route('alunos.destroy', $aluno->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-acao" onclick="return confirm('Deseja excluir este aluno?')">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #9ca3af; padding: 30px;">
                                Nenhum aluno encontrado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="paginacao">
                {{ $alunos->links() }}
            </div>
        </div>

    </div>

    <!-- MODAL ADICIONAR -->
    <div id="modalCriar" class="modal-overlay" style="display: none;">
        <div class="modal-card">
            <div class="modal-header">
                <h2>ADICIONAR NOVO ALUNO</h2>
                <button type="button" class="btn-fechar" onclick="fecharModalCriar()">✕</button>
            </div>

            <form action="{{ route('alunos.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" class="form-control" placeholder="Nome completo do aluno" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="email@exemplo.com" required>
                </div>

                <div class="form-group">
                    <label for="nivel_acesso">Nível de Acesso</label>
                    <select id="nivel_acesso" name="nivel_acesso" class="form-control" required>
                        <option value="Clubista" selected>Clubista</option>
                        <option value="Monitor">Monitor</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancelar" onclick="fecharModalCriar()">Cancelar</button>
                    <button type="submit" class="btn-salvar">Adicionar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDITAR -->
    <div id="modalEditar" class="modal-overlay" style="display: none;">
        <div class="modal-card">
            <div class="modal-header">
                <h2>EDITAR ALUNO</h2>
                <button type="button" class="btn-fechar" onclick="fecharModalEditar()">✕</button>
            </div>

            <form id="formEditar" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="edit_nome">Nome</label>
                    <input type="text" id="edit_nome" name="nome" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="edit_email">Email</label>
                    <input type="email" id="edit_email" name="email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="edit_nivel_acesso">Nível de Acesso</label>
                    <select id="edit_nivel_acesso" name="nivel_acesso" class="form-control" required>
                        <option value="Clubista">Clubista</option>
                        <option value="Monitor">Monitor</option>
                    </select>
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

        function abrirModalEditar(id, nome, email, nivelAcesso) {
            document.getElementById('formEditar').action = `/alunos/${id}`;
            document.getElementById('edit_nome').value = nome;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_nivel_acesso').value = nivelAcesso;

            document.getElementById('modalEditar').style.display = 'flex';
        }

        function fecharModalEditar() {
            document.getElementById('modalEditar').style.display = 'none';
        }

        window.onclick = function(event) {
            const modalCriar = document.getElementById('modalCriar');
            const modalEditar = document.getElementById('modalEditar');
            if (event.target === modalCriar) fecharModalCriar();
            if (event.target === modalEditar) fecharModalEditar();
        }
    </script>
</body>
</html>
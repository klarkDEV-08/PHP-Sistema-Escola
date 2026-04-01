<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
            margin: 0;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 25px;
            font-size: 2rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Estilos da Tabela */
        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 800px;
            background-color: #ffffff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden; /* Garante que os cantos arredondados funcionem com o cabeçalho */
        }

        /* Cabeçalho da Tabela */
        thead {
            background-color: #3498db;
            color: #ffffff;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* Células e Linhas */
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #dddddd;
            color: #555;
        }

        /* Efeito de Zebrado (linhas pares com cor diferente) */
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Efeito Hover (passar o mouse) */
        tbody tr:hover {
            background-color: #e8f4f8;
            transition: background-color 0.3s ease;
        }

        /* Remove a borda da última linha */
        tbody tr:last-of-type td {
            border-bottom: none;
        }

        /* Estilo para quando não há alunos */
        .empty-message {
            text-align: center;
            font-style: italic;
            color: #888;
            padding: 20px;
        }
    </style>
    <h1>Alunos Matriculados</h1>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome do Aluno</th>
                <th>Turma</th>
            </tr>
        </thead>
        <tbody>
            <?php if (isset($alunos) && is_array($alunos)): ?>
                <?php foreach ($alunos as $aluno): ?>
                <tr>
                    <td><?= htmlspecialchars($aluno['id'] ?? '') ?></td>
                    <td><?= htmlspecialchars($aluno['nome'] ?? '') ?></td>
                    <td><?= htmlspecialchars($aluno['turma'] ?? '') ?></td>
                </tr>
                <?php endforeach ?>
            <?php else: ?>
                <tr><td colspan="3">Nenhum aluno encontrado</td></tr>
            <?php endif ?>
        </tbody>
    </table>
</body>
</html>
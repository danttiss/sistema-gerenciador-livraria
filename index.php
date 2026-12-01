
<?php
require_once "config/conexao.php";

// Total de livros cadastrados
$stmt = $pdo->query("SELECT COUNT(*) FROM livros");
$totalLivros = $stmt->fetchColumn();

// Valor total do acervo
$stmt = $pdo->query("SELECT SUM(preco * quantidade) FROM livros");
$valorAcervo = $stmt->fetchColumn() ?? 0;

// Quantidade total em estoque
$stmt = $pdo->query("SELECT SUM(quantidade) FROM livros");
$totalEstoque = $stmt->fetchColumn() ?? 0;

// Listagem dos livros
$stmt = $pdo->query("SELECT * FROM livros ORDER BY id DESC");
$livros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acervo Literário | Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="layout">

    <aside class="sidebar">
        <h2>📚 Acervo Literário</h2>

        <a href="index.php" class="active">Dashboard</a>
        <a href="acervo.php">Acervo de Livros</a>
        <a href="cadastro.php">Cadastrar Livro</a>
    </aside>

    <main>

        <header>
            <div>
                <h1>Dashboard</h1>
                <p>Visão geral do acervo da livraria</p>
            </div>

            <a href="cadastro.php" class="btn">
                + Novo Livro
            </a>
        </header>

        <section class="cards">

            <div class="card">
                <p>Livros cadastrados</p>
                <h2><?= $totalLivros ?></h2>
            </div>

            <div class="card">
                <p>Livros em estoque</p>
                <h2><?= $totalEstoque ?></h2>
            </div>

            <div class="card">
                <p>Valor total do acervo</p>
                <h2>
                    R$ <?= number_format($valorAcervo, 2, ',', '.') ?>
                </h2>
            </div>

        </section>

        <section class="table-box">

            <h2>Acervo de livros</h2>

            <table>

                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Editora</th>
                        <th>Estoque</th>
                        <th>Preço</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($livros) > 0): ?>

                    <?php foreach ($livros as $livro): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($livro['titulo']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($livro['autor']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($livro['editora'] ?? '') ?>
                            </td>

                            <td>
                                <?= $livro['quantidade'] ?>
                            </td>

                            <td>
                                R$ <?= number_format(
                                    $livro['preco'],
                                    2,
                                    ',',
                                    '.'
                                ) ?>
                            </td>

                            <td>
                                <a href="editar.php?id=<?= $livro['id'] ?>">
                                    Editar
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">
                            Nenhum livro cadastrado ainda.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </section>

    </main>

</div>

</body>
</html>

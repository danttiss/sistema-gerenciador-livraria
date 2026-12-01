
<?php
require_once "config/conexao.php";

$stmt = $pdo->query("SELECT * FROM livros ORDER BY id DESC");
$livros = $stmt->fetchAll(PDO::FETCH_ASSOC);

$busca = $_GET['busca'] ?? '';

if ($busca !== '') {
    $stmt = $pdo->prepare(
        "SELECT * FROM livros WHERE titulo LIKE ? ORDER BY id DESC"
    );
    $stmt->execute(["%$busca%"]);
    $livros = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acervo de Livros</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="layout">

    <aside class="sidebar">
        <h2>📚 Acervo Literário</h2>
        <a href="index.php">Dashboard</a>
        <a href="acervo.php" class="active">Acervo de Livros</a>
        <a href="cadastrar.php">Cadastrar Livro</a>
    </aside>

    <main>
        <header>
            <h1>Acervo de Livros</h1>
            <p>Consulte todos os livros cadastrados.</p>
        </header>

        <form method="GET">
            <input type="text" id="campoBusca" name="busca"
    placeholder="Pesquisar pelo título..."
    value="<?= htmlspecialchars($busca) ?>">
                placeholder="Pesquisar pelo título..."
                value="<?= htmlspecialchars($busca) ?>">
            <button type="submit">Pesquisar</button>
        </form>

        <section class="card">
            <h2>Livros cadastrados</h2>

            <table>
                <tr>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Editora</th>
                    <th>Estoque</th>
                    <th>Preço</th>
                    <th>Ano</th>
                    <th>Ações</th>
                    
                </tr>
                <tbody id="resultadoLivros">

                <?php foreach ($livros as $livro): ?>
                <tr>
                    <td><?= htmlspecialchars($livro['titulo']) ?></td>
                    <td><?= htmlspecialchars($livro['autor']) ?></td>
                    <td><?= htmlspecialchars($livro['editora']) ?></td>
                    <td><?= $livro['quantidade'] ?></td>
                    <td>R$ <?= number_format($livro['preco'], 2, ',', '.') ?></td>
                    <td><?= $livro['ano_publicacao'] ?></td>
                   <td>
    <a href="editar.php?id=<?= $livro['id'] ?>">Editar</a>

    <form method="POST" action="excluir.php"
          onsubmit="return confirm('Tem certeza que deseja excluir este livro?');"
          style="display:inline;">

        <input type="hidden" name="id" value="<?= $livro['id'] ?>">

        <button type="submit">Excluir</button>
    </form>
</td>
                </tr>
                <?php endforeach; ?>
                </tbody>

            </table>

            <?php if (count($livros) === 0): ?>
                <p>Nenhum livro encontrado.</p>
            <?php endif; ?>
        </section>
    </main>

</div>

</body>
</html>

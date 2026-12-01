
<?php
require_once "config/conexao.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: acervo.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM livros WHERE id = ?");
$stmt->execute([$id]);
$livro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    die("Livro não encontrado.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titulo = trim($_POST["titulo"]);
    $autor = trim($_POST["autor"]);
    $editora = trim($_POST["editora"]);
    $isbn = trim($_POST["isbn"]);
    $ano = $_POST["ano_publicacao"] ?: null;
    $preco = $_POST["preco"];
    $quantidade = $_POST["quantidade"];

    $stmt = $pdo->prepare(
        "UPDATE livros SET
        titulo = ?, autor = ?, editora = ?, isbn = ?,
        ano_publicacao = ?, preco = ?, quantidade = ?
        WHERE id = ?"
    );

    $stmt->execute([
        $titulo,
        $autor,
        $editora,
        $isbn,
        $ano,
        $preco,
        $quantidade,
        $id
    ]);

    header("Location: acervo.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Livro</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="layout">

    <aside class="sidebar">
        <h2>📚 Acervo Literário</h2>
        <a href="index.php">Dashboard</a>
        <a href="acervo.php">Acervo de Livros</a>
        <a href="cadastrar.php">Cadastrar Livro</a>
    </aside>

    <main>
        <header>
            <h1>Editar Livro</h1>
            <p>Altere as informações do livro cadastrado.</p>
        </header>

        <section class="card">

            <form method="POST">

                <label>Título</label>
                <input type="text" name="titulo" required
                    value="<?= htmlspecialchars($livro['titulo']) ?>">

                <label>Autor</label>
                <input type="text" name="autor" required
                    value="<?= htmlspecialchars($livro['autor']) ?>">

                <label>Editora</label>
                <input type="text" name="editora"
                    value="<?= htmlspecialchars($livro['editora'] ?? '') ?>">

                <label>ISBN</label>
                <input type="text" name="isbn"
                    value="<?= htmlspecialchars($livro['isbn'] ?? '') ?>">

                <label>Ano de publicação</label>
                <input type="number" name="ano_publicacao"
                    value="<?= htmlspecialchars((string)($livro['ano_publicacao'] ?? '')) ?>">

                <label>Preço</label>
                <input type="number" name="preco" step="0.01" min="0" required
                    value="<?= htmlspecialchars($livro['preco']) ?>">

                <label>Quantidade</label>
                <input type="number" name="quantidade" min="0" required
                    value="<?= htmlspecialchars($livro['quantidade']) ?>">

                <button type="submit">Salvar Alterações</button>

                <a href="acervo.php">Cancelar</a>

            </form>

        </section>
    </main>

</div>

</body>
</html>

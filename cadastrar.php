
<?php
require_once "config/conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titulo = trim($_POST["titulo"]);
    $autor = trim($_POST["autor"]);
    $editora = trim($_POST["editora"]);
    $isbn = trim($_POST["isbn"]);
    $ano = $_POST["ano"];
    $preco = $_POST["preco"];
    $quantidade = $_POST["quantidade"];

    if ($titulo === "" || $autor === "" || $preco === "") {
        $erro = "Preencha os campos obrigatórios.";
    } else {
        try {
            $sql = "INSERT INTO livros
            (titulo, autor, editora, isbn, ano_publicacao, preco, quantidade)
            VALUES
            (:titulo, :autor, :editora, :isbn, :ano, :preco, :quantidade)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":titulo" => $titulo,
                ":autor" => $autor,
                ":editora" => $editora,
                ":isbn" => $isbn,
                ":ano" => $ano ?: null,
                ":preco" => $preco,
                ":quantidade" => $quantidade
            ]);

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            $erro = "Erro ao cadastrar o livro.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Livro</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="layout">

    <aside class="sidebar">
        <h2>📚 Livraria</h2>
        <a href="index.php">🏠 Dashboard</a>
        <a href="index.php">📖 Acervo</a>
        <a href="cadastrar.php" class="active">➕ Cadastrar Livro</a>
    </aside>

    <main>

        <header>
            <div>
                <h1>Cadastrar Livro</h1>
                <p>Adicione um novo livro ao acervo.</p>
            </div>
        </header>

        <section class="table-box">

            <?php if ($erro): ?>
                <p style="color:red; margin-bottom:15px;">
                    <?= htmlspecialchars($erro) ?>
                </p>
            <?php endif; ?>

            <form method="POST">

                <label>Título *</label>
                <input type="text" name="titulo" required>

                <label>Autor *</label>
                <input type="text" name="autor" required>

                <label>Editora</label>
                <input type="text" name="editora">

                <label>ISBN</label>
                <input type="text" name="isbn">

                <label>Ano de publicação</label>
                <input type="number" name="ano" min="1000" max="2100">

                <label>Preço (R$) *</label>
                <input type="number" name="preco" step="0.01" min="0" required>

                <label>Quantidade em estoque</label>
                <input type="number" name="quantidade" min="0" value="0" required>

                <br><br>

                <button type="submit" style="background:#2563eb; color:white; padding:13px 25px; border:0; border-radius:8px; cursor:pointer;">
                    Salvar Livro
                </button>

                <a href="index.php" style="margin-left:15px; color:#64748b;">
                    Cancelar
                </a>

            </form>

        </section>

    </main>

</div>

</body>
</html>


<?php
require_once "config/conexao.php";

$busca = $_GET['busca'] ?? '';

$stmt = $pdo->prepare(
    "SELECT * FROM livros
     WHERE titulo LIKE ?
     ORDER BY id DESC"
);

$stmt->execute(["%$busca%"]);
$livros = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($livros) > 0):

    foreach ($livros as $livro):
?>

<tr>
    <td><?= htmlspecialchars($livro['titulo']) ?></td>
    <td><?= htmlspecialchars($livro['autor']) ?></td>
    <td><?= htmlspecialchars($livro['editora'] ?? '') ?></td>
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

<?php
    endforeach;

else:
?>

<tr>
    <td colspan="7">Nenhum livro encontrado.</td>
</tr>

<?php endif; ?>

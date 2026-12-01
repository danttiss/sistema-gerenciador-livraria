
<?php
require_once "config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: acervo.php");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: acervo.php");
    exit;
}

$stmt = $pdo->prepare("DELETE FROM livros WHERE id = ?");
$stmt->execute([$id]);

header("Location: acervo.php");
exit;

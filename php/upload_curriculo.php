<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    die("Acesso negado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['curriculo'])) {
    $nome = $_FILES['curriculo']['name'];
    $temp = $_FILES['curriculo']['tmp_name'];
    $destino = 'uploads/' . $nome;

    move_uploaded_file($temp, $destino);

    $stmt = $conexao->prepare("INSERT INTO curriculos (usuario_id, arquivo_nome) VALUES (?, ?)");
    $stmt->bind_param("is", $_SESSION['usuario_id'], $nome);
    $stmt->execute();

    echo "Currículo enviado com sucesso!";
}
?>
<div>
  <form action="curriculo.php" method="post" enctype="multipart/form-data">
  <input type="file" name="curriculo" required>
  <button type="submit">Enviar Currículo</button>
</form>

</div>


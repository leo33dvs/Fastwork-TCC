<?php
require_once 'conexao.php';
session_start();

$mensagem = "";

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES['arquivo'])) {
    $arquivo = $_FILES['arquivo'];
    $nomeArquivo = basename($arquivo['name']);
    $destino = '../uploads/' . $nomeArquivo;

    if (move_uploaded_file($arquivo['tmp_name'], $destino)) {
        $stmt = $pdo->prepare("INSERT INTO curriculos (usuario_id, arquivo_nome) VALUES (:usuario_id, :arquivo_nome)");
        $stmt->execute([
            ':usuario_id' => $_SESSION['usuario_id'],
            ':arquivo_nome' => $nomeArquivo
        ]);
        $mensagem = "Currículo enviado com sucesso!";
    } else {
        $mensagem = "Erro ao enviar o arquivo.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>FastWork - Enviar Currículo</title>
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body>
  <header>
    <h1><img src="img/logo.png" alt="logo" class="logo">FastWork</h1>
    <nav>
      <a href="../index.php">Início</a>
      <a href="painel.php">Painel</a>
      <a href="logout.php">Sair</a>
    </nav>
  </header>

  <main>
    <div class="curriculo">
      <form method="POST" enctype="multipart/form-data">
      <h2>Envie seu Currículo</h2>
      <?php if ($mensagem): ?>
        <p style="color:green;"><?= htmlspecialchars($mensagem) ?></p>
      <?php endif; ?>
      <input type="file" name="arquivo" required>
      <button type="submit">Enviar</button>
    </form></div>
    
  </main>

  <script src=".../js/script.js"></script>
</body>
</html>

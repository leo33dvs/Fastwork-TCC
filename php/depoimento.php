<?php
require_once 'conexao.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'] ?? '';
    $mensagemTexto = $_POST['mensagem'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO depoimentos (nome, mensagem) VALUES (:nome, :mensagem)");
    $stmt->execute([
        ':nome' => $nome,
        ':mensagem' => $mensagemTexto
    ]);

    $mensagem = "Depoimento enviado e aguardando aprovação!";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>FastWork - Depoimentos</title>
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body>
  <header>
    <h1><img src="img/logo.png" alt="logo" class="logo">FastWork</h1>
    <nav>
      <a href="../index.php">Início</a>
      <a href="login.php">Entrar</a>
      <a href="cadastro.php">Cadastrar</a>
    </nav>
  </header>

  <main>
    <div>
      <form method="POST">
      <h2>Deixe seu Depoimento</h2>
      <?php if ($mensagem): ?>
        <p style="color:green;"><?= htmlspecialchars($mensagem) ?></p>
      <?php endif; ?>
      <input type="text" name="nome" placeholder="Seu nome" required>
      <textarea name="mensagem" placeholder="Seu depoimento" rows="5" required></textarea>
      <button type="submit">Enviar</button>
    </form>
    </div>
    
  </main>

  <script src=".../js/script.js"></script>
</body>
</html>



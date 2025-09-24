<?php
require_once 'conexao.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $mensagemTexto = $_POST['mensagem'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO contatos (nome, email, mensagem) VALUES (:nome, :email, :mensagem)");
    $stmt->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':mensagem' => $mensagemTexto
    ]);

    $mensagem = "Mensagem enviada com sucesso!";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>FastWork - Contato</title>
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body>
  <header>
    
    <h1><img src="../img/logo.png" alt="logo" class="logo">FastWork</h1>
    <nav class="menu">
      <a href="../index.php">Início</a>
      <a href="login.php">Entrar</a>
      <a href="cadastro.php">Cadastrar</a>
    </nav>
  </header>

  <main>
    <div>
      <form method="POST">
      <h2>Fale Conosco</h2>
      <?php if ($mensagem): ?>
        <p style="color:green;"><?= htmlspecialchars($mensagem) ?></p>
      <?php endif; ?>
      <input type="text" name="nome" placeholder="Seu nome" required>
      <input type="email" name="email" placeholder="Seu e-mail" required>
      <textarea name="mensagem" placeholder="Sua mensagem" rows="5" required></textarea>
      <button type="submit">Enviar</button>
      </form>
    </div>
    
  </main>

  <script src=".../js/script.js"></script>
</body>
</html>



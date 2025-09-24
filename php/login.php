


<?php
session_start();
require_once 'conexao.php';

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cpf = $_POST['cpf'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE cpf = :cpf LIMIT 1");
    $stmt->execute([':cpf' => $cpf]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_tipo'] = $usuario['tipo'];
        header("Location: painel.php");//redireciona para onde quizer 
        exit;
    } else {
        $erro = "cpf ou senha inválidos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>FastWork - Login</title>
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
      <h2>Entrar</h2>
      <?php if ($erro): ?>
        <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
      <?php endif; ?>
      <input type="text" name="cpf" placeholder="digite seu cpf" required />
      <input type="password" name="senha" placeholder="digite sua senha " required />
      <button type="submit">Entrar</button>
    </form>
    </div>
    
  </main>
  <script src=".../js/script.js"></script>
  <?php include 'footer.php'; ?>
</body>
</html>

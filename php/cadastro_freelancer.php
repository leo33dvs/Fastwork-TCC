<?php
require_once 'conexao.php';

$mensagem = "";
$tipo = $_GET['tipo'] ?? 'freelancer';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome  = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $cpf = $_POST['cpf'] ?? '';
    $senha = password_hash($_POST['senha'] ?? '', PASSWORD_DEFAULT);
    $tipo  = $_POST['tipo'] ?? 'freelancer';

    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, cpf, senha, tipo) VALUES (:nome, :email, :cpf, :senha, :tipo)");

    try {
        $stmt->execute([
            ':nome'  => $nome,
            ':email' => $email,
            ':senha' => $senha,
            ':tipo'  => $tipo,
            ':cpf' => $cpf
        ]);
        $mensagem = "Cadastro realizado com sucesso!";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $mensagem = "E-mail já cadastrado.";
        } else {
            $mensagem = "Erro ao cadastrar: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>FastWork - Cadastro</title>
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body>
  <header>
    <h1><img src="../img/logo.png" alt="logo" class="logo">FastWork</h1>
    <nav class="menu">
      <a href="../index.php">Início</a>
      <a href="login.php">Entrar</a>
    </nav>
  </header>

  <div class="form-container">
  <h2>Faça seu cadastro</h2>
  <form action="cadastro_freelancer.php" method="POST">
    <label for="nome">Nome</label>
    <input type="text" id="nome" name="nome" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>

    <label for="cpf">CPF:</label><br>
    <input type="text" id="cpf" name="cpf" maxlength="14" oninput="aplicarMascaraCPF(this)" required>

    <label for="senha">Senha</label>
    <input type="password" id="senha" name="senha" required>

    <button type="submit">Cadastrar</button>
  </form>
  <div class="form-message"></div>
</div>

  <script src="..../js/script.js"></script>
  <script>
    document.querySelector("form").addEventListener("submit", function(e) {
      const senha = document.querySelector('input[name="senha"]').value;

      const inputCPF = document.querySelector("input[name='cpf']");
      // Remove máscara do cpf antes de enviar 
      inputCPF.value = inputCPF.value.replace(/\D/g "");

      //valida senha 
      if (senha.length < 6) {
        alert("A senha deve ter no mínimo 6 caracteres.");
        e.preventDefault();
      }
      //valida cpf
       if (!validarCPF(inputCPF.value)) {
        alert("CPF inválido");
        e.preventDefault();
      }
    });

     

    // Máscara para CPF
    function aplicarMascaraCPF(input) {
      let value = input.value.replace(/\D/g, ''); // Remove tudo que não for número
      value = value.replace(/(\d{3})(\d)/, '$1.$2');
      value = value.replace(/(\d{3})(\d)/, '$1.$2');
      value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
      input.value = value;
    }

    // Função para validar CPF
    function validarCPF(cpf) {
      cpf = cpf.replace(/[^\d]+/g, '');
      if (cpf === '' || cpf.length !== 11 || /^(\d)\1{10}$/.test(cpf)) return false;

      let soma = 0, resto;

      for (let i = 1; i <= 9; i++) soma += parseInt(cpf[i - 1]) * (11 - i);
      resto = (soma * 10) % 11;
      if (resto === 10 || resto === 11) resto = 0;
      if (resto !== parseInt(cpf[9])) return false;

      soma = 0;
      for (let i = 1; i <= 10; i++) soma += parseInt(cpf[i - 1]) * (12 - i);
      resto = (soma * 10) % 11;
      if (resto === 10 || resto === 11) resto = 0;
      if (resto !== parseInt(cpf[10])) return false;

      return true;
    }

  
    // Validação ao enviar o formulário
    function validarFormulario(event) {
      const cpfInput = document.getElementById("cpf");
      const cpf = cpfInput.value;

      if (!validarCPF(cpf)) {
        alert("CPF inválido! Por favor, verifique.");
        cpfInput.focus();
        event.preventDefault(); // Impede o envio do formulário
      }
    }
  
  </script>
  <?php include 'footer.php'; ?>
</body>
</html>





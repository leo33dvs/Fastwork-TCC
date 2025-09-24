<?php
require_once 'conexao.php';

$mensagem = "";
$tipo = $_GET['tipo'] ?? 'empresa';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome  = $_POST['nome'] ?? '';
    $cnpj = $_POST['cnpj'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $endereco = $_POST['endereco'] ?? '';
    $setor = $_POST['setor'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $descricao = $_POST['descricao'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO empresas (nome, cnpj, email, telefone, endereco, setor, senha, descricao) VALUES (:nome, :cnpj, :email, :telefone, :setor, :senha, :descricao)");

    try {
        $stmt->execute([
            ':nome'  => $nome,
            ':cnpj' => $cnpj,
            ':email' => $email,
            ':telefone' => $telefone,
            ':endereco'  => $endereco,
            ':setor' => $setor,
            ':senha' => $senha,
            ':descricao' => $descricao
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
echo $mensagem;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Empresa</title>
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
    <h2>Cadastro de Empresa</h2>
    <form action="cadastro_empresa.php" method="POST">
        <label for="nome">Nome da Empresa *</label>
        <input type="text" id="nome" name="nome" required>

        <label for="cnpj">CNPJ *</label>
        <input type="text" id="cnpj" name="cnpj" placeholder="00.000.000/0000-00" required>

        <label for="email">E-mail *</label>
        <input type="email" id="email" name="email" required>

        <label for="telefone">Telefone *</label>
        <input type="tel" id="telefone" name="telefone" placeholder="(00) 0000-0000" required>

        <label for="endereco">Endereço *</label>
        <textarea id="endereco" name="endereco" rows="3" required></textarea>

        <label for="setor">Setor de Atuação *</label>
        <select id="setor" name="setor" required>
            <option value="">Selecione...</option>
            <option value="Tecnologia">Tecnologia</option>
            <option value="Comércio">Comércio</option>
            <option value="Serviços">Serviços</option>
            <option value="Indústria">Indústria</option>
            <option value="Outro">Outro</option>
        </select>

        <label for="descricao">Descrição da Empresa</label>
        
        <textarea id="descricao" name="descricao" rows="4"></textarea>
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
      if (senha.length < 6) {
        alert("A senha deve ter no mínimo 6 caracteres.");
        e.preventDefault();
      }
    });
  </script>

<?php include 'footer.php'; ?>
</body>
</html>
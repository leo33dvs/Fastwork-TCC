<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>FastWork</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <header>
    <h1><img src="img/logo.png" alt="logo" class="logo">FastWork</h1>
    <h1>Encontre o talento certo ou o trabalho ideal!</h1>
    <nav class="menu">
      <a href="php/login.php">Entrar</a>
      <a href="php/categorias.php">Categorias</a>
      <a href="php/contato.php">Contato</a>
      <a href="php/depoimento.php">Depoimentos</a>
    </nav>
    
  </header>
  <main>
    <section class="hero">
      <a href="php/cadastro_freelancer.php?tipo=freelancer" class="btn freelancer">Cadastre-se como Freelancer</a>
      <a href="php/cadastro_empresa.php?tipo=empresa" class="btn empresa">Cadastre-se como Empresa</a>
    </section>
  </main>
  <script src="js/script.js"></script>
   
  <?php include 'php/footer.php'; ?>

</body>
</html>


<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Conectar ao banco de dados
$host = 'localhost';
$dbname = 'fastwork1';
$username = 'root'; // Altere para o seu usuário do MySQL
$password = '';     // Altere para a sua senha do MySQL

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar: " . $e->getMessage());
}

// Buscar dados do usuário logado
$usuario_id = $_SESSION['usuario_id'];
$sql = "SELECT * FROM usuarios WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Se não encontrou o usuário, redireciona para login
if (!$usuario) {
    header("Location: login.php");
    exit;
}

// Buscar currículo do usuário (se existir)
$sql_curriculo = "SELECT * FROM curriculos WHERE usuario_id = ? ORDER BY data_upload DESC LIMIT 1";
$stmt_curriculo = $pdo->prepare($sql_curriculo);
$stmt_curriculo->execute([$usuario_id]);
$curriculo = $stmt_curriculo->fetch(PDO::FETCH_ASSOC);

// Definir variáveis para exibição
$foto = $usuario['foto'] ?? 'https://via.placeholder.com/150'; // Foto padrão se não existir
$nome = htmlspecialchars($usuario['nome']);
$idade = $usuario['idade'] ?? 'Não informada';
$profissao = htmlspecialchars($usuario['profissao'] ?? 'Profissão não informada');
$email = htmlspecialchars($usuario['email']);
$descricao = htmlspecialchars($usuario['descricao'] ?? 'Descrição não informada.');
$curriculo_path = $curriculo['arquivo_nome'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FastWork - Painel</title>
  <link rel="stylesheet" href="../css/style.css" />
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome (ícones) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="panel-body">
  <header class="panel-header-bg">
    <div class="container">
      <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
          <a class="navbar-brand" href="../index.php">
            <img src="../img/logo.png" alt="FastWork Logo" style="width: 30px; height: auto; margin-right: 10px;">
            FastWork
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item">
                <a class="nav-link" href="../index.php"><i class="fas fa-home"></i> Início</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="editar__perfil.php"><i class="fas fa-user-edit"></i> Editar Perfil</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Sair</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </div>
  </header>

  <main class="container panel-container py-5">
    <div class="text-center mb-4">
      <h1 class="text-white">Bem-vindo(a), <span class="text-warning"><?= $nome ?></span>!</h1>
      <p class="lead text-light">Você está logado como <strong class="text-info"><?= $_SESSION['usuario_tipo'] ?></strong></p>
    </div>
    
    <div class="row">
      <!-- Perfil (Esquerda) -->
      <div class="col-lg-4 mb-4">
        <div class="card panel-card">
          <div class="card-body text-center">
            <!-- Foto de Perfil -->
            <img src="<?= $foto ?>" alt="Foto de Perfil" class="panel-profile-pic mb-3">
            <h3 class="card-title"><?= $nome ?></h3>
            <h5 class="card-subtitle mb-3 text-muted"><?= $profissao ?></h5>
            
            <div class="d-flex justify-content-center mb-3">
              <div class="me-3">
                <i class="fas fa-envelope text-primary"></i>
                <span><?= $email ?></span>
              </div>
              <div>
                <i class="fas fa-birthday-cake text-primary"></i>
                <span><?= $idade ?> anos</span>
              </div>
            </div>
            
            <!-- Currículo em PDF -->
            <?php if ($curriculo_path): ?>
            <div class="mt-3">
              <a href="<?= $curriculo_path ?>" class="btn btn-success" target="_blank">
                <i class="fas fa-file-pdf"></i> Ver Currículo
              </a>
            </div>
            <?php else: ?>
            <div class="alert alert-warning mt-3">
              <i class="fas fa-exclamation-circle"></i> Nenhum currículo cadastrado.
            </div>
            <?php endif; ?>
            
            <!-- Botão de Editar Perfil -->
            <div class="mt-4">
              <a href="editar__perfil.php" class="btn btn-primary">
                <i class="fas fa-edit"></i> Editar Perfil
              </a>
            </div>
          </div>
        </div>
        
        <!-- Seção de Habilidades -->
        <div class="card panel-card mt-4">
          <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-star"></i> Habilidades</h5>
          </div>
          <div class="card-body">
            <div class="d-flex flex-wrap">
              <span class="badge bg-primary panel-badge-skill">PHP</span>
              <span class="badge bg-primary panel-badge-skill">JavaScript</span>
              <span class="badge bg-primary panel-badge-skill">HTML/CSS</span>
              <span class="badge bg-primary panel-badge-skill">UX Design</span>
              <span class="badge bg-primary panel-badge-skill">MySQL</span>
              <span class="badge bg-primary panel-badge-skill">React</span>
              <span class="badge bg-primary panel-badge-skill">Git</span>
            </div>
            <div class="mt-3">
              <a href="#" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-plus"></i> Adicionar Habilidade
              </a>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Conteúdo Principal (Direita) -->
      <div class="col-lg-8">
        <!-- Sobre Mim -->
        <div class="card panel-card mb-4">
          <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-user"></i> Sobre Mim</h5>
          </div>
          <div class="card-body">
            <p class="card-text"><?= $descricao ?></p>
            <textarea class="form-control d-none" rows="5" placeholder="Fale sobre sua experiência profissional..."><?= $descricao ?></textarea>
            <button class="btn btn-sm btn-outline-primary mt-2 d-none">
              <i class="fas fa-save"></i> Salvar
            </button>
          </div>
        </div>
        
        <!-- Portfólio -->
        <div class="card panel-card mb-4">
          <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-briefcase"></i> Portfólio</h5>
          </div>
          <div class="card-body">
            <div class="row">
              <!-- Projeto 1 -->
              <div class="col-md-6 mb-4">
                <div class="card h-100">
                  <img src="https://via.placeholder.com/400x200/007bff/ffffff?text=Projeto+Web" class="card-img-top" alt="Projeto Web">
                  <div class="card-body">
                    <h5 class="card-title">Site Corporativo</h5>
                    <p class="card-text">Desenvolvimento completo de site responsivo com WordPress.</p>
                    <div class="d-flex justify-content-between">
                      <span class="badge bg-info">WordPress</span>
                      <span class="badge bg-success">Concluído</span>
                    </div>
                  </div>
                </div>
              </div>
              
              <!-- Projeto 2 -->
              <div class="col-md-6 mb-4">
                <div class="card h-100">
                  <img src="https://via.placeholder.com/400x200/28a745/ffffff?text=Aplicativo+Mobile" class="card-img-top" alt="Aplicativo Mobile">
                  <div class="card-body">
                    <h5 class="card-title">App de Delivery</h5>
                    <p class="card-text">Desenvolvimento de aplicativo mobile para restaurante.</p>
                    <div class="d-flex justify-content-between">
                      <span class="badge bg-info">React Native</span>
                      <span class="badge bg-warning">Em Andamento</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="text-center mt-3">
              <a href="#" class="btn btn-outline-primary">
                <i class="fas fa-plus"></i> Adicionar Projeto
              </a>
            </div>
          </div>
        </div>
        
        <!-- Estatísticas -->
        <div class="card panel-card mb-4">
          <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-chart-line"></i> Estatísticas</h5>
          </div>
          <div class="card-body">
            <div class="row text-center">
              <div class="col-md-3 mb-3">
                <div class="card bg-light">
                  <div class="card-body">
                    <h2 class="text-primary">12</h2>
                    <p class="text-muted">Projetos</p>
                  </div>
                </div>
              </div>
              <div class="col-md-3 mb-3">
                <div class="card bg-light">
                  <div class="card-body">
                    <h2 class="text-success">9.8</h2>
                    <p class="text-muted">Avaliação</p>
                  </div>
                </div>
              </div>
              <div class="col-md-3 mb-3">
                <div class="card bg-light">
                  <div class="card-body">
                    <h2 class="text-info">95%</h2>
                    <p class="text-muted">Taxa de Sucesso</p>
                  </div>
                </div>
              </div>
              <div class="col-md-3 mb-3">
                <div class="card bg-light">
                  <div class="card-body">
                    <h2 class="text-warning">24h</h2>
                    <p class="text-muted">Tempo de Resposta</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../js/script.js"></script>
  
  <?php include 'footer.php'; ?>
</body>
</html>

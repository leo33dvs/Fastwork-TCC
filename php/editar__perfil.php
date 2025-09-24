<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Conectar ao banco de dados
$host = 'localhost';
$dbname = 'fastwork1';
$username = 'root'; 
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar: " . $e->getMessage());
}

// Buscar dados do usuário
$usuario_id = $_SESSION['usuario_id'];
$sql = "SELECT * FROM usuarios WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Buscar currículo do usuário
$sql_curriculo = "SELECT * FROM curriculos WHERE usuario_id = ? ORDER BY data_upload DESC LIMIT 1";
$stmt_curriculo = $pdo->prepare($sql_curriculo);
$stmt_curriculo->execute([$usuario_id]);
$curriculo = $stmt_curriculo->fetch(PDO::FETCH_ASSOC);

// Processar o formulário quando for enviado
$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Coletar dados do formulário
    $nome = $_POST['nome'] ?? $usuario['nome'];
    $idade = $_POST['idade'] ?? $usuario['idade'];
    $profissao = $_POST['profissao'] ?? $usuario['profissao'];
    $descricao = $_POST['descricao'] ?? $usuario['descricao'];
    
    // Atualizar dados básicos
    $sql_update = "UPDATE usuarios SET nome = ?, idade = ?, profissao = ?, descricao = ? WHERE id = ?";
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->execute([$nome, $idade, $profissao, $descricao, $usuario_id]);
    
    // Processar upload da foto
    if (!empty($_FILES['foto']['name'])) {
        // Criar pasta de uploads se não existir
        $upload_dir = '../uploads/fotos/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $foto_nome = 'foto_' . $usuario_id . '_' . time() . '.' . pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_caminho = $upload_dir . $foto_nome;
        
        // Verificar se o upload foi bem-sucedido
        if ($_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $foto_caminho)) {
                try {
                    $sql_foto = "UPDATE usuarios SET foto = ? WHERE id = ?";
                    $stmt_foto = $pdo->prepare($sql_foto);
                    $stmt_foto->execute([$foto_caminho, $usuario_id]);
                    $_SESSION['usuario_foto'] = $foto_caminho;
                    $mensagem = 'Perfil atualizado com sucesso!';
                } catch (PDOException $e) {
                    $mensagem = 'Erro ao salvar foto no banco de dados: ' . $e->getMessage();
                }
            } else {
                $mensagem = 'Erro ao mover arquivo. Verifique as permissões da pasta.';
            }
        } else {
            $mensagem = 'Erro no upload: ' . $_FILES['foto']['error'];
        }
    }
    
    // Processar upload do currículo
    if (!empty($_FILES['curriculo']['name'])) {
        // Criar pasta de currículos se não existir
        $curriculo_dir = '../uploads/curriculos/';
        if (!is_dir($curriculo_dir)) {
            mkdir($curriculo_dir, 0777, true);
        }
        
        $curriculo_nome = 'curriculo_' . $usuario_id . '_' . time() . '.pdf';
        $curriculo_caminho = $curriculo_dir . $curriculo_nome;
        
        // Verificar se o upload foi bem-sucedido
        if ($_FILES['curriculo']['error'] === UPLOAD_ERR_OK) {
            if (move_uploaded_file($_FILES['curriculo']['tmp_name'], $curriculo_caminho)) {
                try {
                    // Verificar se já existe currículo
                    if ($curriculo) {
                        $sql_update_cur = "UPDATE curriculos SET arquivo_nome = ? WHERE id = ?";
                        $stmt_update_cur = $pdo->prepare($sql_update_cur);
                        $stmt_update_cur->execute([$curriculo_caminho, $curriculo['id']]);
                    } else {
                        $sql_insert_cur = "INSERT INTO curriculos (usuario_id, arquivo_nome) VALUES (?, ?)";
                        $stmt_insert_cur = $pdo->prepare($sql_insert_cur);
                        $stmt_insert_cur->execute([$usuario_id, $curriculo_caminho]);
                    }
                    $mensagem = 'Perfil atualizado com sucesso!';
                } catch (PDOException $e) {
                    $mensagem = 'Erro ao salvar currículo no banco de dados: ' . $e->getMessage();
                }
            } else {
                $mensagem = 'Erro ao mover arquivo do currículo. Verifique as permissões da pasta.';
            }
        } else {
            $mensagem = 'Erro no upload do currículo: ' . $_FILES['curriculo']['error'];
        }
    }
    
    if (empty($mensagem)) {
        $mensagem = 'Perfil atualizado com sucesso!';
    }
    
    // Atualizar dados na sessão
    $_SESSION['usuario_nome'] = $nome;
    
    // Recarregar dados do usuário
    $stmt->execute([$usuario_id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Perfil - FastWork</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="edit-profile-body">
  <header class="bg-dark text-white py-3 edit-profile-header">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center">
        <a href="../index.php" class="text-white text-decoration-none d-flex align-items-center">
          <img src="../img/logo.png" alt="FastWork Logo" class="edit-profile-logo">
          <h1 class="mb-0">FastWork</h1>
        </a>
        <nav>
          <a href="painel.php" class="btn btn-outline-light me-2">
            <i class="fas fa-home"></i> Painel
          </a>
          <a href="logout.php" class="btn btn-outline-danger">
            <i class="fas fa-sign-out-alt"></i> Sair
          </a>
        </nav>
      </div>
    </div>
  </header>

  <main class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card edit-profile-card">
          <div class="card-header bg-primary text-white">
            <h3 class="mb-0"><i class="fas fa-user-edit me-2"></i> Editar Perfil</h3>
          </div>
          
          <div class="card-body">
            <?php if ($mensagem): ?>
              <div class="alert alert-success"><?= $mensagem ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
              <div class="text-center mb-4">
                <img src="<?= $usuario['foto'] ?? 'https://via.placeholder.com/150' ?>" 
                     alt="Foto de Perfil" 
                     class="edit-profile-pic mb-3"
                     id="previewFoto">
                <div class="mb-3">
                  <label for="foto" class="btn btn-outline-primary">
                    <i class="fas fa-camera me-1"></i> Alterar Foto
                  </label>
                  <input type="file" id="foto" name="foto" accept="image/*" class="d-none">
                </div>
              </div>
              
              <div class="mb-3">
                <label for="nome" class="form-label">Nome Completo</label>
                <input type="text" class="form-control edit-profile-form-control" id="nome" name="nome" 
                       value="<?= htmlspecialchars($usuario['nome']) ?>" required>
              </div>
              
              <div class="row mb-3">
                <div class="col-md-6">
                  <label for="idade" class="form-label">Idade</label>
                  <input type="number" class="form-control edit-profile-form-control" id="idade" name="idade" 
                         value="<?= $usuario['idade'] ?? '' ?>">
                </div>
                <div class="col-md-6">
                  <label for="profissao" class="form-label">Profissão</label>
                  <input type="text" class="form-control edit-profile-form-control" id="profissao" name="profissao" 
                         value="<?= htmlspecialchars($usuario['profissao'] ?? '') ?>">
                </div>
              </div>
              
              <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control edit-profile-form-control" id="email" 
                       value="<?= htmlspecialchars($usuario['email']) ?>" disabled>
                <small class="text-muted">Para alterar o e-mail, entre em contato com o suporte.</small>
              </div>
              
              <div class="mb-3">
                <label for="descricao" class="form-label">Descrição Profissional</label>
                <textarea class="form-control edit-profile-form-control" id="descricao" name="descricao" rows="4"><?= htmlspecialchars($usuario['descricao'] ?? '') ?></textarea>
              </div>
              
              <div class="mb-4">
                <label for="curriculo" class="form-label">Currículo (PDF)</label>
                <input type="file" class="form-control edit-profile-form-control" id="curriculo" name="curriculo" accept=".pdf">
                <?php if ($curriculo): ?>
                  <div class="mt-2">
                    <a href="<?= $curriculo['arquivo_nome'] ?>" target="_blank" class="btn btn-sm btn-success">
                      <i class="fas fa-file-pdf me-1"></i> Ver currículo atual
                    </a>
                  </div>
                <?php else: ?>
                  <div class="mt-2">
                    <span class="badge bg-warning">Nenhum currículo cadastrado</span>
                  </div>
                <?php endif; ?>
              </div>
              
              <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg edit-profile-btn-primary">
                  <i class="fas fa-save me-2"></i> Salvar Alterações
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>
      <?php include 'footer.php'; ?>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Preview da foto selecionada
    document.getElementById('foto').addEventListener('change', function(e) {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('previewFoto').src = e.target.result;
        }
        reader.readAsDataURL(file);
      }
    });
  </script>
</body>
</html>
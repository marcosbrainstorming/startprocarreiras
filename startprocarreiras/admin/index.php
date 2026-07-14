<?php
// admin/index.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Se o administrador já estiver logado, redireciona direto para o dashboard
if (isset($_SESSION['admin_autenticado']) && $_SESSION['admin_autenticado'] === true) {
    header("Location: dashboard.php");
    exit;
}

$erro = '';

// Processa o formulário de login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_input = trim($_POST['usuario']);
    $senha_input = trim($_POST['senha']);

    if (!empty($usuario_input) && !empty($senha_input)) {
        try {
            // Configurações de conexão com o banco de dados do XAMPP
            $host = 'localhost';
            $dbname = 'startprocarreiras';
            $username = 'root';
            $password = '';

            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Busca o usuário pelo campo 'usuario' da tabela (onde você salvou admin@teste.com)
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = :usuario LIMIT 1");
            $stmt->execute([':usuario' => $usuario_input]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Se o usuário existir, valida a senha (funciona tanto para a hash segura quanto para texto puro se necessário)
            if ($user) {
                // Tenta validar por password_verify (hash segura) ou comparação direta caso reste algum em texto limpo
                if (password_verify($senha_input, $user['senha']) || $senha_input === $user['senha']) {
                    // Autentica a sessão do administrador
                    $_SESSION['admin_autenticado'] = true;
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_nome'] = $user['nome'];
                    
                    // Redireciona para o painel de gerenciamento
                    header("Location: dashboard.php");
                    exit;
                } else {
                    $erro = "Usuário ou senha inválidos.";
                }
            } else {
                $erro = "Usuário ou senha inválidos.";
            }

        } catch (PDOException $e) {
            $erro = "Erro de conexão com o banco de dados: " . $e->getMessage();
        }
    } else {
        $erro = "Por favor, preencha todos os campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrativo - StartPRO</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #004587;
            --accent-orange: #f29111;
            --bg-light: #f1f5f9;
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Arial', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-login {
            background-color: #ffffff;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 69, 135, 0.1);
            padding: 2.5rem;
            max-width: 400px;
            width: 100%;
        }

        .btn-login {
            background-color: var(--primary-blue);
            color: #ffffff;
            font-weight: bold;
            border: none;
            padding: 12px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #002d59;
            color: #ffffff;
        }

        .title-login {
            color: var(--primary-blue);
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center p-3">
    <div class="card-login">
        
        <div class="text-center mb-4">
            <h5 class="fw-bold mb-1" style="color: var(--accent-orange); font-style: italic;">Senac PRO</h5>
            <h4 class="title-login">Acesso Restrito</h4>
            <p class="text-muted small">Insira as credenciais do stand para ver os leads</p>
        </div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger py-2 small" role="alert"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="index.php" method="POST">
            <div class="mb-3">
                <label for="usuario" class="form-label small fw-bold text-secondary">Usuário</label>
                <input type="text" class="form-control" id="usuario" name="usuario" required placeholder="Ex: admin@teste.com">
            </div>
            
            <div class="mb-4">
                <label for="senha" class="form-label small fw-bold text-secondary">Senha</label>
                <input type="password" class="form-control" id="senha" name="senha" required placeholder="••••••••">
            </div>
            
            <button type="submit" class="btn btn-login w-100 text-uppercase">
                Entrar no Painel
            </button>
            
            <div class="text-center mt-3">
                <a href="../index.php" class="text-decoration-none small text-muted">← Voltar para o Teste</a>
            </div>
        </form>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
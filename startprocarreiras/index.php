<?php
// index.php
require_once 'config/database.php';

// Inicia a sessão para salvar os dados do visitante durante o teste
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Limpa qualquer sessão anterior para garantir que um novo visitante comece do zero
$_SESSION['visitante'] = [];

// Processa o formulário quando for enviado (via POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = strip_tags(trim($_POST['nome']));
    $email = !empty($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : null;
    $whatsapp = !empty($_POST['whatsapp']) ? strip_tags(trim($_POST['whatsapp'])) : null;

    if (!empty($nome)) {
        try {
            // Insere o lead no banco de dados (Ressalva: Apenas nome obrigatório)
            $stmt = $pdo->prepare("INSERT INTO visitantes (nome, email, whatsapp) VALUES (:nome, :email, :whatsapp)");
            $stmt->execute([
                ':nome' => $nome,
                ':email' => $email,
                ':whatsapp' => $whatsapp
            ]);

            // Salva o ID e o Nome do visitante na sessão para usar nas próximas páginas
            $_SESSION['visitante']['id'] = $pdo->lastInsertId();
            $_SESSION['visitante']['nome'] = $nome;

            // Redireciona para a página do questionário
            header("Location: teste.php");
            exit;
        } catch (PDOException $e) {
            $erro = "Erro ao salvar os dados: " . $e->getMessage();
        }
    } else {
        $erro = "O campo Nome é obrigatório.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StartPRO Carreiras - Senac GV</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Estilização Customizada baseada nas cores do Protótipo -->
    <style>
        :root {
            --primary-blue: #004587;    /* Azul institucional Senac */
            --secondary-blue: #0073e6;  /* Azul claro */
            --accent-orange: #f29111;   /* Laranja de destaque */
            --bg-light: #f4f8fc;        /* Fundo suave para os tablets */
            --text-dark: #333333;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            font-family: 'Arial', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-startpro {
            background-color: #ffffff;
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0, 69, 135, 0.08);
            padding: 2.5rem;
            max-width: 550px;
            width: 100%;
        }

        .brand-logo {
            max-width: 100px;
            margin-bottom: 1.5rem;
        }

        .title-main {
            color: var(--primary-blue);
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .title-main span {
            color: var(--accent-orange);
        }

        .btn-startpro {
            background-color: var(--accent-orange);
            color: #ffffff;
            border: none;
            padding: 12px 35px;
            font-weight: bold;
            border-radius: 8px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .btn-startpro:hover {
            background-color: #d67d0a;
            color: #ffffff;
            transform: translateY(-2px);
        }

        /* Classe utilitária para esconder elementos com transição suave */
        .hidden-pane {
            display: none;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center p-3">
    <div class="card-startpro text-center">
        
        <!-- Logo do Senac (Inserir imagem na pasta se desejar, ou mantém texto estruturado) -->
        <div class="text-start mb-3">
            <h5 style="color: var(--primary-blue); font-weight: bold; font-style: italic;">Senac</h5>
        </div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger" role="alert"><?= $erro ?></div>
        <?php endif; ?>

        <!-- ========================================== -->
        <!-- PROTÓTIPO 1: TELA INICIAL DE BOAS-VINDAS   -->
        <!-- ========================================== -->
        <div id="pane-inicial">
            <h1 class="title-main text-uppercase mb-3">
                Start<span>PRO</span><br>Carreiras
            </h1>
            <p class="text-muted fs-5 mb-4">
                Encontre o seu futuro profissional no Senac GV. Descubra qual área combina mais com você em menos de 3 minutos!
            </p>
            <div class="mb-2">
                <!-- SVG Ilustrativo simulando o ícone do protótipo -->
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="currentColor" class="bi bi-person-badge text-muted opacity-50 mb-4" viewBox="0 0 16 16">
                    <path d="M6.5 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1h-3zM11 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                    <path d="M4.5 0A2.5 2.5 0 0 0 2 2.5V14a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2.5A2.5 2.5 0 0 0 11.5 0h-7zM3 2.5A1.5 1.5 0 0 1 4.5 1h7A1.5 1.5 0 0 1 13 2.5V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2.5z"/>
                </svg>
            </div>
            <button type="button" class="btn btn-startpro text-uppercase" onclick="irParaCadastro()">
                Começar o Teste
            </button>
        </div>

        <!-- ========================================== -->
        <!-- PROTÓTIPO 2: TELA DE CAPTURA DE LEAD (FELA)-->
        <!-- ========================================== -->
        <div id="pane-cadastro" class="hidden-pane text-start">
            <h3 class="color-blue mb-2 text-center" style="color: var(--primary-blue); font-weight: bold;">Fale um pouco sobre você</h3>
            <p class="text-muted text-center mb-4">Preencha os campos abaixo para iniciar as perguntas.</p>
            
            <form action="index.php" method="POST" id="form-lead">
                <div class="mb-3">
                    <label for="nome" class="form-label fw-bold">Nome Completo *</label>
                    <input type="text" class="form-control form-control-lg" id="nome" name="nome" placeholder="Digite seu nome" required>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label fw-bold">Seu Melhor E-mail <span class="text-muted fw-normal">(Opcional)</span></label>
                    <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="exemplo@email.com">
                </div>
                
                <div class="mb-4">
                    <label for="whatsapp" class="form-label fw-bold">WhatsApp <span class="text-muted fw-normal">(Opcional)</span></label>
                    <input type="tel" class="form-control form-control-lg" id="whatsapp" name="whatsapp" placeholder="(33) 99999-9999">
                </div>
                
                <div class="text-center">
                    <button type="submit" class="btn btn-startpro text-uppercase w-100 py-3">
                        Avançar
                    </button>
                    <small class="text-muted d-block mt-3">* Suas informações estão seguras. *</small>
                </div>
            </form>
        </div>

    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Controle de Telas (JS) -->
<script>
    function irParaCadastro() {
        // Esconde a tela de boas-vindas e mostra a tela de cadastro com uma transição limpa
        document.getElementById('pane-inicial').style.display = 'none';
        document.getElementById('pane-cadastro').style.display = 'block';
        
        // Coloca o foco automático no campo nome para agilizar a digitação
        document.getElementById('nome').focus();
    }
</script>
</body>
</html>
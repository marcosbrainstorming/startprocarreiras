<?php
// teste.php
require_once 'config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Segurança: Se o visitante não passou pela tela inicial, manda de volta
if (!isset($_SESSION['visitante']['id'])) {
    header("Location: index.php");
    exit;
}

// 1. Buscar todas as perguntas e alternativas cadastradas para estruturar o fluxo
try {
    // Busca as perguntas ordenadas
    $stmtPerguntas = $pdo->query("SELECT * FROM perguntas ORDER BY ordem ASC, id ASC");
    $perguntas = $stmtPerguntas->fetchAll();
    
    $totalPerguntas = count($perguntas);

    // Se o banco estiver vazio (sem perguntas cadastradas ainda)
    if ($totalPerguntas === 0) {
        die("Nenhuma pergunta cadastrada no sistema. Por favor, popule a tabela 'perguntas' no phpMyAdmin.");
    }
} catch (PDOException $e) {
    die("Erro ao carregar o questionário: " . $e->getMessage());
}

// 2. Controlar o índice da pergunta atual via URL (?q=1, ?q=2...)
$questAtual = isset($_GET['q']) ? (int)$_GET['q'] : 1;

// Garante que o índice está dentro dos limites válidos
if ($questAtual < 1) {
    $questAtual = 1;
}

// Se o usuário já respondeu todas as perguntas, hora de processar o resultado
if ($questAtual > $totalPerguntas) {
    header("Location: resultado.php");
    exit;
}

// Pega os dados da pergunta atual (ajustando o índice para array que começa em 0)
$perguntaDados = $perguntas[$questAtual - 1];
$perguntaId = $perguntaDados['id'];

// Busca as alternativas específicas desta pergunta
$stmtAlternativas = $pdo->prepare("SELECT * FROM respostas_alternativas WHERE pergunta_id = :pergunta_id");
$stmtAlternativas->execute([':pergunta_id' => $perguntaId]);
$alternativas = $stmtAlternativas->fetchAll();

// 3. Processar a resposta enviada pelo usuário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $alternativaEscolhida = isset($_POST['alternativa']) ? (int)$_POST['alternativa'] : 0;

    // RN02: Validação - Não deixa avançar sem selecionar uma alternativa
    if ($alternativaEscolhida === 0) {
        $erro = "Por favor, selecione uma opção para continuar.";
    } else {
        // Encontra qual eixo está amarrado a essa alternativa
        $eixoIdVotado = 0;
        foreach ($alternativas as $alt) {
            if ((int)$alt['id'] === $alternativaEscolhida) {
                $eixoIdVotado = (int)$alt['eixo_id'];
                break;
            }
        }

        // Inicializa a carteira de pontos na sessão, se não existir
        if (!isset($_SESSION['pontuacao_eixos'])) {
            $_SESSION['pontuacao_eixos'] = [];
        }

        // Soma 1 ponto para o eixo correspondente
        if (!isset($_SESSION['pontuacao_eixos'][$eixoIdVotado])) {
            $_SESSION['pontuacao_eixos'][$eixoIdVotado] = 0;
        }
        $_SESSION['pontuacao_eixos'][$eixoIdVotado]++;

        // RN01: Guarda o ID do eixo votado na ÚLTIMA pergunta para critério de desempate
        if ($questAtual === $totalPerguntas) {
            $_SESSION['ultimo_eixo_votado'] = $eixoIdVotado;
        }

        // Avança para a próxima pergunta
        $proximaQuestao = $questAtual + 1;
        header("Location: teste.php?q=" . $proximaQuestao);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StartPRO Carreiras - Teste</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #004587;
            --secondary-blue: #0073e6;
            --accent-orange: #f29111;
            --bg-light: #f4f8fc;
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
            max-width: 600px;
            width: 100%;
        }

        .progress-text {
            color: var(--secondary-blue);
            font-weight: bold;
            font-size: 0.95rem;
        }

        .question-title {
            color: var(--primary-blue);
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        /* customização das opções de resposta em formato de botões grandes */
        .option-label {
            display: block;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 12px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .option-label:hover {
            border-color: var(--secondary-blue);
            background-color: #f8fafc;
        }

        /* Esconde o radio button original, destacando o botão customizado */
        .option-input {
            display: none;
        }

        .option-input:checked + .option-label {
            border-color: var(--primary-blue);
            background-color: #e6f0fa;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(0, 69, 135, 0.1);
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
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center p-3">
    <div class="card-startpro">
        
        <!-- Topo da tela identico ao protótipo -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <span style="color: var(--primary-blue); font-weight: bold; font-style: italic;">Senac</span>
            <span class="progress-text">Questão <?= $questAtual ?> de <?= $totalPerguntas ?></span>
        </div>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger" role="alert"><?= $erro ?></div>
        <?php endif; ?>

        <!-- Enunciado Dinâmico -->
        <h4 class="question-title"><?= htmlspecialchars($perguntaDados['enunciado']) ?></h4>

        <!-- Form de Resposta -->
        <form action="teste.php?q=<?= $questAtual ?>" method="POST">
            
            <div class="mb-4">
                <?php foreach ($alternativas as $alternativa): ?>
                    <input type="radio" name="alternativa" id="alt_<?= $alternativa['id'] ?>" value="<?= $alternativa['id'] ?>" class="option-input">
                    <label for="alt_<?= $alternativa['id'] ?>" class="option-label">
                        <?= htmlspecialchars($alternativa['texto_alternativa']) ?>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-startpro text-uppercase w-100 py-3">
                    Próxima Questão
                </button>
            </div>
        </form>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
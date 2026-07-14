<?php
// resultado.php
require_once 'config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Segurança: Se não houver visitante ou pontuação ativa, redireciona para o início
if (!isset($_SESSION['visitante']['id']) || !isset($_SESSION['pontuacao_eixos'])) {
    header("Location: index.php");
    exit;
}

$visitanteId = $_SESSION['visitante']['id'];
$pontuacao = $_SESSION['pontuacao_eixos'];
$ultimoEixoVotado = isset($_SESSION['ultimo_eixo_votado']) ? $_SESSION['ultimo_eixo_votado'] : null;

// 1. ALGORITMO DE PROCESSAMENTO DO EIXO VENCEDOR
$maiorPontuacao = -1;
$eixosVencedores = [];

// Identifica a maior pontuação e quais eixos a alcançaram
foreach ($pontuacao as $eixoId => $pontos) {
    if ($pontos > $maiorPontuacao) {
        $maiorPontuacao = $pontos;
        $eixosVencedores = [$eixoId]; // Novo líder isolado
    } elseif ($pontos === $maiorPontuacao) {
        $eixosVencedores[] = $eixoId; // Empate detectado
    }
}

$eixoVencedorId = null;

// RN01: Aplicação do Critério de Desempate
if (count($eixosVencedores) === 1) {
    $eixoVencedorId = $eixosVencedores[0];
} else {
    // Se houver empate, verifica se o eixo da última pergunta está entre os empatados
    if (in_array($ultimoEixoVotado, $eixosVencedores)) {
        $eixoVencedorId = $ultimoEixoVotado;
    } else {
        // Caso não esteja (ex: desempate complexo), pega o primeiro do grupo de empatados
        $eixoVencedorId = $eixosVencedores[0];
    }
}

// 2. BUSCAR DADOS DO EIXO E CURSOS NO BANCO DE DADOS
try {
    // Busca o perfil e o resumo da profissão (Atendendo à ressalva)
    $stmtEixo = $pdo->prepare("SELECT * FROM eixos_perfis WHERE id = :id");
    $stmtEixo->execute([':id' => $eixoVencedorId]);
    $eixoDados = $stmtEixo->fetch();

    // Busca os cursos reais atrelados a este eixo no Senac GV
    $stmtCursos = $pdo->prepare("SELECT nome_curso FROM cursos WHERE eixo_id = :eixo_id ORDER BY nome_curso ASC");
    $stmtCursos->execute([':eixo_id' => $eixoVencedorId]);
    $cursosRecomendados = $stmtCursos->fetchAll();

    // 3. ATUALIZAR O LEAD DO VISITANTE COM O RESULTADO FINAL
    $stmtUpdate = $pdo->prepare("UPDATE visitantes SET eixo_resultado_id = :eixo_id WHERE id = :id");
    $stmtUpdate->execute([
        ':eixo_id' => $eixoVencedorId,
        ':id' => $visitanteId
    ]);

} catch (PDOException $e) {
    die("Erro ao processar o resultado: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StartPRO Carreiras - Seu Perfil</title>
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
            max-width: 650px;
            width: 100%;
        }

        .title-result {
            color: var(--primary-blue);
            font-weight: bold;
        }

        .eixo-destaque {
            color: var(--accent-orange);
            font-weight: 800;
            font-size: 2rem;
            letter-spacing: -0.5px;
            margin-bottom: 1.5rem;
        }

        .box-profissao {
            background-color: #f8fafc;
            border-left: 4px solid var(--secondary-blue);
            padding: 15px;
            border-radius: 0 8px 8px 0;
            margin-bottom: 1.5rem;
            text-align: left;
        }

        .list-cursos {
            text-align: left;
            margin-bottom: 2rem;
        }

        .list-cursos li {
            padding: 8px 0;
            border-bottom: 1px dashed #e2e8f0;
            font-weight: 500;
        }

        .list-cursos li:last-child {
            border-bottom: none;
        }

        .btn-cta {
            background-color: var(--primary-blue);
            color: #ffffff;
            border: none;
            padding: 12px 25px;
            font-weight: bold;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-cta:hover {
            background-color: #002d59;
            color: #ffffff;
        }

        .btn-consultor {
            background-color: var(--accent-orange);
            color: #ffffff;
            border: none;
            padding: 12px 25px;
            font-weight: bold;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-consultor:hover {
            background-color: #d67d0a;
            color: #ffffff;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center p-3">
    <div class="card-startpro text-center">
        
        <!-- Logo do Senac -->
        <div class="text-start mb-3">
            <h5 style="color: var(--primary-blue); font-weight: bold; font-style: italic;">Senac</h5>
        </div>

        <h3 class="title-result">Seu Perfil Profissional!</h3>
        <p class="text-muted">O eixo tecnológico ideal para você é:</p>
        
        <!-- Nome do Eixo Vencedor -->
        <div class="eixo-destaque text-uppercase">
            <?= htmlspecialchars($eixoDados['nome']) ?>
        </div>

        <!-- Descrição do comportamento/perfil do Aluno -->
        <p class="fs-5 text-secondary mb-4">
            <em>"<?= htmlspecialchars($eixoDados['descricao_perfil']) ?>"</em>
        </p>

        <!-- RESSALVA DA SUPERVISÃO: O resumo explicativo da profissão -->
        <div class="box-profissao">
            <h6 class="fw-bold mb-1" style="color: var(--primary-blue);">O que faz essa profissão?</h6>
            <p class="mb-0 text-muted small"><?= htmlspecialchars($eixoDados['resumo_profissao']) ?></p>
        </div>

        <!-- Listagem de Cursos Recomendados para o Eixo -->
        <div class="mb-4">
            <h5 class="text-start fw-bold mb-3" style="color: var(--primary-blue);">Cursos Recomendados no Senac GV:</h5>
            <ul class="list-unstyled list-cursos">
                <?php if (count($cursosRecomendados) > 0): ?>
                    <?php foreach ($cursosRecomendados as $curso): ?>
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill text-success me-2" viewBox="0 0 16 16">
                                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                            </svg>
                            <?= htmlspecialchars($curso['nome_curso']) ?>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li class="text-muted">Consulte nossa equipe no stand para conhecer os cursos livres e técnicos desta área!</li>
                <?php endif; ?>
            </ul>
        </div>

        <!-- CTAs / Botões de Ação do Protótipo 5 -->
        <div class="row g-3">
            <div class="col-sm-6">
                <a href="index.php" class="btn btn-cta w-100 text-uppercase">Novo Teste</a>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
// admin/dashboard.php
require_once '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ====================================================================
// SEGURANÇA: VALIDAÇÃO DE ACESSO RESTREITO (RNF04)
// ====================================================================
if (!isset($_SESSION['admin_autenticado']) || $_SESSION['admin_autenticado'] !== true) {
    header("Location: index.php");
    exit;
}

// Processa a ação de limpar os dados (Reset para testes ou novo dia de evento)
if (isset($_GET['acao']) && $_GET['acao'] === 'limpar_banco') {
    try {
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
        $pdo->exec("TRUNCATE TABLE visitantes;");
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
        
        // Limpa também as variáveis de sessão de testes ativos
        $_SESSION['pontuacao_eixos'] = [];
        $_SESSION['visitante'] = [];
        
        header("Location: dashboard.php?mensagem=dados_limpos");
        exit;
    } catch (PDOException $e) {
        $erro = "Erro ao limpar os registros: " . $e->getMessage();
    }
}

// ====================================================================
// LEITURA DOS LEADS E MÉTRICAS (RF06)
// ====================================================================
try {
    // 1. Total Geral de Visitantes que iniciaram ou completaram o teste
    $totalLeads = $pdo->query("SELECT COUNT(*) FROM visitantes")->fetchColumn();

    // 2. Ranking dos Eixos mais sorteados (Métrica para o relatório visual)
    $sqlRanking = "SELECT ep.nome, COUNT(v.id) as total 
                   FROM visitantes v 
                   INNER JOIN eixos_perfis ep ON v.eixo_resultado_id = ep.id 
                   GROUP BY v.eixo_resultado_id 
                   ORDER BY total DESC";
    $rankingEixos = $pdo->query($sqlRanking)->fetchAll();

    // 3. Listagem completa dos leads captados (Para preencher a tabela)
    $sqlLeads = "SELECT v.nome, v.email, v.whatsapp, v.data_cadastro, ep.nome as eixo_resultado 
                 FROM visitantes v 
                 LEFT JOIN eixos_perfis ep ON v.eixo_resultado_id = ep.id 
                 ORDER BY v.data_cadastro DESC";
    $listaLeads = $pdo->query($sqlLeads)->fetchAll();

} catch (PDOException $e) {
    die("Erro ao carregar os dados do painel: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - StartPRO Carreiras</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #004587;
            --secondary-blue: #0073e6;
            --accent-orange: #f29111;
            --bg-light: #f1f5f9;
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Arial', sans-serif;
        }

        .navbar-admin {
            background-color: var(--primary-blue);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .card-metric {
            background-color: #ffffff;
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            transition: transform 0.2s;
        }

        .card-metric:hover {
            transform: translateY(-3px);
        }

        .table-container {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            padding: 20px;
        }

        .thead-blue {
            background-color: var(--primary-blue);
            color: #ffffff;
        }

        .badge-eixo {
            background-color: #e2e8f0;
            color: var(--primary-blue);
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- Topo do Painel Administrativo (Layout Administashboard) -->
    <nav class="navbar navbar-admin py-3 mb-4">
        <div class="container-fluid px-4">
            <span class="navbar-brand mb-0 h1 text-white fw-bold">
                ADMINISTASHBOARD <span class="fw-normal fs-6">| Senac GV</span>
            </span>
            <div>
                <!-- Botões de Ação do Protótipo -->
                <a href="exportar.php" class="btn btn-sm btn-light fw-bold me-2">Exportar para Excel</a>
                <a href="logout.php" class="btn btn-sm btn-danger fw-bold">Sair</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">
        
        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger" role="alert"><?= $erro ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['mensagem']) && $_GET['mensagem'] === 'dados_limpos'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                A base de dados de leads foi limpa com sucesso! O sistema está pronto para novos cadastros.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- ========================================== -->
        <!-- SEÇÃO DE MÉTRICAS DO EVENTO (RF06)         -->
        <!-- ========================================== -->
        <div class="row g-4 mb-4">
            <!-- Total de Visitantes -->
            <div class="col-md-4">
                <div class="card card-metric p-4 d-flex flex-row align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1">Total de Visitantes</h6>
                        <h2 class="fw-bold mb-0" style="color: var(--primary-blue);"><?= $totalLeads ?></h2>
                    </div>
                    <div class="bg-light p-3 rounded-circle">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="var(--primary-blue)" class="bi bi-people-fill" viewBox="0 0 16 16">
                            <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7Zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-5.784 6A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216ZM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Gráfico simplificado / Lista de eixos mais sorteados -->
            <div class="col-md-8">
                <div class="card card-metric p-4">
                    <h6 class="text-muted text-uppercase fw-bold mb-2">Eixos Mais Sorteados (Métricas do Stand)</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <?php if (count($rankingEixos) > 0): ?>
                            <?php foreach ($rankingEixos as $key => $item): ?>
                                <span class="badge p-2 fs-6 rounded-pill <?= $key === 0 ? 'bg-warning text-dark fw-bold' : 'badge-eixo' ?>">
                                    <?= htmlspecialchars($item['nome']) ?> (<?= $item['total'] ?>)
                                </span>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <span class="text-muted small">Nenhum teste concluído até agora.</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TABELA DE LEADS DO PROTÓTIPO               -->
        <!-- ========================================== -->
        <div class="table-container mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0" style="color: var(--primary-blue);">Administração de Leads - Senac GV</h5>
                <button class="btn btn-sm btn-outline-danger" onclick="if(confirm('Atenção! Isso apagará permanentemente todos os leads do evento. Confirmar limpeza?')) { window.location.href='dashboard.php?acao=limpar_banco'; }">
                    Zerar Base de Leads
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="thead-blue">
                        <tr>
                            <th>NOME</th>
                            <th>WHATSAPP</th>
                            <th>E-MAIL</th>
                            <th>EIXO/CURSO</th>
                            <th>DATA</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($listaLeads) > 0): ?>
                            <?php foreach ($listaLeads as $lead): ?>
                                <tr>
                                    <td class="fw-bold text-dark"><?= htmlspecialchars($lead['nome']) ?></td>
                                    <td><?= !empty($lead['whatsapp']) ? htmlspecialchars($lead['whatsapp']) : '<span class="text-muted opacity-50">-</span>' ?></td>
                                    <td><?= !empty($lead['email']) ? htmlspecialchars($lead['email']) : '<span class="text-muted opacity-50">-</span>' ?></td>
                                    <td>
                                        <?php if (!empty($lead['eixo_resultado'])): ?>
                                            <span class="badge bg-success text-uppercase"><?= htmlspecialchars($lead['eixo_resultado']) ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary text-uppercase text-white-50">Abandonou</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted small"><?= date('d/m H:i', strtotime($lead['data_cadastro'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Nenhum lead registrado no sistema por enquanto.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
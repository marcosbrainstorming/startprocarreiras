<?php
// admin/exportar.php
require_once '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Segurança: Garante que apenas usuários que passaram pelo painel acessem a exportação
if (!isset($_SESSION['admin_autenticado'])) {
    header("Location: ../index.php");
    exit;
}

try {
    // Busca a listagem atualizada de leads juntamente com o eixo tecnológico sugerido
    $sqlLeads = "SELECT v.nome, v.whatsapp, v.email, ep.nome as eixo_resultado, v.data_cadastro 
                 FROM visitantes v 
                 LEFT JOIN eixos_perfis ep ON v.eixo_resultado_id = ep.id 
                 ORDER BY v.data_cadastro DESC";
    
    $stmt = $pdo->query($sqlLeads);
    $leads = $stmt->fetchAll();

    // Define o nome do arquivo com a data atual para controle do setor de matrículas
    $nomeArquivo = 'leads_startpro_' . date('Y-m-d_H-i') . '.csv';

    // Configura os cabeçalhos HTTP para forçar o download do arquivo CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $nomeArquivo . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    // Abre a saída direta do PHP como um arquivo para escrita
    $output = fopen('php://output', 'w');

    // Insere o BOM (Byte Order Mark) do UTF-8 para o Excel reconhecer a acentuação corretamente
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    // Define os cabeçalhos das colunas da planilha (Seguindo o layout do protótipo)
    fputcsv($output, ['Nome Completo', 'WhatsApp', 'E-mail', 'Eixo Tecnológico Sugerido', 'Data de Cadastro'], ';');

    // Povoa as linhas da planilha com as informações dos visitantes
    foreach ($leads as $lead) {
        $whatsapp = !empty($lead['whatsapp']) ? $lead['whatsapp'] : 'Não Informado';
        $email = !empty($lead['email']) ? $lead['email'] : 'Não Informado';
        $eixo = !empty($lead['eixo_resultado']) ? $lead['eixo_resultado'] : 'Não Concluiu';
        $dataFormatada = date('d/m/Y H:i', strtotime($lead['data_cadastro']));

        fputcsv($output, [
            $lead['nome'],
            $whatsapp,
            $email,
            $eixo,
            $dataFormatada
        ], ';');
    }

    // Fecha o manipulador de arquivo e encerra a execução
    fclose($output);
    exit;

} catch (PDOException $e) {
    die("Erro ao exportar a base de leads: " . $e->getMessage());
}
// assets/js/main.js

/**
 * Faz a transição de telas na Index (Esconde Boas-vindas, mostra Cadastro)
 * Atende ao fluxo ágil exigido para os tablets do stand
 */
function irParaCadastro() {
    const paneInicial = document.getElementById('pane-inicial');
    const paneCadastro = document.getElementById('pane-cadastro');

    if (paneInicial && paneCadastro) {
        // Oculta a tela de introdução
        paneInicial.style.display = 'none';
        
        // Exibe o formulário de captura de lead
        paneCadastro.style.display = 'block';
        
        // Coloca o foco automático no campo nome para acelerar a digitação no totem
        const inputNome = document.getElementById('nome');
        if (inputNome) {
            inputNome.focus();
        }
    }
}

// Aplica uma máscara simples de WhatsApp/Telefone enquanto o usuário digita (Opcional/Utilitário)
document.addEventListener('DOMContentLoaded', function() {
    const inputWhatsapp = document.getElementById('whatsapp');
    
    if (inputWhatsapp) {
        inputWhatsapp.addEventListener('input', function(e) {
            let x = e.target.value.replace(/\D/g, '').match(/(\d{0,2})(\d{0,5})(\d{0,4})/);
            e.target.value = !x[2] ? x[1] : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
        });
    }
});
<?php
// includes/header.php

// Garante que a sessão está ativa em qualquer página que carregar o header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-BR" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StartPRO Carreiras - Senac GV</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Estilização Global baseada no Protótipo Aprovado -->
    <style>
        :root {
            --primary-blue: #004587;    /* Azul institucional Senac */
            --secondary-blue: #0073e6;  /* Azul claro para detalhes e foco */
            --accent-orange: #f29111;   /* Laranja de destaque (Botões e CTAs) */
            --bg-light: #f4f8fc;        /* Fundo suave anti-ofuscamento para tablets */
            --text-dark: #333333;       /* Cor padrão do texto */
            --card-white: #ffffff;      /* Fundo dos cartões do sistema */
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            font-family: 'Arial', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .main-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card-startpro {
            background-color: var(--card-white);
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0, 69, 135, 0.08);
            padding: 2.5rem;
            max-width: 600px;
            width: 100%;
        }

        /* Estilo padrão para os botões principais do sistema */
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
    </style>
    
    <!-- Arquivo CSS externo se preferir isolar estilos adicionais -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex flex-column h-100">
    
    <!-- Wrapper principal para centralizar os cartões na tela verticalmente -->
    <div class="main-wrapper">
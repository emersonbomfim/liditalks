<?php
//require_once("includes/verificar_login_root.php");
require_once("includes/header.php");
require_once("includes/menu.php");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LIDI Talks</title>

    <link rel="stylesheet" href="style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://kit.fontawesome.com/yourcode.js" crossorigin="anonymous"></script>

</head>

<body>

<button class="menu-toggle" id="menuToggle" aria-label="Abrir menu">☰</button>

<div class="overlay" id="overlay"></div>

<div class="sidebar" id="sidebar">

    <div class="logo">

        <h2>LIDI Talks</h2>

        <span>Comunicação e Network</span>

    </div>

    <ul>

        <li class="active">Painel de Controle</li>

        <li>
            <a href="membros/index.php">👥 Cadastro</a>
        </li>

        <li>
            <a href="indicacoes/index.php">🤝 Indicações</a>
        </li>

        <li>
            <a href="reunioes/index.php">📅 Reuniões 1:1</a>
        </li>

        <li>
            <a href="visitantes/index.php">🙋 Visitantes</a>
        </li>

        <li>
            <a href="ranking/index.php">🏆 Ranking</a>
        </li>

        <li>
            <a href="negocios/index.php">💰 Negócios</a>
        </li>

        <li>
            <a href="agenda/index.php">🗓 Agenda</a>
        </li>

        <li>
            <a href="relatorios/index.php">📊 Relatórios</a>
        </li>

    </ul>

</div>

<div class="main">

    <header>

        <div class="titulo">

            <h3>Bem-vindo(a) ao <br> LIDI Talks Comunicação e Network.</h3>
            <h1>Cadastro de Membros</h1>

            <p>Gerencie todos os membros do LIDI Talks</p>

        </div>

        <div class="header-botoes">
            <a href="membros/novo.php"><button>Novo Membro</button></a>
            <a href="login.php"><button>Login</button></a>
        </div>

    </header>

    <section class="cards">

        <div class="card azul">
            <h3>150</h3>
            <span>Membros</span>
        </div>

        <div class="card verde">
            <h3>80</h3>
            <span>Indicações</span>
        </div>

        <div class="card amarelo">
            <h3>35</h3>
            <span>Visitantes</span>
        </div>

        <div class="card vermelho">
            <h3>R$ 95.000</h3>
            <span>Negócios</span>
        </div>

    </section>

    <section class="formulario">

        <h2>Novo Membro</h2>

        <!-- FORMULÁRIO PHP -->
        <form method="POST" action="salvar_membro.php">

            <!--
                CHAMADA DO FORMULÁRIO:

                action="salvar_membro.php"
                (arquivo responsável por inserir no banco)

                method="POST"
                (envio seguro dos dados)
            -->

            <div class="grid">

                <input type="text" name="nome" placeholder="Nome">
                <input type="text" name="empresa" placeholder="Empresa">
                <input type="text" name="segmento" placeholder="Segmento">
                <input type="text" name="telefone" placeholder="Telefone">
                <input type="text" name="instagram" placeholder="Instagram">
                <input type="text" name="cidade" placeholder="Cidade">
                <input type="email" name="email" placeholder="Email">
                <input type="date" name="data_cadastro">

            </div>

            <textarea name="bio" placeholder="Bio"></textarea>

            <textarea name="produtos_servicos" placeholder="Produtos / Serviços"></textarea>

            <textarea name="cliente_ideal" placeholder="Cliente Ideal"></textarea>

            <!-- BOTÃO SALVAR -->
            <button class="salvar" type="submit">
                Salvar Membro
            </button>

            <!--
                CHAMADA DO BOTÃO "SALVAR":

                Envia dados para:
                salvar_membro.php

                Exemplo futuro em PHP:
                $_POST['nome'], $_POST['empresa'], etc.
            -->

        </form>

    </section>

</div>

<script>
const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');

menuToggle.addEventListener('click', () => {
    sidebar.classList.toggle('aberta');
    overlay.classList.toggle('ativo');
});

overlay.addEventListener('click', () => {
    sidebar.classList.remove('aberta');
    overlay.classList.remove('ativo');
});
</script>

</body>
</html>
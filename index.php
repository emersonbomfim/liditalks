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
        <li class="active">Painel</li>

        <li><a href="#sobre">📌 Sobre o Projeto</a></li>
        <li><a href="#videos">🎥 Vídeos</a></li>
        <li><a href="#outros">📂 Outros</a></li>
        <li><a href="#contato">📞 Contato</a></li>

        <hr>

        <li><a href="membros/novo.php">👥 Cadastro</a></li>

    </ul>

</div>

<div class="main">

    <header>

        <div class="titulo">

            <h3>Bem-vindo(a) ao <br> LIDI Talks Comunicação e Network.</h3>
            <h1>Apresentação do Projeto</h1>

            <p>Conheça a proposta, objetivos e funcionamento da plataforma</p>

        </div>

        <div class="header-botoes">
            <a href="#videos"><button>Ver Vídeos</button></a>
            <a href="login.php"><button>Login</button></a>
        </div>

    </header>

    <!-- PAINEL DE ESTATÍSTICAS -->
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

    <!-- SOBRE O PROJETO -->
    <section id="sobre" class="formulario">

        <h2>Sobre o LIDI Talks</h2>

        <p>
            O LIDI Talks é uma plataforma de comunicação e networking voltada para conexão entre membros,
            geração de negócios e fortalecimento de relacionamentos profissionais.
        </p>

        <p>
            Através de encontros, indicações e colaboração, o sistema permite acompanhar interações,
            resultados e crescimento da rede.
        </p>

    </section>

    <!-- VÍDEOS -->
    <section id="videos" class="formulario">

        <h2>Vídeos Apresentativos</h2>

        <div style="display:grid; gap:20px; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">

        <iframe width="100%" height="200"
                src="https://www.youtube.com/embed/CN-4wJlluQE?si=JbMW1sMlnTTsmro2"
                title="Video 1" frameborder="0" allowfullscreen>
            </iframe>

            <iframe width="100%" height="200"
                src="https://www.youtube.com/embed/_rxNSx4beoc?si=HztMlNHz8o5O1nxw"
                title="Video 2" frameborder="0" allowfullscreen>
            </iframe>

            <iframe width="100%" height="200"
                src="https://www.youtube.com/embed/F4lVjgw_5zU?si=4HOA30jXHXViGA7U"
                title="Video 3" frameborder="0" allowfullscreen>
            </iframe>

        </div>

    </section>

    <!-- OUTROS -->
    <section id="outros" class="formulario">

        <h2>Outros Recursos</h2>

        <ul>
            <li>📊 Painel de indicadores</li>
            <li>🤝 Gestão de indicações</li>
            <li>📅 Agenda de reuniões</li>
            <li>🏆 Sistema de ranking</li>
        </ul>

    </section>

    <!-- CONTATO -->
    <section id="contato" class="formulario">

        <h2>Contato</h2>

        <p>Email: contato@liditalks.com</p>
        <p>WhatsApp: (71) 9.9418-1033</p>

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


<?php

require_once("includes/verificar_login_root.php");

require_once("includes/header.php");
require_once("includes/menu.php");

/*
|--------------------------------------------------------------------------
| DADOS DO DASHBOARD (FUTURAMENTE VIRÃO DO BANCO)
|--------------------------------------------------------------------------
*/

$dashboard = [
    "membros" => 48,
    "indicacoes" => 126,
    "reunioes" => 87,
    "visitantes" => 31,
    "negocios" => 248500.00
];

/*
|--------------------------------------------------------------------------
| DADOS ESTÁTICOS (PODEM VIR DE TABELAS NO FUTURO)
|--------------------------------------------------------------------------
*/

$atividades = [
    ["texto" => "João Silva cadastrou um visitante.", "tempo" => "Hoje"],
    ["texto" => "Maria realizou uma reunião 1:1.", "tempo" => "Ontem"],
    ["texto" => "Carlos registrou uma indicação.", "tempo" => "2 dias atrás"],
    ["texto" => "Ana confirmou presença na reunião.", "tempo" => "2 dias atrás"]
];

$ranking = [
    ["nome" => "João Silva", "pts" => 520, "pos" => "🥇"],
    ["nome" => "Maria Souza", "pts" => 498, "pos" => "🥈"],
    ["nome" => "Carlos Lima", "pts" => 470, "pos" => "🥉"],
    ["nome" => "Ana Paula", "pts" => 430, "pos" => "4º"],
    ["nome" => "Roberto Alves", "pts" => 390, "pos" => "5º"]
];

$membrosRecentes = [
    ["nome" => "João Silva", "empresa" => "ABC Consultoria", "segmento" => "Marketing", "cidade" => "Paulo Afonso", "status" => "Ativo"],
    ["nome" => "Maria Souza", "empresa" => "MS Contabilidade", "segmento" => "Contabilidade", "cidade" => "Salvador", "status" => "Ativo"],
    ["nome" => "Carlos Lima", "empresa" => "CL Engenharia", "segmento" => "Engenharia", "cidade" => "Recife", "status" => "Pendente"]
];
?>

<div class="dashboard">

    <div class="page-title">

        <div>
            <h1>Dashboard</h1>
            <p>Bem-vindo ao LIDI Talks Comunicação e Network.</p>
        </div>

        <a href="membros/novo.php" class="btn-primary">
            + Novo Membro
        </a>

        <!--
            BOTÃO NOVO MEMBRO:
            Redireciona para formulário de cadastro
            Futuro: pode abrir modal via JS ou AJAX
        -->

    </div>

    <!-- CARDS -->
    <div class="dashboard-cards">

        <div class="dashboard-card card-blue">
            <h2><?= $dashboard["membros"] ?></h2>
            <span>Membros</span>
        </div>

        <div class="dashboard-card card-green">
            <h2><?= $dashboard["indicacoes"] ?></h2>
            <span>Indicações</span>
        </div>

        <div class="dashboard-card card-yellow">
            <h2><?= $dashboard["reunioes"] ?></h2>
            <span>Reuniões 1:1</span>
        </div>

        <div class="dashboard-card card-red">
            <h2><?= $dashboard["visitantes"] ?></h2>
            <span>Visitantes</span>
        </div>

        <div class="dashboard-card card-purple">
            <h2>R$ <?= number_format($dashboard["negocios"], 2, ",", ".") ?></h2>
            <span>Negócios Gerados</span>
        </div>

    </div>

    <!-- CONTEÚDO -->
    <div class="dashboard-row">

        <!-- ATIVIDADES -->
        <div class="panel">
            <h3>Últimas Atividades</h3>

            <ul class="activity-list">
                <?php foreach ($atividades as $a): ?>
                    <li>
                        <span><?= $a["texto"] ?></span>
                        <small><?= $a["tempo"] ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- RANKING -->
        <div class="panel">
            <h3>Top 5 Ranking</h3>

            <ul class="ranking">
                <?php foreach ($ranking as $r): ?>
                    <li>
                        <strong><?= $r["pos"] ?> <?= $r["nome"] ?></strong>
                        <span><?= $r["pts"] ?> pts</span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

    </div>

    <br>

    <!-- TABELA -->
    <div class="panel">

        <h3>Últimos Membros Cadastrados</h3>

        <table class="table-dashboard">

            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Empresa</th>
                    <th>Segmento</th>
                    <th>Cidade</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($membrosRecentes as $m): ?>

                    <tr>
                        <td><?= $m["nome"] ?></td>
                        <td><?= $m["empresa"] ?></td>
                        <td><?= $m["segmento"] ?></td>
                        <td><?= $m["cidade"] ?></td>
                        <td>
                            <?php
                                $classe = $m["status"] === "Ativo" ? "badge-success" : "badge-warning";
                            ?>
                            <span class="badge <?= $classe ?>">
                                <?= $m["status"] ?>
                            </span>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require_once("includes/footer.php"); ?>
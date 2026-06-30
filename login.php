<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | LIDI Talks Comunicação e Network</title>

    <link rel="stylesheet" href="style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body class="login-body">

<div class="login-container">

    <div class="login-left">

        <h1>LIDI Talks</h1>

        <h2>COMUNICAÇÃO E NETWORK</h2>

        <p>
            Conectando empresários, fortalecendo parcerias e gerando negócios através do networking.
        </p>

    </div>

    <div class="login-right">

        <div class="login-card">

            <h2>Entrar</h2>

            <p>Acesse sua conta</p>

            <form action="index.php" method="post">

                <div class="input-group">

                    <label>E-mail</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Digite seu e-mail"
                        required>

                </div>

                <div class="input-group">

                    <label>Senha</label>

                    <input
                        type="password"
                        name="senha"
                        placeholder="Digite sua senha"
                        required>

                </div>

                <button type="submit">

                    Entrar

                </button>

            </form>

            <div class="login-links">

                <a href="#">Esqueci minha senha</a>

            </div>

        </div>

    </div>

</div>

</body>

</html>
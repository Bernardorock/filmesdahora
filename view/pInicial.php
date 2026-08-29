<?php session_start() ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filmes da Hora</title>
    <link rel="stylesheet" href="/css/pInicial.css">


</head>

<body>

    <div class="container">

        <header class="cabecalho">
            <h1>🎬 Filmes da Hora</h1>
            <?php echo 'Seja Bem-Vindo ' . $_SESSION['usuario'];?>
            <p>Biblioteca de Filmes</p>
        </header>

        <main class="catalogo">

            <div class="filme">
                <a href="/arquivos/ChatGPT Image Aug 24, 2026, 02_57_38 PM.png">
                    <img src="/img/avatar.jpg" alt="Avatar">
                    <h2>Avatar</h2>
                </a>
            </div>

            <div class="filme">
                <a href="">
                    <img src="/img/vingadores.jpg" alt="Vingadores">
                    <h2>Vingadores Ultimato</h2>
                </a>
            </div>

            <div class="filme">
                <a href="">
                    <img src="/img/assassinosdalua.jpg" alt="Assassinos da Lua das Flores">
                    <h2>Assassinos Lua das Flores</h2>
                </a>
            </div>

        </main>

    </div>

</body>

</html>
</html>
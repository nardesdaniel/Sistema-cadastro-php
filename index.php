<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário Estilizado</title>
    <link rel="stylesheet" href="static/style.css">
   
</head>
<body>

    <div class="container">
        <h2>Cadastro de Informações Pessoais</h2>
        <form action="listagem-clientes.php" method="POST">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nm_nome" required>

            <label for="telefone">Telefone:</label>
            <input type="tel" id="telefone" name="nr_telefone" required>

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="ds_email" required>

            <button type="submit">Confirmar</button>
        </form>
    </div>
  
</body>
</html>

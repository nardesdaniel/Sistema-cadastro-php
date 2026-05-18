<?php
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    try {

        //  Capturando e limpando dados do formulário
        $id = trim($_POST["id"] ?? "");
        $nome = trim($_POST["nm_nome"] ?? "");
        $telefone = trim($_POST["nr_telefone"] ?? "");
        $email = trim($_POST["ds_email"] ?? "");

        // checkbox: se não vier marcado → 0
        // $estcivil  = isset($_POST["ds_estcivil"]) ? 1 : 0;

        //  Validação simples (didática)
        if ($nome == "") {
            die("O nome é obrigatório.");
        }

        $sql = "INSERT INTO tb_clientes
                (id, nm_nome, nr_telefone, ds_email)
                VALUES
                (:id, :nome, :telefone, :email)";

        /*
        prepare -> é um método do PHP Data Objects (PDO) que prepara uma consulta SQL para execução, retornando um objeto

        O bindParam() no PHP PDO é um método usado para vincular (associar) uma variável PHP a um marcador nomeado (:nome) ou de interrogação (?) em uma consulta SQL preparada

        */


        $stmt = $pdo->prepare($sql);

        //  Bind dos parâmetros
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":nome", $nome);
        $stmt->bindParam(":telefone", $telefone);
        $stmt->bindParam(":email", $email);
        // $stmt->bindParam(":estcivil", $estcivil, PDO::PARAM_INT);

        //Executa
        $stmt->execute();

        echo "Cliente cadastrado com sucesso!";


    } catch (PDOException $e) {
        echo "Erro ao cadastrar: " . $e->getMessage();
    }

} else {
    echo "Erro no envio do formulário.";
}
?>
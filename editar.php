<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exemplo PHP PW1</title>
    <link rel="icon" type="image/icon" href="img/icon.png">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/estilo.css">
    <style>
        .centraliza {
            text-align: center;
        }

        .foto {
            width: 150px;
        }
    </style>
</head>
<?php
try {
    include "conexao.php";

    if (isset($_GET['id']) && is_numeric(base64_decode($_GET['id']))) {
        $id = base64_decode($_GET['id']);
    } else {
        throw new Exception("Moto não existe!");
    }

    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $sql = "SELECT * FROM tabelaimg WHERE Id = $id";
        $resultado = $conexao->query($sql);
        $dados = $resultado->fetch_assoc();

        $modelo  = $dados['Modelo'];
        $marca   = $dados['Marca'];
        $motor   = $dados['Motor'];
        $dt      = new DateTime($dados['DataCad'], new DateTimeZone("America/Sao_Paulo"));
        $dataCad = $dt->format("Y-m-d\TH:i");

    } else {
        $modelo  = $_POST['modelo'];
        $marca   = $_POST['marca'];
        $motor   = $_POST['motor'];
        $dataCad = $_POST['dataCad'];

        $sql = "UPDATE tabelaimg SET 
                    Modelo  = '" . htmlspecialchars($modelo) . "',
                    Marca   = '" . htmlspecialchars($marca)  . "',
                    Motor   = '" . htmlspecialchars($motor)  . "',
                    DataCad = '$dataCad'
                WHERE Id = $id";

        $resultado = $conexao->query($sql);

        echo <<<ALERT
            <div class="alert alert-info container alert-dismissible fade show" role="alert">
                <h2>Atualizado com sucesso!</h2>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <a href="index.php" class="btn btn-primary">Voltar</a>
            </div>\n
        ALERT;
    }
} catch (Exception $e) {
    echo <<<ALERT
        <div class="alert alert-danger container alert-dismissible fade show" role="alert">
            <h2>Aconteceu um erro:<br>
                {$e->getMessage()}
            </h2>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <a href="index.php" class="btn btn-primary">Voltar</a>
        </div>\n
    ALERT;
}
?>

<body>
    <main class="container">
        <h3>Semana 01 - Exemplo 13 - Editar Moto</h3>
        <?php $id = base64_encode($id); ?>
        <form name="moto" action="editar.php?id=<?= $id; ?>" method="post">

            <b>Modelo:</b>
            <input type="text" name="modelo" maxlength="50" style="width:400px"
                value="<?php echo $modelo; ?>" required><br><br>

            <b>Marca:</b>
            <input type="text" name="marca" maxlength="30" style="width:300px"
                value="<?php echo $marca; ?>"><br><br>

            <b>Motor:</b>
            <input type="text" name="motor" maxlength="20" style="width:200px"
                value="<?php echo $motor; ?>"><br><br>

            <b>Data de Cadastro:</b>
            <input type="datetime-local" name="dataCad"
                value="<?php echo $dataCad; ?>"><br><br>

            <input type="submit" class="btn btn-secondary" value="Ok">&nbsp;&nbsp;
            <input type="reset" class="btn btn-dark" value="Limpar">&nbsp;&nbsp;
            <a href="index.php" class="btn btn-primary">Cancelar</a>
        </form>
    </main>
</body>

</html>
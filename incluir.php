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
            width: 200px;
        }
    </style>
</head>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        include "conexao.php";

        $modelo  = $_POST['modelo'];
        $marca   = $_POST['marca'];
        $motor   = $_POST['motor'];
        $dataCad = $_POST['dataCad'];

        $target_dir  = "img/";
        $target_file = $target_dir . basename($_FILES["foto"]["name"]);
        $arquivo     = basename($_FILES["foto"]["name"]);

        $sql = "INSERT INTO tabelaimg (Modelo, Marca, Motor, DataCad, Imagem)
                VALUES ('$modelo', '$marca', '$motor', '$dataCad', '$arquivo')";

        $resultado = $conexao->query($sql);

        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            $mensagem = "Imagem " . htmlspecialchars(basename($_FILES["foto"]["name"])) . " enviada com sucesso.";
        } else {
            $mensagem = "Erro ao enviar a imagem.";
        }

        echo <<<ALERT
            <div class="alert alert-info container alert-dismissible fade show" role="alert">
                <h2>Cadastrado com sucesso!<br>
                    $mensagem
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <a href="index.php" class="btn btn-primary">Voltar</a>
            </div>\n
        ALERT;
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
}
?>

<body>
    <main class="container">
        <h3>Semana 01 - Exemplo 13 - Cadastro de Motos - Imagem</h3>
        <form name="moto" action="incluir.php" method="post" enctype="multipart/form-data">

            <b>Modelo:</b>
            <input type="text" name="modelo" maxlength="50" style="width:400px" required><br><br>

            <b>Marca:</b>
            <input type="text" name="marca" maxlength="30" style="width:300px"><br><br>

            <b>Motor:</b>
            <input type="text" name="motor" maxlength="20" style="width:200px"><br><br>

            <b>Data de Cadastro:</b>
            <input type="datetime-local" name="dataCad"><br><br>

            <input type="file" name="foto" id="imagemnova" accept="image/*"><br><br>
            <p>Pré-visualização:</p>
            <img src="img/SemImagem.png" id="preview" class="img-fluid img-thumbnail shadow mb-2 foto" alt="sem imagem"><br>

            <input type="submit" class="btn btn-secondary" value="Ok">&nbsp;&nbsp;
            <input type="reset" class="btn btn-dark" value="Limpar">&nbsp;&nbsp;
            <a href="index.php" class="btn btn-primary">Cancelar</a>
        </form>
    </main>

    <script>
        document.getElementById('imagemnova').addEventListener('change', function (event) {
            const file = event.target.files[0];
            const reader = new FileReader();
            reader.onload = function (e) {
                const img = document.getElementById('preview');
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    </script>
</body>

</html>
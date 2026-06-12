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

<body>
    <main class="container">
        <h3>Semana 01 - Exemplo 13 - Visualizar Moto</h3>
        <?php
        try {
            include "conexao.php";

            if (isset($_GET['id']) && is_numeric(base64_decode($_GET['id']))) {
                $id = base64_decode($_GET['id']);
            } else {
                header("Location: index.php");
            }

            $sql = "SELECT * FROM tabelaimg WHERE Id = $id";
            $query = $conexao->query($sql);

            if ($query->num_rows > 0) {
                $dados = $query->fetch_assoc();

                $modelo  = $dados['Modelo'];
                $marca   = $dados['Marca'];
                $motor   = $dados['Motor'];
                $dt      = new DateTime($dados['DataCad'], new DateTimeZone("America/Sao_Paulo"));
                $dataCad = $dt->format("d/m/Y H:i");

                if (empty($dados['Imagem'])) {
                    $imagem = "SemImagem.png";
                } else {
                    $imagem = $dados['Imagem'];
                }
            } else {
                throw new Exception("Moto não encontrada!");
            }
        } catch (Exception $e) {
            echo "<div class=\"alert alert-danger alert-dismissible fade show\" role=\"alert\">\n
                    <h2>Aconteceu um erro:<br>\n
                        {$e->getMessage()}\n
                    </h2>\n
                    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>\n
                </div>\n
                <a href=\"index.php\" class=\"btn btn-primary\">Voltar</a>\n";
        }
        ?>
        <?php if (!empty($modelo)): ?>
            <div class="row">
                <div class="col-md-6 col-lg-4 col-xl-4">
                    <div class="card shadow">
                        <img src="img/<?php echo $imagem; ?>" class="img-thumbnail img-fluid" alt="<?php echo $modelo; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $modelo; ?></h5>
                            <p class="card-text"><strong>Marca:</strong> <?php echo $marca; ?></p>
                            <p class="card-text"><strong>Motor:</strong> <?php echo $motor; ?></p>
                            <p class="card-text"><strong>Data de Cadastro:</strong> <?php echo $dataCad; ?></p>
                            <a href="index.php" class="btn btn-primary">Voltar</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>
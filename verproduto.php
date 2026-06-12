<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garage — Visualizar Moto</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="icon" type="image/icon" href="img/icon.png">
</head>

<body>

    <nav class="topbar">
        <a href="index.php" class="topbar-logo">Garage<span>.</span></a>
        <a href="index.php" class="btn-voltar">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Voltar ao catálogo
        </a>
    </nav>

    <?php
    try {
        include "conexao.php";

        if (isset($_GET['id']) && is_numeric(base64_decode($_GET['id']))) {
            $id = base64_decode($_GET['id']);
        } else {
            header("Location: index.php");
            exit;
        }

        $sql   = "SELECT * FROM tabelaimg WHERE Id = $id";
        $query = $conexao->query($sql);

        if ($query->num_rows > 0) {
            $dados   = $query->fetch_assoc();
            $modelo  = htmlspecialchars($dados['Modelo']);
            $marca   = htmlspecialchars($dados['Marca']);
            $motor   = htmlspecialchars($dados['Motor']);
            $dt      = new DateTime($dados['DataCad'], new DateTimeZone("America/Sao_Paulo"));
            $dataCad = $dt->format("d/m/Y H:i");
            $imagem  = !empty($dados['Imagem']) ? $dados['Imagem'] : null;
            $idEnc   = base64_encode($dados['Id']);
        } else {
            throw new Exception("Moto não encontrada!");
        }
    } catch (Exception $e) {
        echo '<div style="padding:2rem">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Erro:</strong> ' . $e->getMessage() . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
              </div>';
    }
    ?>

    <?php if (!empty($modelo)): ?>

    <div class="page-header">
        <div class="breadcrumb-row">
            <a href="index.php">Catálogo</a>
            <span>›</span>
            <span><?= $modelo ?></span>
        </div>
        <h1 class="page-title">Detalhes da moto</h1>
    </div>

    <div class="detail-wrap">

        <div class="foto-card">
            <?php if ($imagem): ?>
                <img src="img/<?= $imagem ?>" alt="<?= $modelo ?>">
            <?php else: ?>
                <div class="foto-card-ph">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828
                                 0L20 14M8 11a2 2 0 100-4 2 2 0 000 4zm12 5H4a2 2 0 01-2-2V7a2 2 0 012-2h16
                                 a2 2 0 012 2v10a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            <?php endif; ?>
            <div class="foto-card-footer">
                <?= $imagem ? htmlspecialchars($imagem) : 'Sem imagem cadastrada' ?>
            </div>
        </div>

        <div class="info-card">
            <div class="info-card-header">
                <div>
                    <div class="info-modelo"><?= $modelo ?></div>
                    <span class="info-marca"><?= $marca ?></span>
                </div>
                <span class="info-id"># <?= $dados['Id'] ?></span>
            </div>

            <div class="info-body">
                <div class="info-row">
                    <div class="info-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a2 2 0 014-4z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="info-lbl">Marca</div>
                        <div class="info-val"><?= $marca ?></div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                        </svg>
                    </div>
                    <div>
                        <div class="info-lbl">Motor</div>
                        <div class="info-val"><?= $motor ?></div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="info-lbl">Data de cadastro</div>
                        <div class="info-val"><?= $dataCad ?></div>
                    </div>
                </div>
            </div>

            <div class="info-actions">
                <a href="editar.php?id=<?= $idEnc ?>" class="btn-act btn-edit">Editar moto</a>
                <a href="#" class="btn-act btn-del"
                   data-bs-toggle="modal"
                   data-bs-target="#excluirModal"
                   data-produto="<?= $idEnc ?>">Apagar</a>
            </div>
        </div>

    </div>
    <?php endif; ?>

    <?php include "modal.php"; ?>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/dialogo.js"></script>
</body>
</html>

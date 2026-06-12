<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garage — Catálogo de Motos</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/styles.css">
	<link rel="icon" type="image/icon" href="img/icon.png">
</head>

<body>

    <!-- Topbar -->
    <nav class="topbar">
        <a href="index.php" class="topbar-logo">Garage<span>.</span></a>
        <a href="incluir.php" class="btn-novo">+ Nova moto</a>
    </nav>

    <!-- Page header + busca -->
    <div class="page-header">
        <div class="pb-4">
            <h1 class="page-title">Catálogo de motos</h1>
            <p class="page-subtitle">Gerencie seu estoque de motos cadastradas</p>
        </div>
        <form class="search-bar pb-2" action="#" method="post">
            <input type="search" name="filtro" placeholder="Buscar modelo ou marca..."
                   value="<?php echo isset($_POST['filtro']) ? htmlspecialchars($_POST['filtro']) : ''; ?>">
            <button type="submit" class="btn-buscar">Buscar</button>
        </form>
    </div>

    <?php
    try {
        include "conexao.php";

        if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['filtro'])) {
            $filtro = $conexao->real_escape_string($_POST['filtro']);
            $sql = "SELECT * FROM tabelaimg
                    WHERE Modelo LIKE '%$filtro%' OR Marca LIKE '%$filtro%'
                    ORDER BY Modelo";
        } else {
            $sql = "SELECT * FROM tabelaimg ORDER BY Modelo";
        }

        $query = $conexao->query($sql);
    ?>

    <!-- Grid de cards -->
    <div class="cards-grid">
        <?php if ($query->num_rows === 0): ?>
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p>Nenhuma moto encontrada.</p>
            </div>
        <?php endif; ?>

        <?php while ($dados = $query->fetch_assoc()):
            $id     = base64_encode($dados['Id']);
            $modelo = htmlspecialchars($dados['Modelo']);
            $marca  = htmlspecialchars($dados['Marca']);
            $motor  = htmlspecialchars($dados['Motor']);
            $dt     = new DateTime($dados['DataCad'], new DateTimeZone("America/Sao_Paulo"));
            $data   = $dt->format("d/m/Y");
            $imagem = !empty($dados['Imagem']) ? $dados['Imagem'] : null;
        ?>
        <div class="moto-card">

            <?php if ($imagem): ?>
                <img class="moto-card-img"
                     src="img/<?= $imagem ?>"
                     alt="<?= $modelo ?>">
            <?php else: ?>
                <div class="moto-card-img-placeholder">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14
                                 M8 11a2 2 0 100-4 2 2 0 000 4zm12 5H4a2 2 0 01-2-2V7a2 2 0 012-2h16a2 2 0 012 2v10a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            <?php endif; ?>

            <div class="moto-card-body">
                <p class="moto-card-modelo"><?= $modelo ?></p>
                <p class="moto-card-marca"><?= $marca ?></p>

                <div class="moto-card-info">
                    <!-- engine icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4
                                 m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                    <?= $motor ?>
                </div>

                <p class="moto-card-date">Cadastrado em <?= $data ?></p>
            </div>

            <div class="moto-card-actions">
                <a href="verproduto.php?id=<?= $id ?>" class="btn-action btn-ver">Ver</a>
                <a href="editar.php?id=<?= $id ?>"     class="btn-action btn-edit">Editar</a>
                <a href="#" class="btn-action btn-del"
                   data-bs-toggle="modal"
                   data-bs-target="#excluirModal"
                   data-produto="<?= $id ?>">Apagar</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <?php
    } catch (Exception $e) {
        echo '<div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                <strong>Erro:</strong> ' . $e->getMessage() . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
    }
    ?>

    <?php include "modal.php"; ?>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/dialogo.js"></script>
</body>
</html>

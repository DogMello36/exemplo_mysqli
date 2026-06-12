<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garage — Nova Moto</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="icon" type="image/icon" href="img/icon.png">
</head>

<?php
$feedback = null;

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
            $feedback = ['type' => 'success', 'msg' => 'Moto cadastrada com sucesso!'];
        } else {
            $feedback = ['type' => 'success', 'msg' => 'Moto cadastrada, mas a imagem não pôde ser enviada.'];
        }

    } catch (Exception $e) {
        $feedback = ['type' => 'error', 'msg' => $e->getMessage()];
    }
}
?>

<body>

    <!-- Topbar -->
    <nav class="topbar">
        <a href="index.php" class="topbar-logo">Garage<span>.</span></a>
        <a href="index.php" class="btn-voltar">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Voltar ao catálogo
        </a>
    </nav>

    <!-- Toast feedback -->
    <?php if (!empty($feedback)): ?>
    <div class="toast-wrap" id="toastWrap">
        <div class="toast-box <?= $feedback['type'] === 'success' ? 'success' : 'error' ?>">
            <div class="toast-icon">
                <?php if ($feedback['type'] === 'success'): ?>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                <?php else: ?>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                <?php endif; ?>
            </div>
            <div class="toast-text">
                <div class="toast-title"><?= $feedback['type'] === 'success' ? 'Sucesso!' : 'Erro' ?></div>
                <div><?= htmlspecialchars($feedback['msg']) ?></div>
            </div>
            <button class="toast-close" onclick="document.getElementById('toastWrap').remove()">✕</button>
        </div>
    </div>
    <?php endif; ?>

    <!-- Page header -->
    <div class="page-header">
        <div class="breadcrumb-row">
            <a href="index.php">Catálogo</a>
            <span>›</span>
            <span>Nova moto</span>
        </div>
        <h1 class="page-title">Cadastrar moto</h1>
    </div>

    <!-- Form -->
    <form action="incluir.php" method="post" enctype="multipart/form-data">
        <div class="form-wrap">

            <!-- Preview da foto -->
            <div class="preview-card">
                <img src="img/SemImagem.png" id="preview" class="preview-img" alt="Pré-visualização">
                <div class="preview-label">Pré-visualização da imagem</div>
                <div class="upload-zone">
                    <label for="imagemnova" class="upload-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        Selecionar foto
                    </label>
                    <input type="file" name="foto" id="imagemnova" accept="image/*">
                </div>
            </div>

            <!-- Campos -->
            <div class="fields-card">
                <div class="fields-header">Informações da moto</div>
                <div class="fields-body">

                    <div class="field-group">
                        <label class="field-label" for="modelo">Modelo</label>
                        <input class="field-input" type="text" id="modelo" name="modelo"
                               maxlength="50" placeholder="Ex: CB 600F Hornet" required>
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="marca">Marca</label>
                        <input class="field-input" type="text" id="marca" name="marca"
                               maxlength="30" placeholder="Ex: Honda">
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="motor">Motor</label>
                        <input class="field-input" type="text" id="motor" name="motor"
                               maxlength="20" placeholder="Ex: 600cc 4cil">
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="dataCad">Data de cadastro</label>
                        <input class="field-input" type="datetime-local" id="dataCad" name="dataCad">
                    </div>

                </div>
                <div class="fields-actions">
                    <button type="submit" class="btn-salvar">Salvar moto</button>
                    <button type="reset"  class="btn-limpar">Limpar</button>
                </div>
            </div>

        </div>
    </form>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-dismiss toast após 4s
        const toast = document.getElementById('toastWrap');
        if (toast) setTimeout(() => toast.remove(), 4000);

        document.getElementById('imagemnova').addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('preview').src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    </script>
</body>
</html>

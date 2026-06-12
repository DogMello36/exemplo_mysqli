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

<body>
	<main class="container">
		<h3>Semana 01 - Exemplo 13 - Listagem Geral de Produtos - Imagem</h3>
		<header class="mb-2">
			<div class="row">
				<div class="col-sm-12 col-6">
					<a href="incluir.php" class="btn btn-primary">Incluir</a>
				</div>
			</div>
			<div class="row"> <!-- Form acrescentado para fazer o filtro/consulta -->
				<div class="col-sm-12 col-md-6 col-lg-6 col-xl-6">

					<form action="#" method="post">
						<fieldset>
							<legend></legend>
							<label for="busca">Pesquisar:</label>
							<input type="search" size="30" maxlength="50" placeholder="Digite o nome ou parte dele"
								id="busca" name="filtro">
							<input type="submit" value="Pesquisar" class="btn btn-secondary">
						</fieldset>
					</form>
				</div>
			</div>
		</header>
		<?php
		try {
			// include_once "conexao.php";
			// require "conexao.php";
			// require_once "conexao.php";
			include "conexao.php";

			// ajustando a instrução select para ordenar por produto
			//$query = mysqli_query($conexao, "select * from tabelaimg order by produto");
			$sql = "";
			if ($_SERVER["REQUEST_METHOD"] == "POST") {
				$filtro = $_POST["filtro"];
				$sql = "select * from tabelaimg where Modelo like '%$filtro%' order by Modelo";
			} else {
				$sql = "select * from tabelaimg order by Modelo";
			}

			$query = $conexao->query($sql);

			echo <<<DOC
				<table class="table table-info table-hover">
					<tr>
						<th width="30px">Id</th>
						<th width="150px">Modelo</th>
						<th width="100px">Marca</th>
						<th width="100px">Motor</th>
						<th width="100px">Data Cad.</th>
						<th width="100px">Imagem</th>
						<th width="200px">Ações</th>
					</tr>\n
				DOC;

			while ($dados = mysqli_fetch_array($query)) {
				echo "\t\t\t<tr>\n";
				echo "\t\t\t\t<td class=\"centraliza\">{$dados['Id']}</td>\n";
				echo "\t\t\t\t<td>" . $dados['Modelo'] . "</td>\n";
				echo "\t\t\t\t<td>" . $dados['Marca'] . "</td>\n";
				echo "\t\t\t\t<td>" . $dados['Motor'] . "</td>\n";
				echo "\t\t\t\t<td>" . date('d/m/Y', strtotime($dados['DataCad'])) . "</td>\n";

				if (empty($dados['Imagem'])) {
					$imagem = "SemImagem.png";
				} else {
					$imagem = $dados['Imagem'];
				}

				$id = base64_encode($dados['Id']);
				echo "\t\t\t\t<td>
					<a href=\"verproduto.php?id=$id\">
						<img src=\"img/$imagem\" class=\"foto img-thumbnail shadow\">
					</a>
				</td>\n";
				echo "\t\t\t\t<td>
					<a href=\"verproduto.php?id=$id\" class=\"btn btn-primary\">Visualizar</a>&nbsp;&nbsp;
					<a href=\"editar.php?id=$id\" class=\"btn btn-primary\">Editar</a>&nbsp;&nbsp;
					<a href=\"#\" class=\"btn btn-primary\" data-bs-toggle=\"modal\" data-bs-target=\"#excluirModal\" data-produto=\"$id\">Apagar</a>
				</td>\n";
				echo "\t\t\t</tr>\n";
			}
			echo "\t\t</table>\n";

			//mysqli_close($conexao);
			//$conexao = null;
		
		} catch (Exception $e) {
			echo "<div class=\"alert alert-danger alert-dismissible fade show\" role=\"alert\">\n
					<h2>Aconteceu um erro:<br>\n
						{$e->getMessage()}\n
					</h2>\n
					<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>\n
				</div>\n";
		}
		?>
	</main>
	<?php include "modal.php";  //Acrescentado para incluir o modal ?>
	<script src="js/bootstrap.bundle.min.js"></script>
	<script src="js/dialogo.js"></script> <!-- Acrescentado para personalizar o modal -->
</body>

</html>
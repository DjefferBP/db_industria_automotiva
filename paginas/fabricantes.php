<?php
include_once("../php/conexao.php");

$porPagina = 10;                      // itens por página
$pagina = isset($_GET['pg']) ? (int) $_GET['pg'] : 1;
if ($pagina < 1) {
    $pagina = 1;
}
$inicio = ($pagina - 1) * $porPagina;

$total = $pdo->query('SELECT COUNT(*) FROM tb_fabricantes')->fetchColumn();
$paginas = ceil($total / $porPagina);

$stmt = $pdo->prepare('SELECT * FROM tb_fabricantes LIMIT :inicio, :qtd');
$stmt->bindValue(':inicio', $inicio, PDO::PARAM_INT);
$stmt->bindValue(':qtd', $porPagina, PDO::PARAM_INT);
$stmt->execute();
$fabricantes = $stmt->fetchAll(PDO::FETCH_ASSOC);


$jsonFabricante = null;
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fabricantes</title>
    <link rel="stylesheet" href="../styles/index.css" class="css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
        </script>

    <script src="../scripts/fabricante.js"> </script>
</head>

<body>
    <div class='container'>
        <?php include '../navs/nav_fabricantes.php'; ?>

        <div class="content">
            <?php include '../navs/nav_fabricante_paginas.php'; ?>

            <div class="veiculos">

                <h2>Cadastro de Fabricantes</h2>
                <form action="../php/cadastrar_fabricante.php" method="POST">
                    <input type="hidden" id="fabricanteId" name="id_fabricante">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome do Fabricante</label>
                        <input type="text" class="form-control w-50" id="nome" name="nome_fabricante" required>
                    </div>
                    <div class="mb-3">
                        <label for="pais" class="form-label">País de Origem</label>
                        <input type="text" class="form-control w-50" id="pais" name="pais_origem" required>
                    </div>
                    <button type="submit" class="btn btn-success w-50" id="btnCadastro">Cadastrar</button>
                    <button type='submit' class="btn btn-info w-50" style="display: none;"
                        id="btnAtualizar">Atualizar</button>
                </form>
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Nome Fabricante</th>
                            <th scope="col">País</th>
                        </tr>

                    </thead>
                    <tbody>
                        <?php
                        include('../class/fabricante.php');
                        foreach ($fabricantes as $fabricante) {
                            $objFabricante = new Fabricante($fabricante['id_fabricante'], $fabricante['nome_fabricante'], $fabricante['pais_origem']);
                            $jsonFabricante = json_encode([
                                'id' => $objFabricante->getId(),
                                'nome' => $objFabricante->getNome(),
                                'pais' => $objFabricante->getPaisOrigem()
                            ]);
                            echo "<tr>
                                    <td>{$objFabricante->getNome()}</td>
                                    <td>{$objFabricante->getPaisOrigem()}</td>
                                    <td>
                                        <button class='btn btn-sm btn-info' onclick='editarFabricante({$jsonFabricante})'>Editar</button>
                                        <a href='../php/excluir_fabricante.php?id={$objFabricante->getId()}' class='btn btn-sm btn-danger' onclick='return confirm(\"Tem certeza que deseja excluir este fabricante?\")'>Excluir</a>
                                    </td>
                                </tr>";
                        }
                        ?>
                    </tbody>
                </table>

                <?php if ($paginas > 1): ?>
                    <nav>
                        <ul class="pagination justify-content-end">
                            <?php for ($i = 1; $i <= $paginas; $i++): ?>
                                <li class="page-item <?= $i === $pagina ? 'active' : '' ?>">
                                    <a class="page-link" href="?pg=<?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>
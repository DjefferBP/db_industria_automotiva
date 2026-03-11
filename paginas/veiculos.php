<?php
include_once("../php/conexao.php");

$porPagina = 10;                      // itens por página
$pagina = isset($_GET['pg']) ? (int) $_GET['pg'] : 1;
if ($pagina < 1) {
    $pagina = 1;
}
$inicio = ($pagina - 1) * $porPagina;

$total = $pdo->query('SELECT COUNT(*) FROM tb_veiculos')->fetchColumn();
$paginas = ceil($total / $porPagina);

$stmt = $pdo->prepare('SELECT * FROM tb_veiculos LIMIT :inicio, :qtd');
$stmt->bindValue(':inicio', $inicio, PDO::PARAM_INT);
$stmt->bindValue(':qtd', $porPagina, PDO::PARAM_INT);
$stmt->execute();
$veiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$nome_fabricantes = $pdo->query('SELECT id_fabricante, nome_fabricante FROM tb_fabricantes')->fetchAll(PDO::FETCH_ASSOC);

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
        <?php include '../navs/nav_veiculos.php'; ?>

        <div class="content">
            <?php include '../navs/nav_veiculos_pagina.php'; ?>

            <div class="veiculos">

                <h2>Cadastro de Veículos</h2>
                <form action="../php/cadastrar_veiculo.php" method="POST">
                    <input type="hidden" id="veiculoId" name="id_veiculo">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Modelo</label>
                        <input type="text" class="form-control w-50" id="modelo" name="modelo" required>
                    </div>
                    <div class="mb-3">
                        <label for="pais" class="form-label">Ano de fabricação</label>
                        <input type="date" class="form-control w-50" id="pais" name="ano_fabricacao" required>
                    </div>
                    <div class="mb-3">
                        <label for="valor" class="form-label">Valor da tabela</label>
                        <input type="number" class="form-control w-50" id="valor" name="valor_tabela" required>
                    </div>
                        <div class="mb-3">
                            <label for="fabricante" class="form-label">Fabricante</label>
                            <select class="form-select w-50" id="fabricante" name="id_fabricante" required >
                                <option value="">Selecione um fabricante</option>
                                <?php foreach ($nome_fabricantes as $fabricante): ?>
                                    <option value="<?= $fabricante['id_fabricante'] ?>"><?= $fabricante['nome_fabricante'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                    <button type="submit" class="btn btn-success w-50" id="btnCadastro">Cadastrar</button>
                    <button type='submit' class="btn btn-info w-50" style="display: none;"
                        id="btnAtualizar">Atualizar</button>
                </form> 
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Modelo</th>
                            <th scope="col">Ano de Fabricação</th>
                            <th scope="col">Valor da tabela</th>
                        </tr>

                    </thead>
                    <tbody>
                        <?php
                        include('../class/veiculo.php');
                        foreach ($veiculos as $veiculo) {
                            $objVeiculo = new Veiculo($veiculo['id_veiculo'], $veiculo['modelo'], $veiculo['ano_fabricacao'], $veiculo['valor_tabela']);
                            $jsonVeiculo = json_encode([
                                'id' => $objVeiculo->getId(),
                                'modelo' => $objVeiculo->getModelo(),
                                'ano_fabricacao' => $objVeiculo->getAnoFabricacao(),
                                'valor_tabela' => $objVeiculo->getValorTabela()
                            ]);
                            echo "<tr>
                                    <td>{$objVeiculo->getModelo()}</td>
                                    <td>{$objVeiculo->getAnoFabricacao()}</td>
                                    <td>R$ {$objVeiculo->getValorTabela()}</td>
                                    <td>
                                        <button class='btn btn-sm btn-info' onclick='editarVeiculo({$jsonVeiculo})'>Editar</button>
                                        <a href='../php/excluir_veiculo.php?id={$objVeiculo->getId()}' class='btn btn-sm btn-danger' onclick='return confirm(\"Tem certeza que deseja excluir este veículo?\")'>Excluir</a>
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
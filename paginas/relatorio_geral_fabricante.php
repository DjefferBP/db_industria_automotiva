<?php
include_once("../php/conexao.php");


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
                <h2>Relatório geral dos fabricantes</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Nome Fabricante</th>
                            <th scope="col">País</th>
                            <th scope="col">Total de Veículos</th>

                        </tr>

                    </thead>
                    <tbody>
                        <?php
                        include('../class/fabricante.php');
                        $fabricantes = $pdo->query('SELECT f.nome_fabricante, f.pais_origem, COUNT(v.id_fabricante_fk) as total_veiculos_marca
                        FROM tb_fabricantes f
                        left join tb_veiculos v on v.id_fabricante_fk = f.id_fabricante
                        GROUP BY(f.nome_fabricante)')->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($fabricantes as $fabricante) {
                            echo "<tr>
                                    <td>{$fabricante['nome_fabricante']}</td>
                                    <td>{$fabricante['pais_origem']}</td>
                                    <td>{$fabricante['total_veiculos_marca']}</td>
                                </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>
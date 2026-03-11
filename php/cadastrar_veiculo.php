<?php 
$modelo = $_POST['modelo'];
$data_fabricacao = $_POST['ano_fabricacao'];
$valor_tabela = $_POST['valor_tabela'];
$id_fabricante = $_POST['id_fabricante'];
$id_veiculo = $_POST['id_veiculo'];
$e_edicao = $id_veiculo > 0 ? true : false;

include ('conexao.php');
if ($modelo && $data_fabricacao && $valor_tabela && $id_fabricante) {
    
    if ($id_veiculo) {
        if (strtotime($data_fabricacao) > strtotime(date('Y-m-d'))) {
            echo "<script>alert('A data de fabricação não pode ser futura!'); window.location.href = '../paginas/veiculos.php';</script>";
            exit;
        }
        $stmt = $pdo->prepare('UPDATE tb_veiculos SET modelo = ?, ano_fabricacao = ?, valor_tabela = ?, id_fabricante_fk = ? WHERE id_veiculo = ?');
        $stmt->execute([$modelo, date('Y', strtotime($data_fabricacao)), $valor_tabela, $id_fabricante, $id_veiculo]);
    } else {
        if (strtotime($data_fabricacao) > strtotime(date('Y-m-d'))) {
            echo "<script>alert('A data de fabricação não pode ser futura!'); window.location.href = '../paginas/veiculos.php';</script>";
            exit;
        }
        $stmt = $pdo->prepare('INSERT INTO tb_veiculos (modelo, ano_fabricacao, valor_tabela, id_fabricante_fk) VALUES (?, ?, ?, ?)');
        $stmt->execute([$modelo, date('Y', strtotime($data_fabricacao)), $valor_tabela, $id_fabricante]);
    }
    if ($stmt->rowCount() > 0){
        if ($e_edicao) {
            echo "<script>alert('Veículo atualizado com sucesso!'); window.location.href = '../paginas/veiculos.php';</script>";
        } else {
            echo "<script>alert('Veículo cadastrado com sucesso!'); window.location.href = '../paginas/veiculos.php';</script>";
        }
    } else {
        if ($e_edicao) {
            echo "<script>alert('Erro ao atualizar veículo: " . $stmt->errorInfo()[2] . "'); window.location.href = '../paginas/veiculos.php';</script>";
        } else {
            echo "<script>alert('Erro ao cadastrar veículo: " . $stmt->errorInfo()[2] . "'); window.location.href = '../paginas/veiculos.php';</script>";
        }
    }
}
?>
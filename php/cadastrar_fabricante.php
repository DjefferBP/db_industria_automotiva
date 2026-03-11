<?php 
$nome_fabricante = $_POST['nome_fabricante'];
$pais_fabricante = $_POST['pais_origem'];
$id_fabricante = $_POST['id_fabricante'];
$e_edicao = $id_fabricante > 0 ? true : false;

include ('conexao.php');
if ($nome_fabricante && $pais_fabricante){
    $tem_igual = $pdo->query("SELECT * FROM tb_fabricantes WHERE nome_fabricante = '$nome_fabricante'")->fetch();
    
    if ($id_fabricante) {
        $stmt = $pdo->prepare('UPDATE tb_fabricantes SET nome_fabricante = ?, pais_origem = ? WHERE id_fabricante = ?');
        $stmt->execute([$nome_fabricante, $pais_fabricante, $id_fabricante]);
    } else {
        if ($tem_igual){
            echo "<script>alert('Já existe um fabricante com esse nome!'); window.location.href = '../paginas/fabricantes.php';</script>";
            exit;
        }
        $stmt = $pdo->prepare('INSERT INTO tb_fabricantes (nome_fabricante, pais_origem) VALUES (?, ?)');
        $stmt->execute([$nome_fabricante, $pais_fabricante]);
    }
    if ($stmt->rowCount() > 0){
        if ($e_edicao) {
            echo "<script>alert('Fabricante atualizado com sucesso!'); window.location.href = '../paginas/fabricantes.php';</script>";
        } else {
            echo "<script>alert('Fabricante cadastrado com sucesso!'); window.location.href = '../paginas/fabricantes.php';</script>";
        }
    } else {
        if ($e_edicao) {
            echo "<script>alert('Erro ao atualizar fabricante: " . $stmt->errorInfo()[2] . "'); window.location.href = '../paginas/fabricantes.php';</script>";
        } else {
            echo "<script>alert('Erro ao cadastrar fabricante: " . $stmt->errorInfo()[2] . "'); window.location.href = '../paginas/fabricantes.php';</script>";
        }
    }
}
?>
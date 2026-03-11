<?php 
$id_fabricante = $_GET['id'] ?? null;
if (!$id_fabricante) {
    header('Location: ../paginas/fabricantes.php');
    exit;
}

include_once ('conexao.php');
$stmt = $pdo->prepare('DELETE FROM tb_fabricantes WHERE id_fabricante = ?');
$stmt->execute([$id_fabricante]);
if ($stmt->rowCount() > 0) {
    echo "<script>alert('Fabricante excluído com sucesso'); window.location.href = '../paginas/fabricantes.php';</script>";
} else {
    echo "<script>alert('Erro ao excluir fabricante: " . $stmt->errorInfo()[2] . "'); window.location.href = '../paginas/fabricantes.php';</script>";
}
?>
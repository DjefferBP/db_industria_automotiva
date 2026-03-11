<?php 
$id_veiculo = $_GET['id'] ?? null;
if (!$id_veiculo) {
    header('Location: ../paginas/veiculos.php');
    exit;
}

include_once ('conexao.php');
$stmt = $pdo->prepare('DELETE FROM tb_veiculos WHERE id_veiculo = ?');
$stmt->execute([$id_veiculo]);
if ($stmt->rowCount() > 0) {
    echo "<script>alert('Veículo excluído com sucesso'); window.location.href = '../paginas/veiculos.php';</script>";
} else {
    echo "<script>alert('Erro ao excluir veículo: " . $stmt->errorInfo()[2] . "'); window.location.href = '../paginas/veiculos.php';</script>";
}
?>
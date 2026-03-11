function editarVeiculo(veiculo) {
    modelo = veiculo.modelo;
    ano_fabricacao = veiculo.ano_fabricacao;
    valor_tabela = veiculo.valor_tabela;
    id = veiculo.id;

    document.getElementById('modelo').value = modelo;
    document.getElementById('ano_fabricacao').value = ano_fabricacao;
    document.getElementById('valor_tabela').value = valor_tabela;
    document.getElementById('btnAtualizar').style.display = 'block';
    document.getElementById('btnCadastro').style.display = 'none';
    document.getElementById('veiculoId').value = id; 
}


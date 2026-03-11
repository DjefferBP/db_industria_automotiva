function editarFabricante(fabricante) {
    nome = fabricante.nome;
    pais = fabricante.pais;
    id = fabricante.id;

    document.getElementById('nome').value = nome;
    document.getElementById('pais').value = pais;
    document.getElementById('btnAtualizar').style.display = 'block';
    document.getElementById('btnCadastro').style.display = 'none';
    document.getElementById('fabricanteId').value = id; 
}
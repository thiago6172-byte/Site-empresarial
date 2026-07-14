

   function mostrarCampoCartao() {
    const cartaoSelecionado = document.getElementById("pag1").checked;
    const campoCartao = document.getElementById("campo-cartao");
    campoCartao.style.display = cartaoSelecionado ? "block" : "none";
}
function enviar() {
    let nome = document.getElementById("nome"),
        r1 = document.getElementById("pag1"),
        r2 = document.getElementById("pag2"),
        numCartao = document.getElementById("numCartao");

    if (nome.value.trim() === "") {
        alert("O nome é obrigatório");
        return false;
    }

    if (!r1.checked && !r2.checked) {
        alert("Selecione uma opção de pagamento");
        return false;
    }
    if (r1.checked) {
        let numero = numCartao.value.replace(/\s+/g, '');
        if (!/^\d{13,19}$/.test(numero)) {
            alert("Digite um número de cartão válido (13 a 19 dígitos)");
            return false;
        }
    }
    return true;
}
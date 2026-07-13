// Arquivo JavaScript assincrono do Frontend - js/app.js
document.addEventListener("DOMContentLoaded", () => {
    carregarProdutos();
});

async function carregarProdutos() {
    try {
        const response = await fetch("api/produtos.php");
        const data = await response.json();
        
        let container = document.getElementById("produtos-container");
        container.innerHTML = "";
        
        data.forEach(p => {
            container.innerHTML += "<tr class='border-b border-slate-100'>" +
                "<td class='p-4 font-bold'>" + p.nome + "</td>" +
                "<td class='p-4'>" + p.lote + "</td>" +
                "<td class='p-4'>" + p.validade + "</td>" +
                "<td class='p-4 font-semibold'>" + p.quantidade + " un</td>" +
                "<td class='p-4'>R$ " + parseFloat(p.preco).toFixed(2) + "</td>" +
            "</tr>";
        });
    } catch (err) {
        console.error("Falha ao comunicar com o servidor PHP:", err);
    }
}
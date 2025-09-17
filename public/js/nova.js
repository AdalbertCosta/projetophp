document.getElementById("formNovaDemanda").addEventListener("submit", function(e){
    e.preventDefault();

    const formData = new FormData(this);

    fetch("../../index.php?acao=salvar", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === "ok"){
            alert("✅ Demanda criada com sucesso!");
            window.location.href = "listar.html";
        } else {
            alert("❌ Erro: " + data.mensagem);
        }
    })
    .catch(err => {
        console.error("Erro:", err);
        alert("❌ Falha ao salvar demanda");
    });
});

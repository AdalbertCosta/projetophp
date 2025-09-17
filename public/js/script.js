document.addEventListener("DOMContentLoaded", () => {
  const tabelaBody = document.querySelector("#tabelaDemandas tbody");
  const API = "index.php"; // relativo à raiz do projeto

  // =============================
  // Ativar botões de salvar retorno
  // =============================
  function ativarRetornoBtns() {
    document.querySelectorAll(".btn-retorno").forEach(btn => {
      btn.addEventListener("click", () => {
        const id = btn.dataset.id;
        const textarea = document.querySelector(`.retorno-input[data-id="${id}"]`);
        const retorno = textarea.value;

        fetch(`${API}?acao=atualizarRetorno`, {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: `id=${id}&retorno=${encodeURIComponent(retorno)}`
        })
          .then(async res => {
            const text = await res.text();
            console.log("Resposta bruta:", text); // 👀 debug no console
            try {
              return JSON.parse(text);
            } catch (e) {
              throw new Error("Resposta não é JSON: " + text);
            }
          })
          .then(resp => {
            if (resp.status === "ok") {
              alert("✅ " + (resp.mensagem || "Retorno atualizado!"));

              // Atualiza visualmente a célula do retorno
              const tdRetorno = textarea.closest("tr").querySelector("td:nth-child(8)");
              tdRetorno.textContent = retorno || "-";
            } else {
              alert("⚠️ " + (resp.mensagem || "Erro ao atualizar retorno."));
            }
          })
          .catch(err => console.error("Erro ao salvar retorno:", err));
      });
    });
  }

  // =============================
  // Ativar selects de status
  // =============================
  function ativarStatusSelect() {
    document.querySelectorAll(".status-select").forEach(select => {
      select.addEventListener("change", () => {
        const id = select.dataset.id;
        const novoStatus = select.value;

        fetch(`${API}?acao=atualizarStatus`, {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: `id=${id}&status=${encodeURIComponent(novoStatus)}`
        })
          .then(async res => {
            const text = await res.text();
            console.log("Resposta bruta:", text); // 👀 debug
            try {
              return JSON.parse(text);
            } catch (e) {
              throw new Error("Resposta não é JSON: " + text);
            }
          })
          .then(resp => {
            if (resp.status === "ok") {
              alert("✅ " + (resp.mensagem || "Status atualizado!"));
            } else {
              alert("⚠️ " + (resp.mensagem || "Erro ao atualizar status."));
            }
          })
          .catch(err => console.error("Erro ao atualizar status:", err));
      });
    });
  }

  // =============================
  // Inicialização
  // =============================
  ativarRetornoBtns();
  ativarStatusSelect();
});

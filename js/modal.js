const buttons = document.querySelectorAll(".button-modal");
const modal = document.querySelector("#meuModal");
const buttonClose = document.querySelector(".close-modal");
const inputId = document.querySelector("#id_despesa_input");
const inputNome = document.querySelector("#nome_despesa");

buttons.forEach(button => {
  button.addEventListener("click", function () {
    const id = this.dataset.id; 
    const nome_despesa = this.dataset.nome;

    inputId.value = id;         
    inputNome.innerText = nome_despesa;

    modal.showModal();
  });
});

buttonClose.onclick = function () {
  modal.close();
};
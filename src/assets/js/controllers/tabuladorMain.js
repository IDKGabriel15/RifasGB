document.addEventListener("DOMContentLoaded", () => {
    const tablero = document.getElementById("tablero");
  
    fetch(`assets/models/funciones.php?opc=traerBoletos`)
      .then(response => response.json())
      .then(boletos => {
        boletos.forEach(boleto => {
          const casilla = document.createElement("div");
          casilla.classList.add("casilla");
          casilla.textContent = boleto.boleto;
  
          if (parseInt(boleto.vendido) === 1) {
            casilla.classList.add("vendido");
          }
  
          // Espacio para tu lógica de click
          casilla.addEventListener("click", () => {
            if (boleto.vendido != 1) {
                window.location.href = `https://api.whatsapp.com/send?phone=5216647688630&text=%C2%A1Hola!%20%F0%9F%91%8B%20Me%20gustar%C3%ADa%20comprar%20el%20boleto%20%23${boleto.boleto}%20de%20la%20rifa.`;
            }
          });
  
          tablero.appendChild(casilla);
        });
      })
      .catch(error => {
        console.error("Error al cargar los boletos:", error);
      });
  });
  
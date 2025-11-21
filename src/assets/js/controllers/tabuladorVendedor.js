let boletosAComprar = [];


function boletos() {

    fetch(`assets/models/funciones.php?opc=traerBoletos`)
        .then(response => response.json())
        .then(boletos => {
            const tablero = document.getElementById('tablero');
            tablero.innerHTML = "";
            boletos.forEach(boleto => {
                if (boleto.vendido != 1) {
                    const div = document.createElement('div');
                    div.classList.add('casilla');
                    div.addEventListener("click", () => {
                        if (!(boletosAComprar.includes(boleto.boleto))) {
                            div.classList.add('vendido');
                            boletosAComprar.push(boleto.boleto);
                        } else {
                            div.classList.remove('vendido');
                            const indice = boletosAComprar.indexOf(boleto.boleto);
                            if (indice !== -1) {
                                boletosAComprar.splice(indice, 1);
                            }
                        }
                        console.log(boletosAComprar);
                    });

                    const div2 = document.createElement('div');
                    div2.classList.add('contenido');

                    const span = document.createElement('span');
                    span.classList.add('numero');
                    span.innerText = boleto.boleto;
                    if (boleto.vendido == 1) div2.innerHTML += '<i class="fa fa-check"></i>';

                    div2.appendChild(span);
                    div.appendChild(div2);
                    tablero.appendChild(div);
                }
            });
        })
}
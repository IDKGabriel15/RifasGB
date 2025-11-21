const formMisBoletos = document.getElementById('submitMisBoletosVendidos');
const divTabla = document.getElementById('misBoletosVendidos');

formMisBoletos.addEventListener("submit", function(event) {
    event.preventDefault();
    const formData = new FormData(event.target);
    
    fetch(`assets/models/funciones.php?opc=misBoletosVendidos&fecha=${formData.get('fechaBoletosVendidos')}`, {
    method: "POST",
        body: formData,
    })
    .then(response => response.json())
    .then(data => {
        console.log(data);

        const tbody = document.querySelector("#misBoletosVendidos tbody");
        tbody.innerHTML = ""; // Limpia la tabla antes de agregar nuevos datos

        if (data.length === 0) {
            tbody.innerHTML = "<tr><td colspan='6'>No se encontraron registros.</td></tr>";
        } else {
            data.forEach(venta => {
                const fila = document.createElement("tr");
                
                fila.innerHTML = `
                    <td>${venta.vendedor}</td>
                    <td>${venta.telefono_vendedor}</td>
                    <td>${venta.boleto}</td>
                    <td>${venta.cliente}</td>
                    <td>${venta.telefono_cliente}</td>
                    <td>${venta.fechaVenta}</td>
                `;
                
                tbody.appendChild(fila);
            });
        }
    })
    .catch(error => console.error("Error al obtener los boletos vendidos:", error));
});

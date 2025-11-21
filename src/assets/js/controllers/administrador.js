const tablas = ['vw_ventas_detalle', 'boletos', 'vendedores', 'clientes', 'rifas'];


document.addEventListener("DOMContentLoaded", iniciarTablas());

async function iniciarTablas() {
    await traerTablas(tablas);

    tablas.forEach(tabla => {
        $(`#tabla-${tabla}`).DataTable({
            responsive: true,
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print', 'colvis']
        });
    });
}

async function traerTablas(tablas) {
    try {
        for (const tabla of tablas) {
            const response = await fetch(`assets/models/funciones.php?opc=traerTablas&tabla=${tabla}`);
            const data = await response.json();
            imprimirTablas(data, tabla);
        }
    } catch (error) {
        console.error("Error al traer las tablas:", error);
    }
}


function imprimirTablas(data, tabla) {
    // Genera las cabeceras (thead)
    const thead = document.getElementById(`head-${tabla}`);
    thead.innerHTML = "";
    const trhead = document.createElement('tr');
    Object.keys(data[0]).forEach(titulo => {
        const th = document.createElement('th');
        th.innerText = titulo;
        trhead.appendChild(th);
    });

    const thBotones = document.createElement('th');
    thBotones.innerText = "Opciones";
    trhead.appendChild(thBotones);
    thead.appendChild(trhead);

    // Genera las filas del cuerpo (tbody)
    const tbody = document.getElementById(`body-${tabla}`);
    tbody.innerHTML = "";
    data.forEach(registro => {
        valores = Object.values(registro);
        const trbody = document.createElement('tr');
        valores.forEach(valor => {
            const td = document.createElement('td');
            td.innerText = valor;
            trbody.appendChild(td);
        });

        // Agrega una columna de opciones

        const tdOpciones = document.createElement('td');
        tdOpciones.innerHTML = `
            <button class="btn btn-info">Editar</button>
            <button onclick="borrarRegistro(${valores[0]}, '${tabla}');" class="btn btn-danger">Borrar</button>
        `;
        trbody.appendChild(tdOpciones);
        tbody.appendChild(trbody);
    });

}

function borrarRegistro(id, tabla) {
    if (tabla == 'vw_ventas_detalle') tabla = 'ventas';

    const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: "btn btn-success",
            cancelButton: "btn btn-danger"
        },
        buttonsStyling: false
    });
    swalWithBootstrapButtons.fire({
        title: "¿Estas seguro de eliminar el registro?",
        text: "No se podra revertir la acción",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, Eliminar!",
        cancelButtonText: "No, cancelar!",
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`assets/models/funciones.php?opc=borrarRegistro&tabla=${tabla}&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        swalWithBootstrapButtons.fire({
                            title: "¡Eliminado!",
                            text: "El registro ha sido eliminado.",
                            icon: "success"
                        });
                    } else {
                        swalWithBootstrapButtons.fire({
                            title: "Error",
                            text: "No se pudo borrar el registro",
                            icon: "error"
                        });
                    }
                });

            swalWithBootstrapButtons.fire({
                title: "¡Eliminado!",
                text: "El registro ha sido eliminado.",
                icon: "success"
            });
        } else if (
            /* Read more about handling dismissals below */
            result.dismiss === Swal.DismissReason.cancel
        ) {
            swalWithBootstrapButtons.fire({
                title: "Cancelado",
                text: "No se ha borrado el registro",
                icon: "error"
            });
        }
    });
}
//Containers
const crearVendedorContainer = document.querySelector(".crearVendedor-container");
const crearContainer = document.querySelector(".crear-container");
const comprarContainer = document.querySelector(".comprar-container");
const optionContainer = document.querySelector(".option-container");
const confirmarCompraContainer = document.querySelector(".confirmarCompra-container");

//Boton de x en parte superior-derecha para salir
const cerrarBotones = document.querySelectorAll(".cerrar-boton");

//Botones de inicio en optionContainer
const crearBoton = document.getElementById("crearBoton");
const comprarBoton = document.getElementById("comprarBoton");
const crearVendedorBoton = document.getElementById("crearVendedorBoton");

//Botones de tipo submit dentro de cada container
const submitCrearBoton = document.getElementById("submitCrearBoton");
const submitComprarBoton = document.getElementById("submitComprarBoton");
const submitCrearVendedor = document.getElementById("submitCrearVendedor");
const submitConfirmarCompra = document.getElementById("submitConfirmarCompra");

// elementos de los forms
const nombre = document.getElementById("nombre");
const apellido = document.getElementById("apellido");
const telefono = document.getElementById("telefono");
const telefonoCompra = document.getElementById("telefonoCompra");
const numeroBoleto = document.getElementById("numeroBoleto");
const pagado = document.getElementById("pagado");
const div_cliente_info = document.getElementById("cliente_info");
const span_nombreCliente = document.getElementById("nombreCliente");
const span_apellidoCliente = document.getElementById("apellidoCliente");

//Precio del boelto
const precioBoleto = 80;
let nombreCliente = "";
let apellidoCliente = "";

const irPrincipal = () => {
    if (crearVendedorContainer != null)
        crearVendedorContainer.style.display = "none";
    crearContainer.style.display = "none";
    comprarContainer.style.display = "none";
    confirmarCompraContainer.style.display = "none";
    confirmarCompraContainer.innerHTML = "";
    optionContainer.style.display = "block";
    borrarDataForms();
};

const borrarDataForms = () => {
    submitCrearBoton.reset();
    submitComprarBoton.reset();
    if (crearVendedorContainer != null) submitCrearVendedor.reset();
    div_cliente_info.style.display = "none";
    span_nombreCliente.textContent = "";
    span_apellidoCliente.textContent = "";
    boletosAComprar = [];
    boletos();
};

// Ocultar los formularios inicialmente
crearContainer.style.display = "none";
comprarContainer.style.display = "none";
if (crearVendedorContainer != null)
    crearVendedorContainer.style.display = "none";
// Mostrar el formulario de crear usuario
crearBoton.addEventListener("click", function() {
    crearContainer.style.display = "block";
    optionContainer.style.display = "none";
});

// Mostrar el formulario de compra de boleto
comprarBoton.addEventListener("click", function() {
    comprarContainer.style.display = "block";
    optionContainer.style.display = "none";
    boletos();
});

// Mostrar el formulario de crear vendedor
if (crearVendedorContainer != null) {
    crearVendedorBoton.addEventListener("click", function() {
        crearVendedorContainer.style.display = "block";
        optionContainer.style.display = "none";
    });
}
//Ir a principal con boton X
cerrarBotones.forEach((boton) => {
    boton.addEventListener("click", irPrincipal);
});

// Regresar a formulario inicial
submitCrearBoton.addEventListener("submit", function(event) {
    event.preventDefault();
    const formData = new FormData(event.target);
    const regexTelefono = /^\d{10}$/;
    if (!regexTelefono.test(formData.get("telefono").toString())) {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "El número de teléfono debe contener exactamente 10 dígitos numéricos.",
            didOpen: () => {
                document.body.style.overflow = "auto"; // Restaurar el scroll
            },
            didClose: () => {
                document.body.style.overflow = "auto"; // Asegurar que el scroll vuelva a la normalidad
            },
        });
        return;
    }
    fetch("assets/models/funciones.php?opc=crearCliente", {
            method: "POST",
            body: formData,
        })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                Swal.fire({
                    position: "center",
                    icon: "success",
                    title: "Cliente Agregado",
                    showConfirmButton: false,
                    timer: 1500,
                });
            } else {
                Swal.fire({
                    position: "center",
                    icon: "error",
                    title: data.message,
                    showConfirmButton: false,
                    timer: 2500,
                });
            }
        })
        .catch((error) => {
            console.error("Error: ", error);
        })
        .finally(() => {
            irPrincipal();
        });
});

if (crearVendedorContainer != null) {
    submitCrearVendedor.addEventListener("submit", function(event) {
        event.preventDefault();
        const formData = new FormData(event.target);
        const regexTelefono = /^\d{10}$/;
        if (!regexTelefono.test(formData.get("telefono").toString())) {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "El número de teléfono debe contener exactamente 10 dígitos numéricos.",
                didOpen: () => {
                    document.body.style.overflow = "auto"; // Restaurar el scroll
                },
                didClose: () => {
                    document.body.style.overflow = "auto"; // Asegurar que el scroll vuelva a la normalidad
                },
            });
            return;
        }
        fetch("assets/models/funciones.php?opc=crearVendedor", {
                method: "POST",
                body: formData,
            })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    Swal.fire({
                        position: "center",
                        icon: "success",
                        title: "Vendedor Agregado",
                        showConfirmButton: false,
                        timer: 1500,
                    });
                } else {
                    Swal.fire({
                        position: "center",
                        icon: "error",
                        title: data.message,
                        showConfirmButton: false,
                        timer: 2500,
                    });
                }
            })
            .catch((error) => {
                console.error("Error: ", error);
            })
            .finally(() => {
                irPrincipal();
            });
    });
}

submitComprarBoton.addEventListener("submit", async(event) => {
    event.preventDefault();
    const formData = new FormData(event.target);



    if (formData.get("telefonoCompra").length < 10) {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "El número de teléfono debe contener exactamente 10 dígitos numéricos.",
            didOpen: () => {
                document.body.style.overflow = "auto"; // Restaurar el scroll
            },
            didClose: () => {
                document.body.style.overflow = "auto"; // Asegurar que el scroll vuelva a la normalidad
            },
        });
        return;
    }
    if (boletosAComprar.length == 0) {
        Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "No ha seleccionado ningun boleto.",
            didOpen: () => {
                document.body.style.overflow = "auto"; // Restaurar el scroll
            },
            didClose: () => {
                document.body.style.overflow = "auto"; // Asegurar que el scroll vuelva a la normalidad
            },
        });
        return;
    }

    async function validarNumero() {
        // Valida que el número exista
        const response = await fetch(`assets/models/funciones.php?opc=coincidenciaTelefono&telefono=${formData.get("telefonoCompra")}`);
        const data = await response.json();

        if (!data.success) {
            console.log("Falle acá");
            Swal.fire({
                icon: "error",
                title: "El número ingresado no existe",
                text: "Favor de agregar al cliente :)",
                didOpen: () => {
                    document.body.style.overflow = "auto"; // Restaurar el scroll
                },
                didClose: () => {
                    document.body.style.overflow = "auto"; // Asegurar que el scroll vuelva a la normalidad
                },
            });
            throw new Error("Número no válido"); // Lanzamos un error para detener el flujo
        }
    }


    await validarNumero();


    comprarContainer.style.display = "none";
    confirmarCompraContainer.style.display = "block";
    //Titulo
    const confirmDivA = document.createElement("div");
    const confirmH1 = document.createElement("h1");
    confirmH1.textContent = "Resumen compra";
    confirmDivA.appendChild(confirmH1);
    //Info cliente
    const confirmDivB = document.createElement("div");
    const confirmUlB = document.createElement("ul");

    // Crear el primer li para el nombre
    const confirmLiNombre = document.createElement("li");
    const confirmBoldNombre = document.createElement("b");
    confirmBoldNombre.textContent = "Nombre: ";
    const confirmSpanNombre = document.createElement("span");
    confirmSpanNombre.id = "nombreCliente";
    confirmSpanNombre.textContent = nombreCliente;
    confirmLiNombre.appendChild(confirmBoldNombre);
    confirmLiNombre.appendChild(confirmSpanNombre);

    // Crear el segundo li para el apellido
    const confirmLiApellido = document.createElement("li");
    const confirmBoldApellido = document.createElement("b");
    confirmBoldApellido.textContent = "Apellido: ";
    const confirmSpanApellido = document.createElement("span");
    confirmSpanApellido.id = "apellidoCliente";
    confirmSpanApellido.textContent = apellidoCliente;
    confirmLiApellido.appendChild(confirmBoldApellido);
    confirmLiApellido.appendChild(confirmSpanApellido);

    confirmUlB.appendChild(confirmLiNombre);
    confirmUlB.appendChild(confirmLiApellido);
    confirmDivB.appendChild(confirmUlB);
    //Info boletos
    const confirmDivC = document.createElement("div");
    const confirmP = document.createElement("p");
    const confirmBoldP = document.createElement("b");
    confirmBoldP.textContent = "Boletos a comprar:";
    confirmP.appendChild(confirmBoldP);
    const confirmUlC = document.createElement("ul");

    boletosAComprar.forEach((boleto) => {
        console.log(boleto);
        const li = document.createElement("li");
        li.textContent = boleto;
        confirmUlC.appendChild(li);
    });

    confirmDivC.appendChild(confirmP);
    confirmDivC.appendChild(confirmUlC);
    //Botones Confirmar compra y Cancelar
    const confirmDivD = document.createElement("div");
    confirmDivD.classList = "button-container";
    // Botón cancelar compra
    const confirmButtonCancelar = document.createElement("button");
    confirmButtonCancelar.textContent = "Cancelar";
    confirmButtonCancelar.classList = "logout-button";
    confirmButtonCancelar.addEventListener("click", irPrincipal);
    // Botón confirmar compra
    const confirmButtonConfirmar = document.createElement("button");
    confirmButtonConfirmar.textContent = "Confirmar compra";

    confirmButtonConfirmar.addEventListener("click", function(event) {
        event.preventDefault(); // Evitar el comportamiento por defecto del formulario
        formData.append("boletosAComprar", JSON.stringify(boletosAComprar));
        fetch("assets/models/funciones.php?opc=comprarBoletos", {
                method: "POST",
                body: formData,
            })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    Swal.fire({
                        position: "center",
                        icon: "success",
                        title: data.message,
                        showConfirmButton: false,
                        timer: 1500,
                    });
                } else {
                    Swal.fire({
                        position: "center",
                        icon: "error",
                        title: data.message,
                        showConfirmButton: false,
                        timer: 2500,
                    });
                }
            })
            .catch((error) => {
                console.error("Error:", error);
            })
            .finally(() => {
                irPrincipal();
            });
    });
    //Monto a pagar
    const confirmDivE = document.createElement("div");
    const confirmPMonto = document.createElement("p");
    const confirmBoldPMonto = document.createElement("b");
    const confirmSpanMonto = document.createElement("span");
    confirmBoldPMonto.textContent = "Monto a pagar: ";
    confirmSpanMonto.textContent = "$" + boletosAComprar.length * precioBoleto;
    confirmPMonto.appendChild(confirmBoldPMonto);
    confirmPMonto.appendChild(confirmSpanMonto);
    confirmDivC.appendChild(confirmPMonto);

    confirmDivD.appendChild(confirmButtonConfirmar);
    confirmDivD.appendChild(confirmButtonCancelar);
    confirmarCompraContainer.appendChild(confirmDivA);
    confirmarCompraContainer.appendChild(confirmDivB);
    confirmarCompraContainer.appendChild(confirmDivC);
    confirmarCompraContainer.appendChild(confirmDivD);
    confirmarCompraContainer.appendChild(confirmDivE);
    console.log("Me pinte acá");
});

//Obtener Números para el input de boletos
telefonoCompra.addEventListener("input", function() {
    let telefono = this.value;
    let sugerenciasContainer = document.getElementById("sugerenciasTelefono");
    if (telefono.length > 2) {
        // Para evitar consultas con pocos caracteres
        fetch(
                `assets/models/funciones.php?opc=cargarTelefonos&telefono=${encodeURIComponent(
        telefono
      )}`
            )
            .then((response) => response.json())
            .then((data) => {
                sugerenciasContainer.innerHTML = ""; // Limpia opciones previas

                if (data.length > 0) {
                    sugerenciasContainer.style.display = "block"; // Muestra la lista
                    data.forEach((cliente) => {
                        let li = document.createElement("li");
                        li.textContent = cliente.telefono;
                        li.addEventListener("click", function() {
                            document.getElementById("telefonoCompra").value =
                                cliente.telefono;
                            sugerenciasContainer.style.display = "none"; // Oculta después de seleccionar
                            div_cliente_info.style.display = "block";
                            nombreCliente = cliente.nombre;
                            apellidoCliente = cliente.apellido;
                            span_nombreCliente.textContent = nombreCliente;
                            span_apellidoCliente.textContent = apellidoCliente;
                        });

                        sugerenciasContainer.appendChild(li);
                    });
                } else {
                    sugerenciasContainer.style.display = "none"; // Oculta si no hay resultados
                }
            })
            .catch((error) => console.error("Error al buscar teléfonos:", error));

        fetch(`assets/models/funciones.php?opc=coincidenciaTelefono&telefono=${encodeURIComponent(telefono)}`)
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    sugerenciasContainer.style.display = "none";
                    div_cliente_info.style.display = "block";
                    span_nombreCliente.textContent = data[0].nombre;
                    span_apellidoCliente.textContent = data[0].apellido;
                } else {
                    console.log("ok");
                    document.getElementById("cliente_info").style.display = "none";
                }
            });
    }
});

document.addEventListener("click", function(event) {
    if (!event.target.matches("#telefonoCompra")) {
        document.getElementById("sugerenciasTelefono").style.display = "none";
    }

    document.getElementById("monto").textContent =
        boletosAComprar.length * precioBoleto;
});

document.addEventListener("keydown", function(event) {
    if (event.key === "Escape") {
        // Detecta si se presionó la tecla Esc
        irPrincipal();
    }
});

// Ajustar los containers al tamanio de la pantalla
const containerWrapper = document.querySelector(".container-wrapper");

window.addEventListener("resize", () => {
    const viewportHeight = window.innerHeight;
    const contentHeight = containerWrapper.scrollHeight;

    containerWrapper.style.paddingTop =
        contentHeight > viewportHeight ? "20px" : "0px";
});
//Boton de whatsapp para agregar etiqueta "contactanos" y desaparezca en 5 segundos
window.addEventListener("load", () => {
  const labels = document.querySelectorAll(".contact-label");
  labels.forEach((label) => {
    setTimeout(() => {
      label.style.opacity = "0"; // Hace que la etiqueta sea invisible
      label.style.pointerEvents = "none"; // Evita que interfiera con clics
    }, 5000); // 5000ms = 5 segundos
  });
});

//Animación del scroll
document.addEventListener("DOMContentLoaded", function () {
  const sections = document.querySelectorAll(".section");

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("animate");
      }
    });
  });

  sections.forEach((section) => observer.observe(section));
});

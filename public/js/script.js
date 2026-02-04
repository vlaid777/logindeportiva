// js/script.js
document.addEventListener("DOMContentLoaded", () => {
  const tabs = document.querySelectorAll(".login-box .tab-button");
  const contents = document.querySelectorAll(".login-box .tab-content");

  // seguridad: si no encuentra elementos, sale sin romper
  if (!tabs.length || !contents.length) return;

  tabs.forEach(tab => {
    tab.addEventListener("click", () => {
      const targetId = tab.dataset.tab;
      if (!targetId) return;

      // remover active
      tabs.forEach(t => t.classList.remove("active"));
      contents.forEach(c => c.classList.remove("active"));

      // activar botón + contenido correspondiente
      tab.classList.add("active");
      const target = document.getElementById(targetId);
      if (target) target.classList.add("active");
    });
  });
});

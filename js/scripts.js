document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".cantidad-control").forEach(ctrl => {
    const btns = ctrl.querySelectorAll("button");
    const span = ctrl.querySelector("span");
    btns.forEach(btn => btn.addEventListener("click", () => {
      let v = parseInt(span.textContent);
      if (btn.classList.contains("sumar")) v++;
      if (btn.classList.contains("restar") && v > 1) v--;
      if (v > 100) v = 100;
      span.textContent = v;
      const hidden = ctrl.parentElement.querySelector('input[name="cantidad"]');
      if (hidden) hidden.value = v;
    }));
  });

  document.querySelectorAll(".requires-login").forEach(btn => {
    btn?.addEventListener("click", (e) => {
      const isLogged = btn.dataset.logged === "1";
      if(!isLogged){
        e.preventDefault();
        if(confirm("Debes iniciar sesión para completar un pedido. ¿Ir a Iniciar sesión?")){
          window.location.href = "login.php";
        }
      }
    });
  });
});

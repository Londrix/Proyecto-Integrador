// TOAST
function toast(msg, error=false){
  const t = document.getElementById("toast");
  t.innerText = msg;
  t.style.background = error ? "#e74c3c" : "#4CAF50";
  t.style.display = "block";

  setTimeout(()=> t.style.display="none", 2000);
}

// BOTONES
document.querySelector(".logout").onclick = ()=>{
  toast("Sesión cerrada ✔");
};

document.querySelector(".edit").onclick = ()=>{
  toast("Ir a editar perfil...");
};

document.querySelector(".change-pass").onclick = ()=>{
  toast("Cambiar contraseña");
};

document.querySelector(".delete").onclick = ()=>{
  if(confirm("¿Eliminar cuenta?")){
    toast("Cuenta eliminada ❌", true);
  }
};

// TEMA
document.querySelectorAll(".theme button").forEach(btn=>{
  btn.onclick = function(){
    document.querySelectorAll(".theme button").forEach(b=>b.classList.remove("active"));
    this.classList.add("active");

    if(this.textContent.includes("Oscuro")){
      document.body.style.background = "#1e1e1e";
      document.querySelector(".wrapper").style.background = "#2b2b2b";
      document.querySelector(".card-container").style.background = "#333";
      document.querySelector(".card-container").style.color = "white";
    }else{
      location.reload();
    }
  }
});
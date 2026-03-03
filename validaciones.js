function validarVuelo(){
  const origen = document.getElementById("origen").value.trim();
  const destino = document.getElementById("destino").value.trim();
  const fecha = document.getElementById("fecha").value;
  const plazas = Number(document.getElementById("plazas").value);
  const precio = Number(document.getElementById("precio").value);

  if(!origen || !destino || !fecha){ alert("Por favor, completa todos los campos."); return false; }
  if(plazas < 0 || !Number.isInteger(plazas)){ alert("Plazas debe ser números entero ≥ 0."); return false; }
  if(precio < 0){ alert("Precio debe ser ≥ 0."); return false; }
  return true;
}
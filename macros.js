function calcularDistancia() {
    let x1 = document.getElementById("x1").value;
    let y1 = document.getElementById("y1").value;
    let x2 = document.getElementById("x2").value;
    let y2 = document.getElementById("y2").value;

    let distancia = Math.sqrt(Math.pow(x2 - x1, 2) + Math.pow(y2 - y1, 2));

    document.getElementById("resultado").innerHTML =
        "Distancia = " + distancia;

    document.getElementById("hx1").value = x1;
    document.getElementById("hy1").value = y1;
    document.getElementById("hx2").value = x2;
    document.getElementById("hy2").value = y2;
}

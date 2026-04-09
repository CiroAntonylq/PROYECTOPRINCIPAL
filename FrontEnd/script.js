function calcularTotal() {
    const cant = parseFloat(document.getElementById('cantidad').value);
    const precio = parseFloat(document.getElementById('precio').value);
    const totalInput = document.getElementById('total');

    if (cant > 0 && precio > 0) {
        totalInput.value = (cant * precio).toFixed(2);
    } else {
        alert("Por favor, ingresa cantidad y precio válidos.");
    }
}

document.getElementById('formVentas').addEventListener('submit', function(e) {
    e.preventDefault();
    const total = document.getElementById('total').value;
    
    if (!total || total <= 0) {
        alert("Primero debe calcular el total.");
    } else {
        alert("Venta guardada con éxito.");
        this.reset();
    }
});
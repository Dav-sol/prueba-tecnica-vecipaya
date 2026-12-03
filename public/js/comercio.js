
const registroProducto = document.getElementById('nuevo-producto');
const botonNuevo = document.querySelector('[data-abrir-producto]');

if (registroProducto) {

    if (location.hash === '#nuevo-producto') {
        registroProducto.open = true;
    }

    if (botonNuevo) {
        botonNuevo.addEventListener('click', function () {
            registroProducto.open = true;
        });
    }
}


document.addEventListener('submit', function (event) {

    const mensaje = event.target.dataset.confirmar;

    if (mensaje && !confirm(mensaje)) {
        event.preventDefault();
    }

});


const contenedor = document.getElementById('filas-pedido');
const boton = document.getElementById('agregar-producto');

let indice = 1;

if (contenedor && boton) {

    boton.addEventListener('click', function () {

        const fila = contenedor.querySelector('.fila-producto');

        const nuevaFila = fila.cloneNode(true);

        const selector = nuevaFila.querySelector('select');
        const cantidad = nuevaFila.querySelector('input');

        selector.name = `productos[${indice}][producto_id]`;
        cantidad.name = `productos[${indice}][cantidad]`;

        selector.value = '';
        cantidad.value = 1;

        contenedor.appendChild(nuevaFila);

        indice++;

        calcularTotal();

    });

    contenedor.addEventListener('click', function (event) {

        if (event.target.classList.contains('quitar-producto')) {

            const fila = event.target.closest('.fila-producto');

            if (contenedor.querySelectorAll('.fila-producto').length > 1) {
                fila.remove();
                calcularTotal();
            }

        }

    });

    function calcularTotal() {

        let total = 0;

        const filas = contenedor.querySelectorAll('.fila-producto');

        filas.forEach(function (fila) {

            const selector = fila.querySelector('select');
            const opcion = selector.options[selector.selectedIndex];

            const precio = Number(opcion?.dataset.precio) || 0;

            const cantidad = fila.querySelector('input');

            const stock = opcion?.dataset.stock;

            if (stock) {
                cantidad.max = stock;
            } else {
                cantidad.removeAttribute('max');
            }

            const subtotal = precio * (Number(cantidad.value) || 0);

            total += subtotal;

            fila.querySelector('.quitar-producto').disabled =
                filas.length === 1;

        });

        document.getElementById('total-pedido').textContent =
            '$' + total.toLocaleString('es-CO') + ' COP';

    }

    contenedor.addEventListener('input', calcularTotal);
    contenedor.addEventListener('change', calcularTotal);

    calcularTotal();

}
// ==========================================================================
//  prenomina.js - Carga el módulo WebAssembly y calcula la prenómina
//  en el navegador cada vez que se modifica la captura.
// ==========================================================================

const filas = document.querySelectorAll('tr[data-salario]');
const estado = document.getElementById('estado');
const botonGuardar = document.getElementById('guardar');
const pesos = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' });
let wasm = null;

// 1. Descargar y preparar el módulo WebAssembly
WebAssembly.instantiateStreaming(fetch('assets/wasm/prenomina.wasm'))
    .then(function (resultado) {
        wasm = resultado.instance.exports;
        calcularTodo();
        if (botonGuardar) botonGuardar.disabled = false;
    })
    .catch(function (error) {
        estado.textContent = 'No se pudo cargar WebAssembly: ' + error.message;
    });

// 2. Calcular un empleado con la función del módulo
function calcularFila(fila) {
    const v = function (campo) {
        return Number(fila.querySelector('[data-campo="' + campo + '"]').value) || 0;
    };
    const error = wasm.calcular(
        Number(fila.dataset.salario), v('dias'), v('faltas'), v('retardos'),
        v('horas_extra'), v('domingos'), v('festivos'), v('deducciones')
    );

    const resultado = {
        dias_pagados: wasm.getDiasPagados(),
        extras: wasm.getExtras(),
        bonos: wasm.getBonos(),
        percepciones: wasm.getPercepciones(),
        neto: wasm.getNeto()
    };

    // Guardar el resultado en los campos ocultos que se envían al servidor
    for (const campo in resultado) {
        fila.querySelector('[data-resultado="' + campo + '"]').value = resultado[campo];
    }
    fila.querySelector('[data-ver="extras"]').textContent = pesos.format(resultado.extras);
    fila.querySelector('[data-ver="bonos"]').textContent = pesos.format(resultado.bonos);
    fila.querySelector('[data-ver="neto"]').innerHTML = '<strong>' + pesos.format(resultado.neto) + '</strong>';
    fila.classList.toggle('mal', error !== 0);

    return { error: error, neto: resultado.neto };
}

// 3. Calcular a todos y medir el tiempo
function calcularTodo() {
    const inicio = performance.now();
    let total = 0;
    let errores = 0;

    filas.forEach(function (fila) {
        const r = calcularFila(fila);
        total += r.neto;
        if (r.error) errores++;
    });

    const ms = performance.now() - inicio;
    document.getElementById('total').textContent = pesos.format(total);
    document.getElementById('tiempo_ms').value = ms.toFixed(3);

    estado.textContent = errores
        ? errores + ' fila(s) con datos inválidos: días + faltas no puede ser mayor a 6.'
        : 'Calculado con WebAssembly en ' + ms.toFixed(3) + ' ms';
    if (botonGuardar) botonGuardar.disabled = errores > 0;
}

// Recalcular al escribir
document.querySelectorAll('[data-campo]').forEach(function (input) {
    input.addEventListener('input', function () { if (wasm) calcularTodo(); });
});

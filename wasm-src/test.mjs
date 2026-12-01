// Pruebas del módulo WebAssembly:  npm test
import { readFile } from "node:fs/promises";
import assert from "node:assert/strict";

const bytes = await readFile(new URL("../assets/wasm/prenomina.wasm", import.meta.url));
const { instance } = await WebAssembly.instantiate(bytes, {});
const w = instance.exports;

function calc(salario, dias, faltas = 0, retardos = 0, he = 0, dom = 0, fest = 0, ded = 0) {
  const err = w.calcular(salario, dias, faltas, retardos, he, dom, fest, ded);
  return { err, dias: w.getDiasPagados(), extras: w.getExtras(), bonos: w.getBonos(),
           percepciones: w.getPercepciones(), neto: w.getNeto() };
}

// Semana completa: 1800 sueldo + 300 séptimo + 420 bonos
assert.equal(calc(300, 6).neto, 2520);

// 12 horas extra: 9 dobles (675) + 3 triples (337.5)
assert.equal(calc(300, 6, 0, 0, 12).extras, 1012.5);

// 1 falta: 1500 + 250 + solo bono puntualidad 210
assert.equal(calc(300, 5, 1).neto, 1960);

// 3 retardos = 1 falta, sin bonos
let r = calc(300, 6, 0, 3);
assert.equal(r.dias, 5);
assert.equal(r.bonos, 0);

// Domingo + festivo + deducción
assert.equal(calc(300, 6, 0, 0, 0, 1, 1, 500).neto, 2520 + 75 + 600 - 500);

// Errores
assert.equal(calc(0, 6).err, 1);
assert.equal(calc(300, 6, 1).err, 1);

// Deducción mayor al pago -> neto 0
assert.equal(calc(300, 6, 0, 0, 0, 0, 0, 99999).neto, 0);

console.log("Todas las pruebas pasaron.");

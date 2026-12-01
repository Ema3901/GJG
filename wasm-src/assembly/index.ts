// ==========================================================================
//  Módulo de cálculo de Prenómina (AssemblyScript -> WebAssembly)
//  GJG Soluciones Empresariales
//
//  Reglas (semana de 6 días laborables + 1 de descanso):
//   - Sueldo        = salario diario x días pagados
//   - Días pagados  = días trabajados - (retardos / 3)  [3 retardos = 1 falta]
//   - Séptimo día   = salario diario x días pagados / 6
//   - Horas extra   = primeras 9 dobles, el resto triples (jornada de 8 h)
//   - Prima dominical = 25% del salario por domingo trabajado
//   - Festivo trabajado = salario doble adicional
//   - Bono puntualidad 10% del sueldo semanal si no hay retardos
//   - Bono asistencia  10% del sueldo semanal si no hay faltas
//   - Neto = percepciones - deducciones
// ==========================================================================

const DIAS_SEMANA: f64 = 6;
const HORAS_JORNADA: f64 = 8;
const RETARDOS_POR_FALTA: f64 = 3;
const BONO: f64 = 0.10;

let diasPagados: f64 = 0;
let percepciones: f64 = 0;
let deduccion: f64 = 0;
let neto: f64 = 0;
let bonos: f64 = 0;
let extras: f64 = 0;

function r2(v: f64): f64 {
  return Math.round(v * 100) / 100;
}

/** Devuelve 0 si todo está bien; 1 si los datos son inválidos. */
export function calcular(
  salario: f64, dias: f64, faltas: f64, retardos: f64,
  horasExtra: f64, domingos: f64, festivos: f64, deducciones: f64
): i32 {
  diasPagados = 0; percepciones = 0; deduccion = 0; neto = 0; bonos = 0; extras = 0;

  if (salario <= 0 || dias < 0 || faltas < 0 || retardos < 0 || horasExtra < 0 ||
      domingos < 0 || festivos < 0 || deducciones < 0 || dias + faltas > DIAS_SEMANA) {
    return 1;
  }

  const faltasPorRetardo = Math.floor(retardos / RETARDOS_POR_FALTA);
  diasPagados = Math.max(0, dias - faltasPorRetardo);

  const sueldo  = salario * diasPagados;
  const septimo = salario * diasPagados / DIAS_SEMANA;

  const hora    = salario / HORAS_JORNADA;
  const dobles  = Math.min(horasExtra, 9);
  const triples = Math.max(0, horasExtra - 9);
  extras = r2(dobles * hora * 2 + triples * hora * 3 + domingos * salario * 0.25 + festivos * salario * 2);

  const semanal = salario * 7;
  bonos = 0;
  if (retardos == 0) bonos += semanal * BONO;
  if (faltas == 0 && faltasPorRetardo == 0 && dias > 0) bonos += semanal * BONO;
  bonos = r2(bonos);

  percepciones = r2(sueldo + septimo + extras + bonos);
  deduccion = r2(Math.min(deducciones, percepciones));
  neto = r2(percepciones - deduccion);
  return 0;
}

export function getDiasPagados(): f64 { return diasPagados; }
export function getExtras(): f64 { return extras; }
export function getBonos(): f64 { return bonos; }
export function getPercepciones(): f64 { return percepciones; }
export function getDeducciones(): f64 { return deduccion; }
export function getNeto(): f64 { return neto; }

/**
 * Utilidades de fecha. La API usa el formato ISO "AAAA-MM-DD".
 */

export function formatearFecha(iso) {
    if (!iso) {
        return '';
    }
    const [anio, mes, dia] = iso.split('-');
    return `${dia}/${mes}/${anio}`;
}

export function calcularEdad(iso, hoy = new Date()) {
    if (!iso) {
        return null;
    }
    const [anio, mes, dia] = iso.split('-').map(Number);
    let edad = hoy.getFullYear() - anio;
    const cumpleYaPasado = hoy.getMonth() + 1 > mes || (hoy.getMonth() + 1 === mes && hoy.getDate() >= dia);
    if (!cumpleYaPasado) {
        edad--;
    }
    return edad;
}

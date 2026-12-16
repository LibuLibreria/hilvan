/**
 * Cliente mínimo para la API JSON de Symfony.
 *
 * Si el servidor responde con errores de validación (422), lanza un
 * ErrorApi con `errores` = { campo: ['mensaje', ...] } para que el
 * formulario los muestre junto a cada campo.
 */
export class ErrorApi extends Error {
    constructor(mensaje, estado, errores = {}) {
        super(mensaje);
        this.estado = estado;
        this.errores = errores;
    }
}

async function peticion(metodo, url, datos) {
    const opciones = {
        method: metodo,
        headers: { Accept: 'application/json' },
    };
    if (datos !== undefined) {
        opciones.headers['Content-Type'] = 'application/json';
        opciones.body = JSON.stringify(datos);
    }

    let respuesta;
    try {
        respuesta = await fetch(url, opciones);
    } catch {
        throw new ErrorApi('No se ha podido conectar con el servidor.', 0);
    }

    if (respuesta.status === 204) {
        return null;
    }

    const cuerpo = await respuesta.json().catch(() => null);

    if (!respuesta.ok) {
        if (respuesta.status === 404) {
            throw new ErrorApi('Esa persona ya no existe.', 404);
        }
        const errores = cuerpo?.errores ?? {};
        const mensaje = errores.general?.[0] ?? 'Revisa los datos del formulario.';
        throw new ErrorApi(respuesta.status === 422 ? mensaje : 'Ha fallado algo en el servidor.', respuesta.status, errores);
    }

    return cuerpo;
}

export const personasApi = {
    listar: () => peticion('GET', '/api/personas'),
    ver: (id) => peticion('GET', `/api/personas/${id}`),
    crear: (datos) => peticion('POST', '/api/personas', datos),
    editar: (id, datos) => peticion('PUT', `/api/personas/${id}`, datos),
    borrar: (id) => peticion('DELETE', `/api/personas/${id}`),
};

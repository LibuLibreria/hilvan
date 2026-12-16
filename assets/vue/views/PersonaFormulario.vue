<template>
    <el-card shadow="never" v-loading="cargando">
        <template #header>
            <h1 class="titulo">{{ esEdicion ? 'Editar persona' : 'Nueva persona' }}</h1>
        </template>

        <el-alert v-if="errorCarga" :title="errorCarga" type="error" show-icon :closable="false">
            <el-button size="small" @click="volver">Volver al listado</el-button>
        </el-alert>

        <el-form
            v-else
            ref="formulario"
            :model="persona"
            :rules="reglas"
            label-position="top"
            class="formulario"
            @submit.prevent="guardar"
        >
            <el-row :gutter="20">
                <el-col :xs="24" :sm="10">
                    <el-form-item label="Nombre" prop="nombre" :error="erroresServidor.nombre">
                        <el-input v-model="persona.nombre" maxlength="100" autofocus />
                    </el-form-item>
                </el-col>
                <el-col :xs="24" :sm="14">
                    <el-form-item label="Apellidos" prop="apellidos" :error="erroresServidor.apellidos">
                        <el-input v-model="persona.apellidos" maxlength="150" />
                    </el-form-item>
                </el-col>
            </el-row>

            <el-form-item label="Fecha de nacimiento" prop="fechaNacimiento" :error="erroresServidor.fechaNacimiento">
                <el-date-picker
                    v-model="persona.fechaNacimiento"
                    type="date"
                    format="DD/MM/YYYY"
                    value-format="YYYY-MM-DD"
                    placeholder="dd/mm/aaaa"
                    :disabled-date="esFutura"
                />
            </el-form-item>

            <el-form-item label="Observaciones" prop="observaciones" :error="erroresServidor.observaciones">
                <el-input v-model="persona.observaciones" type="textarea" :autosize="{ minRows: 4, maxRows: 12 }" />
            </el-form-item>

            <div class="acciones">
                <el-button @click="volver">Cancelar</el-button>
                <el-button type="primary" native-type="submit" :loading="guardando">Guardar</el-button>
            </div>
        </el-form>
    </el-card>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { ElMessage } from 'element-plus';
import { personasApi } from '../api';

const props = defineProps({
    id: { type: String, default: null },
});

const router = useRouter();
const formulario = ref();
const cargando = ref(false);
const guardando = ref(false);
const errorCarga = ref('');
const erroresServidor = reactive({});

const persona = reactive({
    nombre: '',
    apellidos: '',
    fechaNacimiento: null,
    observaciones: '',
});

const esEdicion = computed(() => props.id !== null);

const reglas = {
    nombre: [{ required: true, whitespace: true, message: 'El nombre es obligatorio.', trigger: 'blur' }],
};

const esFutura = (fecha) => fecha > new Date();

function volver() {
    router.push({ name: 'personas' });
}

async function cargar() {
    cargando.value = true;
    try {
        const datos = await personasApi.ver(props.id);
        Object.assign(persona, {
            nombre: datos.nombre ?? '',
            apellidos: datos.apellidos ?? '',
            fechaNacimiento: datos.fechaNacimiento,
            observaciones: datos.observaciones ?? '',
        });
    } catch (e) {
        errorCarga.value = e.message;
    } finally {
        cargando.value = false;
    }
}

async function guardar() {
    Object.keys(erroresServidor).forEach((campo) => delete erroresServidor[campo]);

    const valido = await formulario.value.validate().catch(() => false);
    if (!valido) {
        return;
    }

    guardando.value = true;
    try {
        if (esEdicion.value) {
            await personasApi.editar(props.id, { ...persona });
        } else {
            await personasApi.crear({ ...persona });
        }
        ElMessage.success(`${persona.nombre.trim()} se ha guardado.`);
        volver();
    } catch (e) {
        for (const [campo, mensajes] of Object.entries(e.errores ?? {})) {
            erroresServidor[campo] = mensajes.join(' ');
        }
        ElMessage.error(e.message);
    } finally {
        guardando.value = false;
    }
}

onMounted(() => {
    if (esEdicion.value) {
        cargar();
    }
});
</script>

<style scoped>
.titulo {
    margin: 0;
    font-size: 20px;
}

.formulario {
    max-width: 720px;
}

.acciones {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
}
</style>

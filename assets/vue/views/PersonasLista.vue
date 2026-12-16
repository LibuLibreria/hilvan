<template>
    <el-card shadow="never">
        <template #header>
            <div class="barra">
                <h1 class="titulo">Personas</h1>
                <div class="barra__acciones">
                    <el-input
                        v-model="busqueda"
                        placeholder="Buscar por nombre, apellidos u observaciones"
                        :prefix-icon="Search"
                        clearable
                        class="buscador"
                    />
                    <el-button type="primary" :icon="Plus" @click="router.push({ name: 'persona-nueva' })">
                        Nueva persona
                    </el-button>
                </div>
            </div>
        </template>

        <el-alert v-if="error" :title="error" type="error" show-icon :closable="false" class="aviso">
            <el-button size="small" @click="cargar">Reintentar</el-button>
        </el-alert>

        <el-table
            v-loading="cargando"
            :data="filtradas"
            :default-sort="{ prop: 'apellidos', order: 'ascending' }"
            empty-text="Todavía no hay nadie. Empieza con «Nueva persona»."
            stripe
            @row-dblclick="editar"
        >
            <el-table-column prop="nombre" label="Nombre" sortable :sort-method="ordenarPor('nombre')" min-width="140" />
            <el-table-column prop="apellidos" label="Apellidos" sortable :sort-method="ordenarPor('apellidos')" min-width="180" />
            <el-table-column prop="fechaNacimiento" label="Nacimiento" sortable width="140">
                <template #default="{ row }">{{ formatearFecha(row.fechaNacimiento) }}</template>
            </el-table-column>
            <el-table-column label="Edad" width="80" align="right">
                <template #default="{ row }">{{ calcularEdad(row.fechaNacimiento) ?? '' }}</template>
            </el-table-column>
            <el-table-column prop="observaciones" label="Observaciones" min-width="220" show-overflow-tooltip />
            <el-table-column label="" width="190" align="right">
                <template #default="{ row }">
                    <el-button size="small" :icon="Edit" @click="editar(row)">Editar</el-button>
                    <el-button size="small" type="danger" plain :icon="Delete" @click="borrar(row)">Borrar</el-button>
                </template>
            </el-table-column>
        </el-table>

        <p v-if="personas.length" class="recuento">
            {{ filtradas.length }} de {{ personas.length }} {{ personas.length === 1 ? 'persona' : 'personas' }}
        </p>
    </el-card>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import { ElMessage, ElMessageBox } from 'element-plus';
import { Delete, Edit, Plus, Search } from '@element-plus/icons-vue';
import { personasApi } from '../api';
import { calcularEdad, formatearFecha } from '../fechas';

const router = useRouter();
const personas = ref([]);
const cargando = ref(false);
const error = ref('');
const busqueda = ref('');

// Compara sin distinguir mayúsculas ni tildes ("Álvarez" va con la A).
const normalizar = (texto) => (texto ?? '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
const comparador = new Intl.Collator('es', { sensitivity: 'base' });

const filtradas = computed(() => {
    const termino = normalizar(busqueda.value.trim());
    if (!termino) {
        return personas.value;
    }
    return personas.value.filter((p) =>
        [p.nombre, p.apellidos, p.observaciones].some((campo) => normalizar(campo).includes(termino)),
    );
});

function ordenarPor(campo) {
    // Los vacíos, al final.
    return (a, b) => {
        if (!a[campo]) return b[campo] ? 1 : 0;
        if (!b[campo]) return -1;
        return comparador.compare(a[campo], b[campo]);
    };
}

async function cargar() {
    cargando.value = true;
    error.value = '';
    try {
        personas.value = await personasApi.listar();
    } catch (e) {
        error.value = e.message;
    } finally {
        cargando.value = false;
    }
}

function editar(persona) {
    router.push({ name: 'persona-editar', params: { id: persona.id } });
}

async function borrar(persona) {
    const nombre = [persona.nombre, persona.apellidos].filter(Boolean).join(' ');
    try {
        await ElMessageBox.confirm(`Se borrará a ${nombre} y no se podrá recuperar.`, '¿Borrar esta persona?', {
            confirmButtonText: 'Borrar',
            cancelButtonText: 'Cancelar',
            confirmButtonClass: 'el-button--danger',
            type: 'warning',
        });
    } catch {
        return; // Cancelado
    }

    try {
        await personasApi.borrar(persona.id);
        personas.value = personas.value.filter((p) => p.id !== persona.id);
        ElMessage.success(`${nombre} se ha borrado.`);
    } catch (e) {
        ElMessage.error(e.message);
        if (e.estado === 404) {
            cargar();
        }
    }
}

onMounted(cargar);
</script>

<style scoped>
.barra {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.barra__acciones {
    display: flex;
    gap: 12px;
    flex: 1;
    justify-content: flex-end;
}

.titulo {
    margin: 0;
    font-size: 20px;
}

.buscador {
    max-width: 360px;
}

.aviso {
    margin-bottom: 16px;
}

.recuento {
    margin: 12px 0 0;
    color: var(--el-text-color-secondary);
    font-size: 13px;
}
</style>

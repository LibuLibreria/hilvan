<template>
    <el-container class="app">
        <el-header class="cabecera">
            <div class="contenedor cabecera__dentro">
                <router-link to="/" class="marca">Hilvan</router-link>
            </div>
        </el-header>
        <el-main>
            <div class="contenedor">
                <router-view :key="$route.fullPath" />
            </div>
        </el-main>
    </el-container>
</template>

<style scoped>
.app {
    min-height: 100vh;
}

.cabecera {
    background: var(--el-color-primary);
    color: #fff;
    display: flex;
    align-items: center;
}

.cabecera__dentro {
    width: 100%;
    display: flex;
}

.marca {
    color: #fff;
    font-size: 22px;
    font-weight: 700;
    text-decoration: none;
}
</style>

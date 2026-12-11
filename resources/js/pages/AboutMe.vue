<template>
    <q-page class="justify-evenly">
        
        <div class="col-12">
            <ProfileHeader />
        </div>

        <q-btn
            class="q-ml-auto q-mb-md"
            color="primary"
            icon="arrow_back"
            label="Tornar al Menú Principal"
            aria-label="Tornar al Menú Principal"
            @click="router.push('/')"
        />

        <div class="q-pa-md row col-12 justify-evenly">
            <div class="col-5 border q-pa-md">
                <About />
            </div>
            <div class="col-5 q-ml-sm">
                <h1>Habilitats</h1>
                <ul>
                    <li>Desenvolupament amb Vue.js i Quasar Framework</li>
                    <li>HTML, CSS i JavaScript</li>
                    <li>Integració amb APIs RESTful</li>
                    <li>Control de versions amb Git</li>
                </ul>
            </div>
        </div>
    </q-page>
</template>

<script setup>
import { useRouter } from 'vue-router';
import ProfileHeader from '@/components/About/ProfileHeader.vue';
import About from '@/components/About/About.vue';

const router = useRouter();
</script>

<style lang="scss" scoped>
</style>
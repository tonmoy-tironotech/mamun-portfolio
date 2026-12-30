<script setup>
import SiteLayout from '../layouts/SiteLayout.vue';

defineProps({ hobbies: { type: Array, required: true } });
</script>

<template>
    <SiteLayout wide>
        <div class="post">
            <h2 class="title"><a href="#"><b>Hobbies</b></a></h2>
            <p v-if="!hobbies.length">No hobbies added yet.</p>
        </div>
        <div v-for="hobby in hobbies" :key="hobby.id" class="side-row">
            <div class="post">
                <h3 class="title">{{ hobby.title }}</h3>
                <!-- Sanitized on the server by Html::clean() -->
                <div class="rich-text" v-html="hobby.body"></div>
            </div>
            <img v-if="hobby.image" class="side-image" :src="$url(hobby.image)" alt="" />
        </div>
    </SiteLayout>
</template>

<script setup>
import SiteLayout from '../layouts/SiteLayout.vue';

defineProps({ experiences: { type: Array, required: true } });
</script>

<template>
    <SiteLayout wide>
        <div class="post">
            <h2 class="title"><a href="#"><b>EXPERIENCE</b></a></h2>
            <p v-if="!experiences.length">No experience added yet.</p>
        </div>
        <div v-for="experience in experiences" :key="experience.id" class="side-row">
            <div class="post">
                <h3 class="title">{{ experience.title }}</h3>
                <p>
                    <strong>
                        <a v-if="experience.organization_url" :href="experience.organization_url"><u>{{ experience.organization }}</u></a>
                        <template v-else>{{ experience.organization }}</template>
                    </strong>
                    ({{ experience.period }})
                </p>
                <!-- Sanitized on the server by Html::clean() -->
                <div class="rich-text" v-html="experience.body"></div>
                <p v-if="experience.skills" class="experience-skills"><strong>Skills acquired:</strong> {{ experience.skills }}</p>
            </div>
            <img v-if="experience.image" class="side-image" :src="$url(experience.image)" alt="" />
        </div>
    </SiteLayout>
</template>

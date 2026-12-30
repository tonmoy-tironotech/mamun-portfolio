<script setup>
defineProps({ member: { type: Object, required: true } });
</script>

<template>
    <li class="member-card">
        <img
            class="member-photo"
            :src="$url(member.profile_photo ?? '/images/default_avatar.svg')"
            :alt="member.profile_photo ? `Photo of ${member.name}` : ''"
            width="130"
            height="130"
            loading="lazy"
        />
        <h4 class="member-name">
            <a v-if="member.website" :href="member.website" target="_blank" rel="noopener noreferrer">{{ member.name }}</a>
            <template v-else>{{ member.name }}</template>
        </h4>
        <p v-if="member.education_level">{{ member.education_level }}</p>
        <p v-if="member.research_area">{{ member.research_area }}</p>
        <p class="member-email"><a :href="`mailto:${member.email}`">{{ member.email }}</a></p>
    </li>
</template>

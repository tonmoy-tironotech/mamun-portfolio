<script setup>
import { computed } from 'vue';
import MemberCard from '../components/MemberCard.vue';
import TablePager from '../components/TablePager.vue';
import TeamSlideshow from '../components/TeamSlideshow.vue';
import SiteLayout from '../layouts/SiteLayout.vue';

const props = defineProps({
    faculty: { type: Array, required: true },
    current: { type: Object, required: true },
    old: { type: Object, required: true },
    teamPhotos: { type: Array, required: true },
});

// The site owner always leads the page; other faculty come from the admin panel
const owner = {
    name: 'Nursadul Mamun',
    education_level: 'Assistant Professor',
    email: 'nursadul.mamun@utdallas.edu',
    website: 'https://www.linkedin.com/in/nursadul-mamun-85980752/',
    profile_photo: '/images/Mamun_4.jpg',
};

// Alumni arrive sorted by category, so each group is one run of the list
const alumniGroups = computed(() => {
    const groups = [];

    for (const member of props.old.data) {
        if (groups.at(-1)?.title !== member.group) {
            groups.push({ title: member.group, members: [] });
        }

        groups.at(-1).members.push(member);
    }

    return groups;
});
</script>

<template>
    <SiteLayout wide>
        <div class="post members">
            <h2 class="members-title">People at Our Lab</h2>

            <section class="member-section">
                <h3 class="member-heading">Faculty</h3>
                <ul class="member-grid">
                    <MemberCard :member="owner" />
                    <MemberCard v-for="member in faculty" :key="member.id" :member="member" />
                </ul>
            </section>

            <section class="member-section">
                <h3 class="member-heading">Members</h3>
                <ul v-if="current.data.length" class="member-grid">
                    <MemberCard v-for="member in current.data" :key="member.id" :member="member" />
                </ul>
                <p v-else class="member-empty">No current members yet.</p>
                <TablePager :pagination="current" />
            </section>

            <section v-if="teamPhotos.length" class="member-section">
                <h3 class="member-heading">Our Team Over the Years</h3>
                <TeamSlideshow :photos="teamPhotos" />
            </section>

            <section class="member-section">
                <h3 class="member-heading">Alumni</h3>
                <template v-for="group in alumniGroups" :key="group.title">
                    <h4 class="alumni-heading">{{ group.title }}</h4>
                    <ul class="alumni-list">
                        <li v-for="member in group.members" :key="member.id" class="alumni-item">
                            <img
                                class="alumni-photo"
                                :src="$url(member.profile_photo ?? '/images/default_avatar.svg')"
                                :alt="member.profile_photo ? `Photo of ${member.name}` : ''"
                                width="110"
                                height="110"
                                loading="lazy"
                            />
                            <div>
                                <h5 class="member-name">
                                    <a v-if="member.website" :href="member.website" target="_blank" rel="noopener noreferrer">{{ member.name }}</a>
                                    <template v-else>{{ member.name }}</template>
                                    <template v-if="member.member_years"> ({{ member.member_years }})</template>
                                </h5>
                                <p v-if="member.thesis_title"><u>Thesis</u>: "{{ member.thesis_title }}"</p>
                                <p v-if="member.first_position">First position after graduation: {{ member.first_position }}</p>
                                <p v-if="member.current_position">Current position: {{ member.current_position }}</p>
                            </div>
                        </li>
                    </ul>
                </template>
                <p v-if="!old.data.length" class="member-empty">No alumni yet.</p>
                <TablePager :pagination="old" />
            </section>
        </div>
    </SiteLayout>
</template>

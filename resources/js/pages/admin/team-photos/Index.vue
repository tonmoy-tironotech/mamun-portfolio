<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import TablePager from '../../../components/TablePager.vue';
import AdminLayout from '../../../layouts/AdminLayout.vue';
import { url } from '../../../url';

defineProps({ photos: { type: Object, required: true } });

const destroy = (photo) => {
    if (confirm(`Delete "${photo.caption}"?`)) {
        router.delete(url(`/admin/team-photos/${photo.id}`), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Team photos - Admin" />
    <AdminLayout title="Team photos">
        <div class="toolbar">
            <p class="muted">Shown as a slideshow on the public Members page, oldest first.</p>
            <Link :href="$url('/admin/team-photos/create')" class="btn">New photo</Link>
        </div>

        <div class="card table-card">
            <table>
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Caption</th>
                        <th>Year</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="photo in photos.data" :key="photo.id">
                        <td><img :src="$url(photo.image)" alt="" /></td>
                        <td class="col-title">{{ photo.caption }}</td>
                        <td>{{ photo.year }}</td>
                        <td class="col-actions">
                            <Link :href="$url(`/admin/team-photos/${photo.id}/edit`)" class="btn btn-secondary">Edit</Link>
                            <button type="button" class="btn btn-danger" @click="destroy(photo)">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="!photos.data.length">
                        <td colspan="4" class="empty">No team photos yet.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <span class="muted">{{ photos.total }} {{ photos.total === 1 ? 'photo' : 'photos' }}</span>
            <TablePager :pagination="photos" />
        </div>
    </AdminLayout>
</template>

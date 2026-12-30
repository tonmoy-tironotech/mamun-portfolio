<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import TablePager from '../../../components/TablePager.vue';
import AdminLayout from '../../../layouts/AdminLayout.vue';
import { url } from '../../../url';

defineProps({ experiences: { type: Object, required: true } });

const destroy = (experience) => {
    if (confirm(`Delete "${experience.title}"?`)) {
        router.delete(url(`/admin/experiences/${experience.id}`), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Experience - Admin" />
    <AdminLayout title="Experience">
        <div class="toolbar">
            <p class="muted">Shown on the public Experience page in this order.</p>
            <Link :href="$url('/admin/experiences/create')" class="btn">New experience</Link>
        </div>

        <div class="card table-card">
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Organization</th>
                        <th>Period</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="experience in experiences.data" :key="experience.id">
                        <td>{{ experience.position }}</td>
                        <td>
                            <img v-if="experience.image" :src="$url(experience.image)" alt="" />
                            <span v-else class="muted">-</span>
                        </td>
                        <td class="col-title">{{ experience.title }}</td>
                        <td>{{ experience.organization }}</td>
                        <td>{{ experience.period }}</td>
                        <td class="col-actions">
                            <Link :href="$url(`/admin/experiences/${experience.id}/edit`)" class="btn btn-secondary">Edit</Link>
                            <button type="button" class="btn btn-danger" @click="destroy(experience)">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="!experiences.data.length">
                        <td colspan="6" class="empty">No experience yet.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <span class="muted">{{ experiences.total }} {{ experiences.total === 1 ? 'entry' : 'entries' }}</span>
            <TablePager :pagination="experiences" />
        </div>
    </AdminLayout>
</template>

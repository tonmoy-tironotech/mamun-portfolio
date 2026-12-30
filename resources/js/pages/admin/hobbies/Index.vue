<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import TablePager from '../../../components/TablePager.vue';
import AdminLayout from '../../../layouts/AdminLayout.vue';
import { url } from '../../../url';

defineProps({ hobbies: { type: Object, required: true } });

const destroy = (hobby) => {
    if (confirm(`Delete "${hobby.title}"?`)) {
        router.delete(url(`/admin/hobbies/${hobby.id}`), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Hobbies - Admin" />
    <AdminLayout title="Hobbies">
        <div class="toolbar">
            <p class="muted">Shown on the public Hobbies page in this order.</p>
            <Link :href="$url('/admin/hobbies/create')" class="btn">New hobby</Link>
        </div>

        <div class="card table-card">
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="hobby in hobbies.data" :key="hobby.id">
                        <td>{{ hobby.position }}</td>
                        <td>
                            <img v-if="hobby.image" :src="$url(hobby.image)" alt="" />
                            <span v-else class="muted">-</span>
                        </td>
                        <td class="col-title">{{ hobby.title }}</td>
                        <td class="col-actions">
                            <Link :href="$url(`/admin/hobbies/${hobby.id}/edit`)" class="btn btn-secondary">Edit</Link>
                            <button type="button" class="btn btn-danger" @click="destroy(hobby)">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="!hobbies.data.length">
                        <td colspan="4" class="empty">No hobbies yet.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <span class="muted">{{ hobbies.total }} {{ hobbies.total === 1 ? 'hobby' : 'hobbies' }}</span>
            <TablePager :pagination="hobbies" />
        </div>
    </AdminLayout>
</template>

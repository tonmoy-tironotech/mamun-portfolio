<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '../../../layouts/AdminLayout.vue';
import { url } from '../../../url';

defineProps({ categories: { type: Array, required: true } });

const destroy = (category) => {
    if (confirm(`Delete "${category.name}"? Its ${category.users_count} members stay, without a category.`)) {
        router.delete(url(`/admin/member-categories/${category.id}`), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Categories - Admin" />
    <AdminLayout title="Categories">
        <div class="toolbar">
            <p class="muted">The Alumni headings on the public Members page.</p>
            <Link :href="$url('/admin/member-categories/create')" class="btn">New category</Link>
        </div>

        <div class="card table-card">
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Name</th>
                        <th>Members</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="category in categories" :key="category.id">
                        <td>{{ category.position }}</td>
                        <td class="col-title">{{ category.name }}</td>
                        <td>{{ category.users_count }}</td>
                        <td class="col-actions">
                            <Link :href="$url(`/admin/member-categories/${category.id}/edit`)" class="btn btn-secondary">Edit</Link>
                            <button type="button" class="btn btn-danger" @click="destroy(category)">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="!categories.length">
                        <td colspan="4" class="empty">No categories yet.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>

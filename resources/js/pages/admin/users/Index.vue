<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import TablePager from '../../../components/TablePager.vue';
import { useSearch } from '../../../composables/useSearch';
import AdminLayout from '../../../layouts/AdminLayout.vue';
import { url } from '../../../url';

const props = defineProps({
    users: { type: Object, required: true },
    search: { type: String, default: '' },
});

const term = useSearch(props.search, '/admin/users');

const approve = (user) => router.post(url(`/admin/users/${user.id}/approve`), {}, { preserveScroll: true });

const isApproved = (user) => !user.is_unverified && !user.is_rejected && !user.is_pending;

const reject = (user) => {
    if (!isApproved(user) || confirm(`Remove document access for ${user.name}?`)) {
        router.post(url(`/admin/users/${user.id}/reject`), {}, { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Users - Admin" />
    <AdminLayout title="Users">
        <div class="toolbar">
            <input v-model="term" type="search" class="search" placeholder="Search by name or email" aria-label="Search users" />
        </div>

        <div class="card table-card">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Student ID</th>
                        <th>Status</th>
                        <th>Member</th>
                        <th>Joined</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="user in users.data" :key="user.id">
                        <td class="col-name">{{ user.name }}</td>
                        <td class="col-email">{{ user.email }}</td>
                        <td>{{ user.student_id ?? '-' }}</td>
                        <td>
                            <span v-if="user.is_admin" class="badge badge-admin">Admin</span>
                            <span v-else-if="user.is_rejected" class="badge badge-rejected">Rejected</span>
                            <span v-else-if="user.is_unverified" class="badge">Unverified</span>
                            <span v-else-if="user.is_pending" class="badge badge-pending">Pending</span>
                            <span v-else class="badge badge-replied">Approved</span>
                        </td>
                        <td>
                            <span v-if="!user.is_admin" class="badge" :class="{ 'badge-current': user.member_status !== 'old' }">{{ { old: 'Alumni', faculty: 'Faculty' }[user.member_status] ?? 'Current' }}</span>
                        </td>
                        <td class="col-date">{{ user.joined }}</td>
                        <td class="col-actions">
                            <div v-if="!user.is_admin" class="approval-toggle" role="group" :aria-label="`Approval for ${user.name}`">
                                <button type="button" class="approval-approve" :aria-pressed="isApproved(user)" :disabled="isApproved(user)" @click="approve(user)">Approve</button>
                                <button type="button" class="approval-reject" :aria-pressed="user.is_rejected" :disabled="user.is_rejected" @click="reject(user)">Reject</button>
                            </div>
                            <Link :href="$url(`/admin/users/${user.id}/edit`)" class="btn btn-secondary">Edit</Link>
                        </td>
                    </tr>
                    <tr v-if="!users.data.length">
                        <td colspan="7" class="empty">{{ search ? 'No users match your search.' : 'No users yet.' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <span class="muted">{{ users.total }} {{ users.total === 1 ? 'user' : 'users' }}</span>
            <TablePager :pagination="users" />
        </div>
    </AdminLayout>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';

defineProps({ title: { type: String, required: true } });

const page = usePage();
</script>

<template>
    <div class="admin">
        <aside class="admin-sidebar">
            <div class="admin-brand">Admin Panel</div>
            <nav class="admin-nav">
                <Link :href="$url('/admin')" :class="{ active: page.component === 'admin/Dashboard' }">Dashboard</Link>
                <Link :href="$url('/admin/experiences')" :class="{ active: page.component.startsWith('admin/experiences') }">Experience</Link>
                <Link :href="$url('/admin/projects')" :class="{ active: page.component.startsWith('admin/projects') }">Projects</Link>
                <Link :href="$url('/admin/documents')" :class="{ active: page.component.startsWith('admin/documents') }">Documents</Link>
                <Link :href="$url('/admin/publications')" :class="{ active: page.component.startsWith('admin/publications') }">Publications</Link>
                <Link :href="$url('/admin/member-categories')" :class="{ active: page.component.startsWith('admin/member-categories') }">Categories</Link>
                <Link :href="$url('/admin/team-photos')" :class="{ active: page.component.startsWith('admin/team-photos') }">Team photos</Link>
                <Link :href="$url('/admin/hobbies')" :class="{ active: page.component.startsWith('admin/hobbies') }">Hobbies</Link>
                <Link :href="$url('/admin/messages')" :class="{ active: page.component.startsWith('admin/messages') }">
                    Messages
                    <span v-if="page.props.unreadMessages" class="nav-count">{{ page.props.unreadMessages }}</span>
                </Link>
                <Link :href="$url('/admin/users')" :class="{ active: page.component.startsWith('admin/users') }">
                    Users
                    <span v-if="page.props.pendingUsers" class="nav-count">{{ page.props.pendingUsers }}</span>
                </Link>
                <Link :href="$url('/admin/profile')" :class="{ active: page.component === 'admin/Profile' }">Profile</Link>
                <a :href="$url('/')" target="_blank" rel="noopener">View site</a>
            </nav>
        </aside>
        <div class="admin-main">
            <header class="admin-topbar">
                <h1>{{ title }}</h1>
                <div class="admin-user">
                    <span>{{ page.props.auth.user.name }}</span>
                    <Link :href="$url('/logout')" method="post" as="button" class="btn btn-secondary">Log out</Link>
                </div>
            </header>
            <main class="admin-content">
                <p v-if="page.props.flash.status" class="alert" role="status">{{ page.props.flash.status }}</p>
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminLayout from '../../../layouts/AdminLayout.vue';
import { url } from '../../../url';

const props = defineProps({
    category: { type: Object, default: null },
    nextPosition: { type: Number, default: 1 },
});

const pageTitle = computed(() => (props.category ? 'Edit category' : 'New category'));

const form = useForm({
    name: props.category?.name ?? '',
    position: props.category?.position ?? props.nextPosition,
});

const submit = () => {
    if (props.category) {
        form.put(url(`/admin/member-categories/${props.category.id}`));
    } else {
        form.post(url('/admin/member-categories'));
    }
};
</script>

<template>
    <Head :title="`${pageTitle} - Admin`" />
    <AdminLayout :title="pageTitle">
        <form class="card" @submit.prevent="submit">
            <label for="name">Name</label>
            <input id="name" v-model="form.name" type="text" maxlength="100" placeholder="e.g. Visiting Scholars" required />
            <p v-if="form.errors.name" class="field-error">{{ form.errors.name }}</p>

            <label for="position">Order</label>
            <input id="position" v-model="form.position" type="number" min="0" max="1000" required />
            <p class="field-hint">Lower numbers are shown first.</p>
            <p v-if="form.errors.position" class="field-error">{{ form.errors.position }}</p>

            <div class="actions">
                <button type="submit" class="btn" :disabled="form.processing">Save</button>
                <Link :href="$url('/admin/member-categories')" class="btn btn-secondary">Cancel</Link>
            </div>
        </form>
    </AdminLayout>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { shrinkPhoto } from '../../../image';
import AdminLayout from '../../../layouts/AdminLayout.vue';
import { url } from '../../../url';

const props = defineProps({ photo: { type: Object, default: null } });

const isEditing = computed(() => props.photo !== null);
const pageTitle = computed(() => (isEditing.value ? 'Edit team photo' : 'New team photo'));
const preview = ref(null);
const photoProblem = ref('');

const form = useForm({
    caption: props.photo?.caption ?? '',
    year: props.photo?.year ?? new Date().getFullYear(),
    image: null,
});

const pickImage = async (event) => {
    const file = event.target.files[0];

    form.image = null;
    preview.value = null;
    photoProblem.value = '';

    if (!file) {
        return;
    }

    try {
        form.image = await shrinkPhoto(file);
        preview.value = URL.createObjectURL(form.image);
    } catch {
        photoProblem.value = "That image couldn't be read. Please choose a JPG, PNG or WebP photo.";
    }
};

const submit = () => {
    // Browsers can't send files with PUT, so the update is posted with a method override
    if (isEditing.value) {
        form.transform((data) => ({ ...data, _method: 'put' })).post(url(`/admin/team-photos/${props.photo.id}`), { forceFormData: true });
    } else {
        form.post(url('/admin/team-photos'), { forceFormData: true });
    }
};
</script>

<template>
    <Head :title="`${pageTitle} - Admin`" />
    <AdminLayout :title="pageTitle">
        <form class="card" @submit.prevent="submit">
            <label for="image">Photo</label>
            <img v-if="preview || photo" class="image-preview" :src="preview ?? $url(photo.image)" alt="" />
            <input id="image" type="file" accept="image/jpeg,image/png,image/webp" :required="!isEditing" @change="pickImage" />
            <p class="field-hint">JPG, PNG or WebP. Large photos are shrunk before upload; wide photos look best.</p>
            <p v-if="photoProblem || form.errors.image" class="field-error">{{ photoProblem || form.errors.image }}</p>

            <label for="caption">Caption</label>
            <input id="caption" v-model="form.caption" type="text" maxlength="255" placeholder="e.g. Our team in 2026" required />
            <p v-if="form.errors.caption" class="field-error">{{ form.errors.caption }}</p>

            <label for="year">Year</label>
            <input id="year" v-model="form.year" type="number" min="1950" max="2100" required />
            <p v-if="form.errors.year" class="field-error">{{ form.errors.year }}</p>

            <div class="actions">
                <button type="submit" class="btn" :disabled="form.processing">Save</button>
                <Link :href="$url('/admin/team-photos')" class="btn btn-secondary">Cancel</Link>
            </div>
        </form>
    </AdminLayout>
</template>

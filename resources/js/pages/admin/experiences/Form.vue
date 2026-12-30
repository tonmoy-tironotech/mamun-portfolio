<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, defineAsyncComponent, ref } from 'vue';
import { shrinkPhoto } from '../../../image';
import AdminLayout from '../../../layouts/AdminLayout.vue';
import { url } from '../../../url';

// Loaded on demand so the editor isn't part of the public site's bundle
const RichEditor = defineAsyncComponent(() => import('../../../components/RichEditor.vue'));

const props = defineProps({ experience: { type: Object, default: null } });

const isEditing = computed(() => props.experience !== null);
const pageTitle = computed(() => (isEditing.value ? 'Edit experience' : 'New experience'));
const preview = ref(null);
const imageProblem = ref('');

const form = useForm({
    title: props.experience?.title ?? '',
    organization: props.experience?.organization ?? '',
    organization_url: props.experience?.organization_url ?? '',
    period: props.experience?.period ?? '',
    body: props.experience?.body ?? '',
    skills: props.experience?.skills ?? '',
    position: props.experience?.position ?? 0,
    image: null,
});

const pickImage = async (event) => {
    const file = event.target.files[0];

    form.image = null;
    preview.value = null;
    imageProblem.value = '';

    if (!file) {
        return;
    }

    try {
        form.image = await shrinkPhoto(file);
        preview.value = URL.createObjectURL(form.image);
    } catch {
        imageProblem.value = "That image couldn't be read. Please choose a JPG, PNG or WebP photo.";
    }
};

const submit = () => {
    // Browsers can't send files with PUT, so the update is posted with a method override
    if (isEditing.value) {
        form.transform((data) => ({ ...data, _method: 'put' })).post(url(`/admin/experiences/${props.experience.id}`), { forceFormData: true });
    } else {
        form.post(url('/admin/experiences'), { forceFormData: true });
    }
};
</script>

<template>
    <Head :title="`${pageTitle} - Admin`" />
    <AdminLayout :title="pageTitle">
        <form class="card" @submit.prevent="submit">
            <label for="title">Job title</label>
            <input id="title" v-model="form.title" type="text" maxlength="255" required />
            <p v-if="form.errors.title" class="field-error">{{ form.errors.title }}</p>

            <label for="organization">Organization</label>
            <input id="organization" v-model="form.organization" type="text" maxlength="255" required />
            <p v-if="form.errors.organization" class="field-error">{{ form.errors.organization }}</p>

            <label for="organization_url">Organization link (optional)</label>
            <input id="organization_url" v-model="form.organization_url" type="url" placeholder="https://" />
            <p v-if="form.errors.organization_url" class="field-error">{{ form.errors.organization_url }}</p>

            <label for="period">Period</label>
            <input id="period" v-model="form.period" type="text" maxlength="100" placeholder="e.g. May 2018-August 2018" required />
            <p v-if="form.errors.period" class="field-error">{{ form.errors.period }}</p>

            <label for="body">Description</label>
            <RichEditor id="body" v-model="form.body" min-height="220px" />
            <p v-if="form.errors.body" class="field-error">{{ form.errors.body }}</p>

            <label for="skills">Skills acquired (optional)</label>
            <input id="skills" v-model="form.skills" type="text" maxlength="1000" placeholder="e.g. MATLAB, Python" />
            <p v-if="form.errors.skills" class="field-error">{{ form.errors.skills }}</p>

            <label for="image">Image (optional)</label>
            <img v-if="preview || experience?.image" class="image-preview" :src="preview ?? $url(experience.image)" alt="" />
            <input id="image" type="file" accept="image/jpeg,image/png,image/webp" @change="pickImage" />
            <p class="field-hint">JPG, PNG or WebP. Large images are shrunk before upload.</p>
            <p v-if="imageProblem || form.errors.image" class="field-error">{{ imageProblem || form.errors.image }}</p>

            <label for="position">Order</label>
            <input id="position" v-model="form.position" type="number" min="0" max="1000" required />
            <p class="field-hint">Lower numbers are shown first. A new entry with 0 goes to the top.</p>
            <p v-if="form.errors.position" class="field-error">{{ form.errors.position }}</p>

            <div class="actions">
                <button type="submit" class="btn" :disabled="form.processing">Save</button>
                <Link :href="$url('/admin/experiences')" class="btn btn-secondary">Cancel</Link>
            </div>
        </form>
    </AdminLayout>
</template>

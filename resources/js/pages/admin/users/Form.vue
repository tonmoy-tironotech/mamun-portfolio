<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../layouts/AdminLayout.vue';
import { url } from '../../../url';

const props = defineProps({
    user: { type: Object, required: true },
    memberStatuses: { type: Object, required: true },
    categories: { type: Array, required: true },
});

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    student_id: props.user.student_id ?? '',
    education_level: props.user.education_level ?? '',
    mobile: props.user.mobile ?? '',
    member_status: props.user.member_status,
    member_category_id: props.user.member_category_id,
    research_area: props.user.research_area ?? '',
    website: props.user.website ?? '',
    member_years: props.user.member_years ?? '',
    thesis_title: props.user.thesis_title ?? '',
    first_position: props.user.first_position ?? '',
    current_position: props.user.current_position ?? '',
    password: '',
    password_confirmation: '',
});

const removePhoto = () => {
    if (confirm(`Remove the photo of ${props.user.name}?`)) {
        router.delete(url(`/admin/users/${props.user.id}/photo`), { preserveScroll: true });
    }
};

const submit = () => form.put(url(`/admin/users/${props.user.id}`), {
    onError: () => form.reset('password', 'password_confirmation'),
});
</script>

<template>
    <Head title="Edit user - Admin" />
    <AdminLayout title="Edit user">
        <form class="card" autocomplete="off" @submit.prevent="submit">
            <label for="name">Name</label>
            <input id="name" v-model="form.name" type="text" required />
            <p v-if="form.errors.name" class="field-error">{{ form.errors.name }}</p>

            <label for="email">Email</label>
            <input id="email" v-model="form.email" type="email" required />
            <p v-if="form.errors.email" class="field-error">{{ form.errors.email }}</p>

            <template v-if="!user.is_admin">
                <div v-if="user.profile_photo" class="photo-row">
                    <img :src="$url(user.profile_photo)" alt="" />
                    <button type="button" class="btn btn-danger" @click="removePhoto">Remove photo</button>
                </div>

                <label for="student_id">Student ID</label>
                <input id="student_id" v-model="form.student_id" type="text" maxlength="50" />
                <p v-if="form.errors.student_id" class="field-error">{{ form.errors.student_id }}</p>

                <label for="education_level">Education level</label>
                <input id="education_level" v-model="form.education_level" type="text" maxlength="100" />
                <p v-if="form.errors.education_level" class="field-error">{{ form.errors.education_level }}</p>

                <label for="mobile">Mobile</label>
                <input id="mobile" v-model="form.mobile" type="tel" />
                <p v-if="form.errors.mobile" class="field-error">{{ form.errors.mobile }}</p>

                <label for="member_status">Member status</label>
                <select id="member_status" v-model="form.member_status">
                    <option v-for="(label, key) in memberStatuses" :key="key" :value="key">{{ label }}</option>
                </select>
                <p class="field-hint">Chooses the section of the public Members page: Faculty, Members or Alumni.</p>
                <p v-if="form.errors.member_status" class="field-error">{{ form.errors.member_status }}</p>

                <label for="member_category_id">Category</label>
                <select id="member_category_id" v-model="form.member_category_id">
                    <option :value="null">No category</option>
                    <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                </select>
                <p class="field-hint">The heading this person gets under Alumni.</p>
                <p v-if="form.errors.member_category_id" class="field-error">{{ form.errors.member_category_id }}</p>

                <label for="research_area">Research area</label>
                <input id="research_area" v-model="form.research_area" type="text" maxlength="255" placeholder="e.g. Speech Processing" />
                <p v-if="form.errors.research_area" class="field-error">{{ form.errors.research_area }}</p>

                <label for="website">Website or profile link</label>
                <input id="website" v-model="form.website" type="url" placeholder="https://" />
                <p v-if="form.errors.website" class="field-error">{{ form.errors.website }}</p>

                <template v-if="form.member_status === 'old'">
                    <label for="member_years">Years at the lab</label>
                    <input id="member_years" v-model="form.member_years" type="text" maxlength="30" placeholder="e.g. 2022-2026" />
                    <p v-if="form.errors.member_years" class="field-error">{{ form.errors.member_years }}</p>

                    <label for="thesis_title">Thesis title</label>
                    <input id="thesis_title" v-model="form.thesis_title" type="text" maxlength="500" />
                    <p v-if="form.errors.thesis_title" class="field-error">{{ form.errors.thesis_title }}</p>

                    <label for="first_position">First position after graduation</label>
                    <input id="first_position" v-model="form.first_position" type="text" maxlength="255" />
                    <p v-if="form.errors.first_position" class="field-error">{{ form.errors.first_position }}</p>

                    <label for="current_position">Current position</label>
                    <input id="current_position" v-model="form.current_position" type="text" maxlength="255" />
                    <p v-if="form.errors.current_position" class="field-error">{{ form.errors.current_position }}</p>
                </template>
            </template>

            <label for="password">New password</label>
            <input id="password" v-model="form.password" type="password" autocomplete="new-password" />
            <p class="field-hint">Leave empty to keep the current password.</p>
            <p v-if="form.errors.password" class="field-error">{{ form.errors.password }}</p>

            <label for="password_confirmation">Confirm new password</label>
            <input id="password_confirmation" v-model="form.password_confirmation" type="password" autocomplete="new-password" />

            <div class="actions">
                <button type="submit" class="btn" :disabled="form.processing">Save</button>
                <Link :href="$url('/admin/users')" class="btn btn-secondary">Cancel</Link>
            </div>
        </form>
    </AdminLayout>
</template>

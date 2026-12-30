<script setup>
import { Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, ref } from 'vue';
import { squarePhoto } from '../image';
import SiteLayout from '../layouts/SiteLayout.vue';
import { url } from '../url';

const props = defineProps({
    details: { type: Object, required: true },
    categories: { type: Array, required: true },
});

const page = usePage();
const user = page.props.auth.user;

const profile = useForm({ name: user.name, email: user.email });
const details = useForm({
    education_level: props.details.education_level ?? '',
    mobile: props.details.mobile ?? '',
    member_category_id: props.details.member_category_id,
    research_area: props.details.research_area ?? '',
    website: props.details.website ?? '',
    member_years: props.details.member_years ?? '',
    thesis_title: props.details.thesis_title ?? '',
    first_position: props.details.first_position ?? '',
    current_position: props.details.current_position ?? '',
});
const password = useForm({ current_password: '', password: '', password_confirmation: '' });

const authUser = computed(() => page.props.auth.user);
const photoForm = useForm({ photo: null });
const photoPreview = ref(null);
const photoProblem = ref('');

const clearPreview = () => {
    if (photoPreview.value) {
        URL.revokeObjectURL(photoPreview.value);
    }

    photoPreview.value = null;
    photoForm.photo = null;
};

// The photo is cropped to a square and shrunk here, before it is uploaded
const pickPhoto = async (event) => {
    const file = event.target.files[0];

    event.target.value = '';
    photoProblem.value = '';
    photoForm.clearErrors();

    if (!file) {
        return;
    }

    try {
        clearPreview();
        photoForm.photo = await squarePhoto(file);
        photoPreview.value = URL.createObjectURL(photoForm.photo);
    } catch {
        photoProblem.value = "That image couldn't be read. Please choose a JPG, PNG or WebP photo.";
    }
};

const savePhoto = () => photoForm.post(url('/student-corner/profile/photo'), {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: clearPreview,
});

const removePhoto = () => {
    if (confirm('Remove your profile photo?')) {
        router.delete(url('/student-corner/profile/photo'), { preserveScroll: true });
    }
};

onBeforeUnmount(clearPreview);

const saveProfile = () => profile.put(url('/student-corner/profile'), { preserveScroll: true });

const saveDetails = () => details.put(url('/student-corner/profile/details'), { preserveScroll: true });

const savePassword = () => password.put(url('/student-corner/profile/password'), {
    preserveScroll: true,
    onSuccess: () => password.reset(),
    onError: () => password.reset('current_password'),
});
</script>

<template>
    <SiteLayout wide>
        <div class="post student-profile">
            <Link :href="$url('/student-corner')" class="project-back">&larr; Back to Student Corner</Link>
            <h2>My Profile</h2>
            <p v-if="page.props.flash.status" class="profile-alert" role="status">{{ page.props.flash.status }}</p>

            <section v-if="authUser.email_verified" class="profile-card profile-photo-card">
                <img class="profile-avatar" :src="photoPreview ?? $url(authUser.profile_photo ?? '/images/default_avatar.svg')" alt="" />
                <div class="profile-photo-body">
                    <h3>Profile photo</h3>
                    <p v-if="!authUser.profile_photo && !photoPreview" class="photo-warning-text">
                        You haven't uploaded a profile photo yet. Please add one. It is shown next to your name on the Members page.
                    </p>
                    <p v-else>It is shown next to your name on the Members page.</p>

                    <div class="photo-actions">
                        <label class="photo-pick">
                            Choose photo
                            <input type="file" accept="image/jpeg,image/png,image/webp" @change="pickPhoto" />
                        </label>
                        <button v-if="photoForm.photo" type="button" class="photo-button" :disabled="photoForm.processing" @click="savePhoto">Save photo</button>
                        <button v-else-if="authUser.profile_photo" type="button" class="photo-remove" @click="removePhoto">Remove photo</button>
                    </div>
                    <p v-if="photoProblem || photoForm.errors.photo" class="field-error">{{ photoProblem || photoForm.errors.photo }}</p>
                </div>
            </section>

            <form v-if="!authUser.is_admin" class="auth-form profile-card profile-details" @submit.prevent="saveDetails">
                <h3>Student details</h3>
                <p class="profile-note">Everything except your student ID and mobile number is shown on the Members page.</p>

                <div class="profile-fields">
                    <div>
                        <label for="student_id">Student ID</label>
                        <input id="student_id" :value="props.details.student_id ?? '-'" type="text" disabled />
                        <p class="profile-note">Only an admin can change this.</p>
                    </div>
                    <div>
                        <label for="mobile">Mobile</label>
                        <input id="mobile" v-model="details.mobile" type="tel" autocomplete="tel" placeholder="01XXXXXXXXX" required />
                        <p v-if="details.errors.mobile" class="field-error">{{ details.errors.mobile }}</p>
                    </div>
                    <div>
                        <label for="member_category_id">Category</label>
                        <select id="member_category_id" v-model="details.member_category_id">
                            <option :value="null">No category</option>
                            <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                        </select>
                        <p v-if="details.errors.member_category_id" class="field-error">{{ details.errors.member_category_id }}</p>
                    </div>
                    <div>
                        <label for="education_level">Education level</label>
                        <input id="education_level" v-model="details.education_level" type="text" maxlength="100" placeholder="e.g. B.Sc 3rd year, M.Sc, PhD" required />
                        <p v-if="details.errors.education_level" class="field-error">{{ details.errors.education_level }}</p>
                    </div>
                    <div>
                        <label for="research_area">Research area</label>
                        <input id="research_area" v-model="details.research_area" type="text" maxlength="255" placeholder="e.g. Speech Processing" />
                        <p v-if="details.errors.research_area" class="field-error">{{ details.errors.research_area }}</p>
                    </div>
                    <div>
                        <label for="website">Website or profile link</label>
                        <input id="website" v-model="details.website" type="url" placeholder="https://" />
                        <p v-if="details.errors.website" class="field-error">{{ details.errors.website }}</p>
                    </div>
                    <template v-if="props.details.member_status === 'old'">
                        <div>
                            <label for="member_years">Years at the lab</label>
                            <input id="member_years" v-model="details.member_years" type="text" maxlength="30" placeholder="e.g. 2022-2026" />
                            <p v-if="details.errors.member_years" class="field-error">{{ details.errors.member_years }}</p>
                        </div>
                        <div>
                            <label for="thesis_title">Thesis title</label>
                            <input id="thesis_title" v-model="details.thesis_title" type="text" maxlength="500" />
                            <p v-if="details.errors.thesis_title" class="field-error">{{ details.errors.thesis_title }}</p>
                        </div>
                        <div>
                            <label for="first_position">First position after graduation</label>
                            <input id="first_position" v-model="details.first_position" type="text" maxlength="255" />
                            <p v-if="details.errors.first_position" class="field-error">{{ details.errors.first_position }}</p>
                        </div>
                        <div>
                            <label for="current_position">Current position</label>
                            <input id="current_position" v-model="details.current_position" type="text" maxlength="255" />
                            <p v-if="details.errors.current_position" class="field-error">{{ details.errors.current_position }}</p>
                        </div>
                    </template>
                </div>

                <button type="submit" class="auth-submit" :disabled="details.processing">Save details</button>
            </form>

            <div class="profile-grid">
                <form class="auth-form profile-card" @submit.prevent="saveProfile">
                    <h3>Account details</h3>

                    <label for="name">Name</label>
                    <input id="name" v-model="profile.name" type="text" autocomplete="name" required />
                    <p v-if="profile.errors.name" class="field-error">{{ profile.errors.name }}</p>

                    <label for="email">Email</label>
                    <input id="email" v-model="profile.email" type="email" autocomplete="username" required />
                    <p v-if="profile.errors.email" class="field-error">{{ profile.errors.email }}</p>

                    <button type="submit" class="auth-submit" :disabled="profile.processing">Save</button>
                </form>

                <form class="auth-form profile-card" @submit.prevent="savePassword">
                    <h3>Change password</h3>

                    <label for="current_password">Current password</label>
                    <input id="current_password" v-model="password.current_password" type="password" autocomplete="current-password" required />
                    <p v-if="password.errors.current_password" class="field-error">{{ password.errors.current_password }}</p>

                    <label for="password">New password</label>
                    <input id="password" v-model="password.password" type="password" autocomplete="new-password" required />
                    <p v-if="password.errors.password" class="field-error">{{ password.errors.password }}</p>

                    <label for="password_confirmation">Confirm new password</label>
                    <input id="password_confirmation" v-model="password.password_confirmation" type="password" autocomplete="new-password" required />

                    <button type="submit" class="auth-submit" :disabled="password.processing">Change password</button>
                </form>
            </div>
        </div>
    </SiteLayout>
</template>

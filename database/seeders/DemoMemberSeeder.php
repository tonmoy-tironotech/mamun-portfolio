<?php

namespace Database\Seeders;

use App\Models\MemberCategory;
use App\Models\TeamPhoto;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Made-up people for trying out the Members page. Not part of DatabaseSeeder,
 * so they never reach a live site by accident:
 * php artisan db:seed --class=DemoMemberSeeder
 */
class DemoMemberSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Load the demo categories, members and team photos. Ones that already exist are left alone.
     */
    public function run(): void
    {
        $members = [
            ['Arif Hossain', 'PhD Students', 'PhD', 'Speech Enhancement', 'current'],
            ['Nusrat Jahan', 'PhD Students', 'PhD', 'Cochlear Implants', 'current'],
            ['Tanvir Ahmed', 'Master Students', 'M.Sc', 'Speaker Recognition', 'current'],
            ['Farhana Akter', 'Master Students', 'M.Sc', 'Speech Emotion Recognition', 'current'],
            ['Sakib Rahman', 'Undergraduate Students', 'B.Sc 4th year', 'Machine Learning', 'current'],
            ['Maliha Chowdhury', 'Undergraduate Students', 'B.Sc 4th year', 'Biomedical Signals', 'current'],
            ['Rafiul Islam', 'Undergraduate Students', 'B.Sc 3rd year', 'Deep Learning', 'current'],
            ['Imran Kabir', 'Undergraduate Students', 'B.Sc 3rd year', 'Embedded Systems', 'current'],
            ['Sadia Sultana', 'PhD Students', 'PhD', 'Hearing Devices', 'old', '2018-2023', 'Noise-robust speech coding for cochlear implants', 'Postdoctoral Researcher', 'Research Scientist'],
            ['Mahmudul Hasan', 'Master Students', 'M.Sc', 'Speech Recognition', 'old', '2020-2022', 'Low-resource Bangla speech recognition', 'Machine Learning Engineer', 'Senior Machine Learning Engineer'],
            ['Tasnim Ferdous', 'Master Students', 'M.Sc', 'Audio Processing', 'old', '2021-2023', 'Speech intelligibility in reverberant rooms', 'Lecturer', 'PhD Student'],
            ['Nayeem Uddin', 'Undergraduate Students', 'B.Sc', 'Signal Processing', 'old', '2020-2024', 'Real-time noise suppression on mobile devices', 'Software Engineer', 'Software Engineer'],
            ['Shahriar Alam', 'PhD Students', 'PhD', 'Speech Perception', 'old', '2017-2022', 'Predicting speech understanding for hearing aid users', 'Assistant Professor', 'Associate Professor'],
            ['Rumana Haque', 'Undergraduate Students', 'B.Sc', 'Image Processing', 'old', '2019-2023', 'Bangla sign language recognition', 'Junior Data Analyst', 'M.Sc Student'],
            ['Lamia Karim', 'Visiting Scholars', 'Visiting Researcher', 'Auditory Neuroscience', 'old', '2023', null, 'Research Fellow', 'Research Fellow'],
            ['Zahid Mahmud', 'Visiting Scholars', 'Postdoctoral Researcher', 'Acoustic Modelling', 'old', '2021-2022', null, 'Lecturer', 'Assistant Professor'],
        ];

        $categories = [];

        foreach (['PhD Students', 'Master Students', 'Undergraduate Students', 'Visiting Scholars'] as $index => $name) {
            $categories[$name] = MemberCategory::firstOrCreate(['name' => $name], ['position' => $index + 1])->id;
        }

        foreach ($members as $index => $member) {
            $number = $index + 1;
            $email = "demo.student{$number}@example.com";

            if (User::where('email', $email)->exists()) {
                continue;
            }

            (new User)->forceFill([
                'name' => $member[0],
                'email' => $email,
                // Random and never shown, so nobody can log in as a demo member
                'password' => Str::random(40),
                'student_id' => sprintf('DEMO-%02d', $number),
                'education_level' => $member[2],
                'research_area' => $member[3],
                'member_status' => $member[4],
                'member_category_id' => $categories[$member[1]],
                'member_years' => $member[5] ?? null,
                'thesis_title' => $member[6] ?? null,
                'first_position' => $member[7] ?? null,
                'current_position' => $member[8] ?? null,
                'profile_photo' => "/images/demo/student-{$number}.svg",
                'email_verified_at' => now(),
                'approved_at' => now(),
            ])->save();
        }

        foreach (range(2018, 2026) as $year) {
            TeamPhoto::firstOrCreate(
                ['image' => "/images/demo/team-{$year}.svg"],
                ['caption' => 'Our team', 'year' => $year],
            );
        }
    }
}

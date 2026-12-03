<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EducationFormBuilderRecord;
use App\Models\EducationFormBuilderParty;
use App\Models\EducationFormBuilderCash;
use App\Models\EducationFormBuilderCrew;
use App\Models\EducationFormBuilderSupply;
use App\Models\EducationFormBuilderDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Kindredroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5200000376',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@education-form-builder.test'],
            [
                'name' => 'Mateo Pereira Kindredroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+52000003761',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@education-form-builder.test'],
            [
                'name' => 'Sofia Silva Kindredroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+52000003762',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kindredroom',
            'legal_name' => 'Kindredroom Education Form Builder',
            'tagline' => 'Education Form Builder in Mexico City',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Mexico',
            'city' => 'Mexico City',
            'currency' => 'MXN',
            'address' => '476 Avenida Reforma, Mexico City, Mexico',
            'timezone' => 'America/Mexico_City',
            'locale' => 'es_MX',
            'company_phone' => '+5200000376',
            'company_email' => 'hello@education-form-builder.test',
            'whatsapp' => '5200000376',
            'service_area' => 'Mexico City, Mexico',
            'tax_name' => 'IVA',
            'tax_rate' => '16',
            'invoice_prefix' => 'KIND-0376',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EducationFormBuilderRecord::query()->updateOrCreate(
            ['student_code' => 'Education Form Builder record 1 · Mateo Pereira Kindredroom · Kindredroom'],
            [
                'student_code' => 'Education Form Builder record 1 · Mateo Pereira Kindredroom · Kindredroom',
                'course_name' => 'Mateo Pereira Kindredroom',
                'session_on' => '2026-12-26',
                'class_note' => 'Education Form Builder record 1 · Mateo Pereira Kindredroom · Kindredroom is a education row for Kindredroom in Mexico City, Mexico. The amount on this row is 2384.00 MXN. It belongs on the Education Form Builder book and is not reused by another application.',
                'priority_band' => 'low',
                'channel_name' => 'Mateo Pereira Kindredroom'
            ]
        );
        EducationFormBuilderRecord::query()->updateOrCreate(
            ['student_code' => 'Education Form Builder record 2 · Sofia Silva Kindredroom · Kindredroom'],
            [
                'student_code' => 'Education Form Builder record 2 · Sofia Silva Kindredroom · Kindredroom',
                'course_name' => 'Sofia Silva Kindredroom',
                'session_on' => '2026-12-27',
                'class_note' => 'Education Form Builder record 2 · Sofia Silva Kindredroom · Kindredroom is a education row for Kindredroom in Mexico City, Mexico. The amount on this row is 2408.00 MXN. It belongs on the Education Form Builder book and is not reused by another application.',
                'priority_band' => 'normal',
                'channel_name' => 'Sofia Silva Kindredroom'
            ]
        );
        EducationFormBuilderRecord::query()->updateOrCreate(
            ['student_code' => 'Education Form Builder record 3 · Camila Pereira Kindredroom · Kindredroom'],
            [
                'student_code' => 'Education Form Builder record 3 · Camila Pereira Kindredroom · Kindredroom',
                'course_name' => 'Camila Pereira Kindredroom',
                'session_on' => '2026-12-01',
                'class_note' => 'Education Form Builder record 3 · Camila Pereira Kindredroom · Kindredroom is a education row for Kindredroom in Mexico City, Mexico. The amount on this row is 2432.00 MXN. It belongs on the Education Form Builder book and is not reused by another application.',
                'priority_band' => 'high',
                'channel_name' => 'Camila Pereira Kindredroom'
            ]
        );
        EducationFormBuilderRecord::query()->updateOrCreate(
            ['student_code' => 'Education Form Builder record 4 · Andre Silva Kindredroom · Kindredroom'],
            [
                'student_code' => 'Education Form Builder record 4 · Andre Silva Kindredroom · Kindredroom',
                'course_name' => 'Andre Silva Kindredroom',
                'session_on' => '2026-12-02',
                'class_note' => 'Education Form Builder record 4 · Andre Silva Kindredroom · Kindredroom is a education row for Kindredroom in Mexico City, Mexico. The amount on this row is 2456.00 MXN. It belongs on the Education Form Builder book and is not reused by another application.',
                'priority_band' => 'urgent',
                'channel_name' => 'Andre Silva Kindredroom'
            ]
        );
        EducationFormBuilderParty::query()->updateOrCreate(
            ['learner_name' => 'Education Form Builder party 1 · Lucia Pereira Kindredroom · Kindredroom'],
            [
                'learner_name' => 'Education Form Builder party 1 · Lucia Pereira Kindredroom · Kindredroom',
                'guardian_name' => 'Lucia Pereira Kindredroom',
                'attendance_pct' => 18,
                'active_student' => true,
                'open_balance' => 2395.00,
                'renewal_on' => '2026-12-26'
            ]
        );
        EducationFormBuilderParty::query()->updateOrCreate(
            ['learner_name' => 'Education Form Builder party 2 · Diego Silva Kindredroom · Kindredroom'],
            [
                'learner_name' => 'Education Form Builder party 2 · Diego Silva Kindredroom · Kindredroom',
                'guardian_name' => 'Diego Silva Kindredroom',
                'attendance_pct' => 23,
                'active_student' => false,
                'open_balance' => 2419.00,
                'renewal_on' => '2026-12-27'
            ]
        );
        EducationFormBuilderParty::query()->updateOrCreate(
            ['learner_name' => 'Education Form Builder party 3 · Valentina Pereira Kindredroom · Kindredroom'],
            [
                'learner_name' => 'Education Form Builder party 3 · Valentina Pereira Kindredroom · Kindredroom',
                'guardian_name' => 'Valentina Pereira Kindredroom',
                'attendance_pct' => 28,
                'active_student' => true,
                'open_balance' => 2443.00,
                'renewal_on' => '2026-12-01'
            ]
        );
        EducationFormBuilderParty::query()->updateOrCreate(
            ['learner_name' => 'Education Form Builder party 4 · Noah Silva Kindredroom · Kindredroom'],
            [
                'learner_name' => 'Education Form Builder party 4 · Noah Silva Kindredroom · Kindredroom',
                'guardian_name' => 'Noah Silva Kindredroom',
                'attendance_pct' => 33,
                'active_student' => false,
                'open_balance' => 2467.00,
                'renewal_on' => '2026-12-02'
            ]
        );
        EducationFormBuilderCash::query()->updateOrCreate(
            ['currency_code' => 'Education Form Builder cash 1 · Isabella Pereira Kindredroom · Kindredroom'],
            [
                'currency_code' => 'Education Form Builder cash 1 · Isabella Pereira Kindredroom · Kindredroom',
                'late_fee' => 2406.00,
                'due_on' => '2026-12-26',
                'tax_amount' => 2406.00,
                'paid_amount' => 2406.00,
                'method_name' => 'cash'
            ]
        );
        EducationFormBuilderCash::query()->updateOrCreate(
            ['currency_code' => 'Education Form Builder cash 2 · Leo Silva Kindredroom · Kindredroom'],
            [
                'currency_code' => 'Education Form Builder cash 2 · Leo Silva Kindredroom · Kindredroom',
                'late_fee' => 2430.00,
                'due_on' => '2026-12-27',
                'tax_amount' => 2430.00,
                'paid_amount' => 2430.00,
                'method_name' => 'card'
            ]
        );
        EducationFormBuilderCash::query()->updateOrCreate(
            ['currency_code' => 'Education Form Builder cash 3 · Maya Pereira Kindredroom · Kindredroom'],
            [
                'currency_code' => 'Education Form Builder cash 3 · Maya Pereira Kindredroom · Kindredroom',
                'late_fee' => 2454.00,
                'due_on' => '2026-12-01',
                'tax_amount' => 2454.00,
                'paid_amount' => 2454.00,
                'method_name' => 'transfer'
            ]
        );
        EducationFormBuilderCash::query()->updateOrCreate(
            ['currency_code' => 'Education Form Builder cash 4 · Owen Silva Kindredroom · Kindredroom'],
            [
                'currency_code' => 'Education Form Builder cash 4 · Owen Silva Kindredroom · Kindredroom',
                'late_fee' => 2478.00,
                'due_on' => '2026-12-02',
                'tax_amount' => 2478.00,
                'paid_amount' => 2478.00,
                'method_name' => 'credit'
            ]
        );
        EducationFormBuilderCrew::query()->updateOrCreate(
            ['station_name' => 'Education Form Builder crew 1 · Mateo Pereira Kindredroom · Kindredroom'],
            [
                'station_name' => 'Education Form Builder crew 1 · Mateo Pereira Kindredroom · Kindredroom',
                'skill_name' => 'Mateo Pereira Kindredroom',
                'overtime_ok' => true,
                'crew_note' => 'Education Form Builder crew 1 · Mateo Pereira Kindredroom · Kindredroom is a education row for Kindredroom in Mexico City, Mexico. The amount on this row is 2417.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.',
                'hourly_rate' => 2417.00,
                'hired_on' => '2026-12-26'
            ]
        );
        EducationFormBuilderCrew::query()->updateOrCreate(
            ['station_name' => 'Education Form Builder crew 2 · Sofia Silva Kindredroom · Kindredroom'],
            [
                'station_name' => 'Education Form Builder crew 2 · Sofia Silva Kindredroom · Kindredroom',
                'skill_name' => 'Sofia Silva Kindredroom',
                'overtime_ok' => false,
                'crew_note' => 'Education Form Builder crew 2 · Sofia Silva Kindredroom · Kindredroom is a education row for Kindredroom in Mexico City, Mexico. The amount on this row is 2441.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.',
                'hourly_rate' => 2441.00,
                'hired_on' => '2026-12-27'
            ]
        );
        EducationFormBuilderCrew::query()->updateOrCreate(
            ['station_name' => 'Education Form Builder crew 3 · Camila Pereira Kindredroom · Kindredroom'],
            [
                'station_name' => 'Education Form Builder crew 3 · Camila Pereira Kindredroom · Kindredroom',
                'skill_name' => 'Camila Pereira Kindredroom',
                'overtime_ok' => true,
                'crew_note' => 'Education Form Builder crew 3 · Camila Pereira Kindredroom · Kindredroom is a education row for Kindredroom in Mexico City, Mexico. The amount on this row is 2465.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.',
                'hourly_rate' => 2465.00,
                'hired_on' => '2026-12-01'
            ]
        );
        EducationFormBuilderCrew::query()->updateOrCreate(
            ['station_name' => 'Education Form Builder crew 4 · Andre Silva Kindredroom · Kindredroom'],
            [
                'station_name' => 'Education Form Builder crew 4 · Andre Silva Kindredroom · Kindredroom',
                'skill_name' => 'Andre Silva Kindredroom',
                'overtime_ok' => false,
                'crew_note' => 'Education Form Builder crew 4 · Andre Silva Kindredroom · Kindredroom is a education row for Kindredroom in Mexico City, Mexico. The amount on this row is 2489.00 MXN. It belongs on the Crew · Mexico City book and is not reused by another application.',
                'hourly_rate' => 2489.00,
                'hired_on' => '2026-12-02'
            ]
        );
        EducationFormBuilderSupply::query()->updateOrCreate(
            ['contact_name' => 'Education Form Builder supply 1 · Lucia Pereira Kindredroom · Kindredroom'],
            [
                'contact_name' => 'Education Form Builder supply 1 · Lucia Pereira Kindredroom · Kindredroom',
                'min_order' => 18,
                'warehouse_name' => 'Lucia Pereira Kindredroom',
                'currency_code' => 'Mexico City Currency 1',
                'pack_qty' => 18,
                'next_delivery' => '2026-12-26'
            ]
        );
        EducationFormBuilderSupply::query()->updateOrCreate(
            ['contact_name' => 'Education Form Builder supply 2 · Diego Silva Kindredroom · Kindredroom'],
            [
                'contact_name' => 'Education Form Builder supply 2 · Diego Silva Kindredroom · Kindredroom',
                'min_order' => 23,
                'warehouse_name' => 'Diego Silva Kindredroom',
                'currency_code' => 'Mexico City Currency 2',
                'pack_qty' => 23,
                'next_delivery' => '2026-12-27'
            ]
        );
        EducationFormBuilderSupply::query()->updateOrCreate(
            ['contact_name' => 'Education Form Builder supply 3 · Valentina Pereira Kindredroom · Kindredroom'],
            [
                'contact_name' => 'Education Form Builder supply 3 · Valentina Pereira Kindredroom · Kindredroom',
                'min_order' => 28,
                'warehouse_name' => 'Valentina Pereira Kindredroom',
                'currency_code' => 'Mexico City Currency 3',
                'pack_qty' => 28,
                'next_delivery' => '2026-12-01'
            ]
        );
        EducationFormBuilderSupply::query()->updateOrCreate(
            ['contact_name' => 'Education Form Builder supply 4 · Noah Silva Kindredroom · Kindredroom'],
            [
                'contact_name' => 'Education Form Builder supply 4 · Noah Silva Kindredroom · Kindredroom',
                'min_order' => 33,
                'warehouse_name' => 'Noah Silva Kindredroom',
                'currency_code' => 'Mexico City Currency 4',
                'pack_qty' => 33,
                'next_delivery' => '2026-12-02'
            ]
        );
        EducationFormBuilderDiary::query()->updateOrCreate(
            ['owner_name' => 'Education Form Builder diary 1 · Isabella Pereira Kindredroom · Kindredroom'],
            [
                'owner_name' => 'Education Form Builder diary 1 · Isabella Pereira Kindredroom · Kindredroom',
                'severity' => 'info',
                'witness_name' => 'Isabella Pereira Kindredroom',
                'attachment_ref' => 'Mexico City File reference 1',
                'minutes_spent' => 18,
                'next_step' => 'Mexico City Next step 1'
            ]
        );
        EducationFormBuilderDiary::query()->updateOrCreate(
            ['owner_name' => 'Education Form Builder diary 2 · Leo Silva Kindredroom · Kindredroom'],
            [
                'owner_name' => 'Education Form Builder diary 2 · Leo Silva Kindredroom · Kindredroom',
                'severity' => 'watch',
                'witness_name' => 'Leo Silva Kindredroom',
                'attachment_ref' => 'Mexico City File reference 2',
                'minutes_spent' => 23,
                'next_step' => 'Mexico City Next step 2'
            ]
        );
        EducationFormBuilderDiary::query()->updateOrCreate(
            ['owner_name' => 'Education Form Builder diary 3 · Maya Pereira Kindredroom · Kindredroom'],
            [
                'owner_name' => 'Education Form Builder diary 3 · Maya Pereira Kindredroom · Kindredroom',
                'severity' => 'act',
                'witness_name' => 'Maya Pereira Kindredroom',
                'attachment_ref' => 'Mexico City File reference 3',
                'minutes_spent' => 28,
                'next_step' => 'Mexico City Next step 3'
            ]
        );
        EducationFormBuilderDiary::query()->updateOrCreate(
            ['owner_name' => 'Education Form Builder diary 4 · Owen Silva Kindredroom · Kindredroom'],
            [
                'owner_name' => 'Education Form Builder diary 4 · Owen Silva Kindredroom · Kindredroom',
                'severity' => 'stop',
                'witness_name' => 'Owen Silva Kindredroom',
                'attachment_ref' => 'Mexico City File reference 4',
                'minutes_spent' => 33,
                'next_step' => 'Mexico City Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'education-form-builder-open'],
            [
                'title' => 'How Kindredroom opens Education Form Builder',
                'excerpt' => 'For education in Mexico City, Kindredroom uses Education Form Builder instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Kindredroom in Mexico City runs Education Form Builder from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'education-form-builder-monday'],
            [
                'title' => 'Education Form Builder Monday checklist',
                'category' => 'education',
                'body' => 'Open Education Form Builder, then Money · Kindredroom, then Diary · Kindredroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}

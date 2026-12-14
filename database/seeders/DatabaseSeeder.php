<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\CheckIn;
use App\Models\Child;
use App\Models\CommunicationList;
use App\Models\Donation;
use App\Models\Event;
use App\Models\EventRsvp;
use App\Models\Fund;
use App\Models\Household;
use App\Models\Member;
use App\Models\MessageLog;
use App\Models\Ministry;
use App\Models\Pledge;
use App\Models\Room;
use App\Models\RoomBooking;
use App\Models\ShiftAssignment;
use App\Models\User;
use App\Models\VolunteerShift;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(20261213);

        $users = $this->seedUsers();
        $households = $this->seedHouseholds();
        $members = $this->seedMembers($users, $households);
        $funds = $this->seedFunds();

        $this->seedGiving($members, $funds, $users['admin']);
        $this->seedPledges($members, $funds);
        $this->seedCommunication($members, $users['admin']);

        $rooms = $this->seedRooms();
        $events = $this->seedEvents($rooms, $members, $users['admin']);
        $this->seedBookings($rooms, $events, $users['admin']);

        $ministries = $this->seedMinistries($members);
        $this->seedShifts($ministries, $members);

        $children = $this->seedChildren($members);
        $this->seedCheckIns($children, $users);

        $this->command?->newLine();
        $this->command?->info('Zomba Calvary Family Church demo data seeded.');
        $this->command?->table(
            ['Role', 'Email', 'Password'],
            [
                ['Administrator', 'admin@zcfc.org', 'password'],
                ['Church staff', 'staff@zcfc.org', 'password'],
                ['Ministry leader', 'leader@zcfc.org', 'password'],
                ['Member', 'grace.banda@example.com', 'password'],
                ['Volunteer', 'gift.nkhoma@example.com', 'password'],
                ['Parent', 'parent@zcfc.org', 'password'],
            ]
        );
    }

    protected function seedUsers(): array
    {
        $definitions = [
            'admin' => ['Rev. Dr. James Mwale', 'admin@zcfc.org', 'admin', '+265 999 111 001'],
            'staff' => ['Thoko Phiri', 'staff@zcfc.org', 'staff', '+265 999 111 002'],
            'leader' => ['Chikondi Mbewe', 'leader@zcfc.org', 'ministry_leader', '+265 999 111 003'],
            'member' => ['Grace Banda', 'grace.banda@example.com', 'member', '+265 999 111 004'],
            'volunteer' => ['Gift Nkhoma', 'gift.nkhoma@example.com', 'volunteer', '+265 999 111 005'],
            'parent' => ['Tamara Mbewe', 'parent@zcfc.org', 'parent', '+265 999 111 006'],
        ];

        $users = [];

        foreach ($definitions as $key => [$name, $email, $role, $phone]) {
            $users[$key] = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'role' => $role,
                    'phone' => $phone,
                    'is_active' => true,
                    'password' => 'password',
                ]
            );
        }

        return $users;
    }

    protected function seedHouseholds(): array
    {
        $names = [
            'Banda Family' => ['12 Chileka Road', 'Grace and Peter Banda'],
            'Mwale Family' => ['Pastor\'s residence, Calvary Close', 'Pastoral family'],
            'Phiri Family' => ['45 Sadzi Road', 'Thoko and Daniel Phiri'],
            'Mbewe Family' => ['8 Mulunguzi Drive', 'Chikondi and Tamara Mbewe'],
            'Chirwa Family' => ['21 Cobbe Barracks Road', 'Limbani and Mercy Chirwa'],
            'Tembo Family' => ['3 Chinamwali', 'Joseph Tembo'],
            'Kadzamira Family' => ['19 Mpalume Road', 'Esther Kadzamira'],
            'Nkhoma Family' => ['7 Likangala Road', 'Gift Nkhoma'],
            'Kalua Family' => ['30 Mbeki Road', 'Ruth Kalua'],
        ];

        $households = [];

        foreach ($names as $name => [$address, $notes]) {
            $households[$name] = Household::updateOrCreate(
                ['name' => $name],
                ['address' => $address, 'city' => 'Zomba', 'phone' => '+265 999 200 '.mt_rand(100, 999), 'notes' => $notes]
            );
        }

        return $households;
    }

    protected function seedMembers(array $users, array $households): array
    {
        $definitions = [
            ['Grace', 'Banda', 'female', '1988-04-12', 'married', 'member', '2016-02-07', 'Banda Family', 'grace.banda@example.com', '+265 991 200 101', 'Primary school teacher', 'member'],
            ['Peter', 'Banda', 'male', '1985-11-23', 'married', 'member', '2016-02-07', 'Banda Family', 'peter.banda@example.com', '+265 991 200 102', 'Accountant', null],
            ['James', 'Mwale', 'male', '1972-06-05', 'married', 'member', '2005-01-09', 'Mwale Family', 'admin@zcfc.org', '+265 999 111 001', 'Senior Pastor', 'admin'],
            ['Ruth', 'Mwale', 'female', '1975-09-30', 'married', 'member', '2005-01-09', 'Mwale Family', 'ruth.mwale@example.com', '+265 991 200 104', 'Counsellor', null],
            ['Thoko', 'Phiri', 'female', '1983-03-18', 'married', 'member', '2012-05-13', 'Phiri Family', 'staff@zcfc.org', '+265 999 111 002', 'Church administrator', 'staff'],
            ['Daniel', 'Phiri', 'male', '1980-12-01', 'married', 'member', '2012-05-13', 'Phiri Family', 'daniel.phiri@example.com', '+265 991 200 106', 'Agronomist', null],
            ['Chikondi', 'Mbewe', 'male', '1990-08-21', 'married', 'member', '2015-07-19', 'Mbewe Family', 'leader@zcfc.org', '+265 999 111 003', 'Music teacher', 'leader'],
            ['Tamara', 'Mbewe', 'female', '1992-02-14', 'married', 'member', '2015-07-19', 'Mbewe Family', 'parent@zcfc.org', '+265 999 111 006', 'Nurse', 'parent'],
            ['Limbani', 'Chirwa', 'male', '1996-10-09', 'single', 'attendee', '2021-03-14', 'Chirwa Family', 'limbani.chirwa@example.com', '+265 991 200 109', 'Youth leader', null],
            ['Mercy', 'Chirwa', 'female', '1999-05-27', 'single', 'attendee', '2021-03-14', 'Chirwa Family', 'mercy.chirwa@example.com', '+265 991 200 110', 'Student', null],
            ['Joseph', 'Tembo', 'male', '1978-07-07', 'married', 'visitor', null, 'Tembo Family', 'joseph.tembo@example.com', '+265 991 200 111', 'Businessman', null],
            ['Esther', 'Kadzamira', 'female', '1987-01-25', 'single', 'attendee', '2023-08-20', 'Kadzamira Family', 'esther.kadzamira@example.com', '+265 991 200 112', 'Bank officer', null],
            ['Gift', 'Nkhoma', 'male', '1994-09-03', 'single', 'member', '2019-11-10', 'Nkhoma Family', 'gift.nkhoma@example.com', '+265 999 111 005', 'IT technician', 'volunteer'],
            ['Ruth', 'Kalua', 'female', '1965-02-19', 'widowed', 'member', '2008-04-06', 'Kalua Family', 'ruth.kalua@example.com', '+265 991 200 114', 'Retired nurse', null],
        ];

        $members = [];

        foreach ($definitions as [$first, $last, $gender, $dob, $marital, $status, $joined, $household, $email, $phone, $occupation, $userKey]) {
            $member = Member::updateOrCreate(
                ['first_name' => $first, 'last_name' => $last],
                [
                    'user_id' => $userKey ? $users[$userKey]->id : null,
                    'household_id' => $households[$household]->id,
                    'email' => $email,
                    'phone' => $phone,
                    'gender' => $gender,
                    'date_of_birth' => $dob,
                    'marital_status' => $marital,
                    'membership_status' => $status,
                    'joined_at' => $joined,
                    'baptized_at' => in_array($status, ['member'], true) ? Carbon::parse($joined)->addMonths(4) : null,
                    'is_first_time_visitor' => $status === 'visitor',
                    'address' => $households[$household]->address,
                    'city' => 'Zomba',
                    'occupation' => $occupation,
                    'emergency_contact_name' => $household === 'Banda Family' ? 'Peter Banda' : null,
                    'emergency_contact_phone' => $household === 'Banda Family' ? '+265 991 200 102' : null,
                ]
            );

            $members[$first.' '.$last] = $member;
        }

        return $members;
    }

    protected function seedFunds(): array
    {
        $definitions = [
            ['Tithes', 'TITHE', 'Regular tithes and first-fruits giving.'],
            ['Offerings', 'OFFERING', 'Sunday service and thanksgiving offerings.'],
            ['Building Fund', 'BUILDING', 'Towards the new sanctuary and facilities.'],
            ['Missions', 'MISSIONS', 'Local and international mission support.'],
            ['Youth Ministry', 'YOUTH', 'Youth camps, discipleship and activities.'],
            ['Benevolence', 'BENEVOLENCE', 'Support for widows, orphans and families in need.'],
        ];

        $funds = [];

        foreach ($definitions as [$name, $code, $description]) {
            $funds[$code] = Fund::updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'description' => $description, 'is_active' => true]
            );
        }

        return $funds;
    }

    protected function seedGiving(array $members, array $funds, User $admin): void
    {
        $incomes = [
            'Grace Banda' => 42000, 'Peter Banda' => 40000, 'James Mwale' => 52000,
            'Ruth Mwale' => 24000, 'Thoko Phiri' => 32000, 'Daniel Phiri' => 36000,
            'Chikondi Mbewe' => 28000, 'Tamara Mbewe' => 21000, 'Limbani Chirwa' => 11000,
            'Mercy Chirwa' => 8500, 'Esther Kadzamira' => 9000, 'Gift Nkhoma' => 9500,
            'Ruth Kalua' => 6500,
        ];

        $methods = ['cash', 'mobile_money', 'bank_transfer', 'online', 'check'];

        for ($i = 7; $i >= 0; $i--) {
            $month = now()->subMonthsNoOverflow($i);
            $maxDay = $i === 0 ? max(1, min(28, now()->day)) : 28;

            foreach ($incomes as $name => $tithe) {
                if (! isset($members[$name])) {
                    continue;
                }

                $member = $members[$name];
                $jitter = mt_rand(90, 112) / 100;

                Donation::create([
                    'member_id' => $member->id,
                    'household_id' => $member->household_id,
                    'fund_id' => $funds['TITHE']->id,
                    'amount' => round($tithe * $jitter / 100) * 100,
                    'method' => $methods[array_rand($methods)],
                    'reference' => 'TITHE-'.$month->format('Ym').'-'.$member->id,
                    'donated_at' => $month->copy()->day(mt_rand(2, $maxDay)),
                    'status' => 'completed',
                    'recorded_by' => $admin->id,
                ]);

                if (mt_rand(0, 100) > 35) {
                    Donation::create([
                        'member_id' => $member->id,
                        'household_id' => $member->household_id,
                        'fund_id' => $funds['OFFERING']->id,
                        'amount' => mt_rand(15, 90) * 100,
                        'method' => $methods[array_rand($methods)],
                        'donated_at' => $month->copy()->day(mt_rand(2, $maxDay)),
                        'status' => 'completed',
                        'recorded_by' => $admin->id,
                    ]);
                }

                if (mt_rand(0, 100) > 78) {
                    Donation::create([
                        'member_id' => $member->id,
                        'household_id' => $member->household_id,
                        'fund_id' => $funds['BUILDING']->id,
                        'amount' => mt_rand(20, 150) * 100,
                        'method' => 'bank_transfer',
                        'donated_at' => $month->copy()->day(mt_rand(2, $maxDay)),
                        'status' => 'completed',
                        'notes' => 'Sanctuary project pledge payment',
                        'recorded_by' => $admin->id,
                    ]);
                }
            }
        }

        // A couple of special-purpose gifts and one anonymous gift.
        Donation::create([
            'member_id' => $members['Gift Nkhoma']->id,
            'household_id' => $members['Gift Nkhoma']->household_id,
            'fund_id' => $funds['YOUTH']->id,
            'amount' => 75000,
            'method' => 'online',
            'reference' => 'ONLINE-YOUTH-'.now()->format('Ym'),
            'donated_at' => now()->subDays(12),
            'status' => 'completed',
            'notes' => 'Youth camp sponsorship',
            'recorded_by' => $admin->id,
        ]);

        Donation::create([
            'member_id' => null,
            'fund_id' => $funds['BENEVOLENCE']->id,
            'amount' => 120000,
            'method' => 'cash',
            'donated_at' => now()->subDays(20),
            'status' => 'completed',
            'is_anonymous' => true,
            'notes' => 'Anonymous gift for family support',
            'recorded_by' => $admin->id,
        ]);

        Donation::create([
            'member_id' => $members['Esther Kadzamira']->id,
            'household_id' => $members['Esther Kadzamira']->household_id,
            'fund_id' => $funds['MISSIONS']->id,
            'amount' => 45000,
            'method' => 'mobile_money',
            'reference' => 'MM-MISSIONS-8231',
            'donated_at' => now()->subDays(5),
            'status' => 'completed',
            'notes' => 'Mission trip support',
            'recorded_by' => $admin->id,
        ]);
    }

    protected function seedPledges(array $members, array $funds): void
    {
        $definitions = [
            ['Grace Banda', 'TITHE', 50000, 'monthly', now()->startOfYear()],
            ['James Mwale', 'BUILDING', 250000, 'quarterly', now()->startOfYear()],
            ['Chikondi Mbewe', 'YOUTH', 20000, 'monthly', now()->startOfYear()],
            ['Ruth Kalua', 'BUILDING', 100000, 'one_time', now()->subMonths(2)],
            ['Tamara Mbewe', 'MISSIONS', 15000, 'monthly', now()->startOfYear()],
        ];

        foreach ($definitions as [$name, $fundCode, $amount, $frequency, $start]) {
            Pledge::updateOrCreate(
                ['member_id' => $members[$name]->id, 'fund_id' => $funds[$fundCode]->id, 'amount' => $amount],
                [
                    'frequency' => $frequency,
                    'start_date' => $start,
                    'end_date' => $frequency === 'one_time' ? Carbon::parse($start)->addMonths(3) : null,
                    'notes' => 'Recorded by church office',
                ]
            );
        }
    }

    protected function seedCommunication(array $members, User $admin): void
    {
        $lists = [
            ['General Announcements', 'general', 'Weekly bulletin, service changes and church-wide news.', true],
            ['Prayer Chain', 'prayer', 'Urgent prayer requests and praise reports.', true],
            ['Youth Updates', 'youth', 'Youth ministry events, camps and small groups.', true],
            ['Building Fund Updates', 'building', 'Progress reports on the sanctuary project.', true],
            ['Volunteer Team', 'volunteers', 'Internal rota and serving updates for volunteers.', false],
        ];

        $models = [];

        foreach ($lists as [$name, $slug, $description, $public]) {
            $models[$slug] = CommunicationList::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => $description, 'is_public' => $public]
            );
        }

        $subscriptions = [
            'general' => ['Grace Banda', 'Peter Banda', 'James Mwale', 'Ruth Mwale', 'Thoko Phiri', 'Daniel Phiri', 'Chikondi Mbewe', 'Tamara Mbewe', 'Esther Kadzamira', 'Gift Nkhoma', 'Ruth Kalua'],
            'prayer' => ['Ruth Kalua', 'James Mwale', 'Thoko Phiri', 'Grace Banda', 'Esther Kadzamira'],
            'youth' => ['Limbani Chirwa', 'Mercy Chirwa', 'Gift Nkhoma', 'Chikondi Mbewe'],
            'building' => ['James Mwale', 'Thoko Phiri', 'Ruth Kalua', 'Peter Banda'],
            'volunteers' => ['Gift Nkhoma', 'Chikondi Mbewe', 'Grace Banda', 'Thoko Phiri', 'Tamara Mbewe'],
        ];

        foreach ($subscriptions as $slug => $names) {
            $ids = collect($names)->map(fn ($name) => $members[$name]->id)->all();
            $models[$slug]->members()->sync($ids);
        }

        $sent = Campaign::updateOrCreate(
            ['name' => 'December church bulletin'],
            [
                'channel' => 'email',
                'subject' => 'December at Zomba Calvary',
                'body' => "Dear church family,\n\nHere is our December bulletin: carol service on 24 December at 18:00, watchnight service on 31 December at 21:00, and the women's conference on the third Saturday. Please remember the building fund and the benevolence appeal.\n\nIn Christ,\nZomba Calvary Family Church",
                'communication_list_id' => $models['general']->id,
                'status' => 'sent',
                'sent_at' => now()->subDays(7),
                'recipients_count' => 11,
                'created_by' => $admin->id,
            ]
        );

        Campaign::updateOrCreate(
            ['name' => 'Building fund progress update'],
            [
                'channel' => 'email',
                'subject' => 'Sanctuary project: giving update',
                'body' => "We are grateful for every gift towards the sanctuary project. Work on the roof begins in January. Please continue to pray and give as the Lord enables.",
                'communication_list_id' => $models['building']->id,
                'status' => 'draft',
                'recipients_count' => 0,
                'created_by' => $admin->id,
            ]
        );

        Campaign::updateOrCreate(
            ['name' => 'Sunday service reminder SMS'],
            [
                'channel' => 'sms',
                'body' => 'Reminder: Sunday worship at 08:00 and 10:30. Children\'s check-in opens 30 minutes before each service. See you at Calvary!',
                'communication_list_id' => null,
                'status' => 'sent',
                'sent_at' => now()->subDays(2),
                'recipients_count' => 11,
                'created_by' => $admin->id,
            ]
        );

        Campaign::updateOrCreate(
            ['name' => 'Volunteer rota for Sunday'],
            [
                'channel' => 'sms',
                'body' => 'Hi team, your rota reminder for this Sunday is ready. Please check the portal and confirm your shift. Thank you for serving!',
                'communication_list_id' => $models['volunteers']->id,
                'status' => 'scheduled',
                'scheduled_at' => now()->addDays(3)->setTime(9, 0),
                'recipients_count' => 0,
                'created_by' => $admin->id,
            ]
        );

        $bulletin = Campaign::where('name', 'December church bulletin')->first();

        foreach (['Grace Banda', 'James Mwale', 'Thoko Phiri', 'Chikondi Mbewe'] as $name) {
            $member = $members[$name];

            MessageLog::updateOrCreate(
                ['campaign_id' => $bulletin->id, 'member_id' => $member->id],
                [
                    'channel' => 'email',
                    'recipient' => $member->email,
                    'subject' => $bulletin->subject,
                    'body' => $bulletin->body,
                    'status' => 'sent',
                    'sent_at' => $bulletin->sent_at,
                ]
            );
        }
    }

    protected function seedRooms(): array
    {
        $definitions = [
            ['Main Sanctuary', 500, ['sound_system', 'microphones', 'livestream', 'piano'], 'Main worship auditorium.'],
            ['Fellowship Hall', 150, ['projector', 'tables', 'chairs', 'microphones'], 'Multi-purpose hall for conferences and meals.'],
            ['Youth Hall', 80, ['projector', 'sound_system', 'tables'], 'Youth and small group venue.'],
            ['Children\'s Hall', 60, ['projector', 'tables'], 'Children\'s ministry rooms and check-in desk.'],
            ['Prayer Room', 20, ['chairs'], 'Quiet room for prayer and counselling.'],
            ['Board Room', 12, ['projector', 'tables'], 'Meetings and leadership sessions.'],
        ];

        $rooms = [];

        foreach ($definitions as [$name, $capacity, $resources, $notes]) {
            $rooms[$name] = Room::updateOrCreate(
                ['name' => $name],
                ['capacity' => $capacity, 'resources' => $resources, 'notes' => $notes, 'is_active' => true]
            );
        }

        return $rooms;
    }

    protected function seedEvents(array $rooms, array $members, User $admin): array
    {
        $events = [];
        $nextSunday = now()->next(Carbon::SUNDAY)->setTime(8, 0);

        for ($week = 0; $week < 6; $week++) {
            $sunday = $nextSunday->copy()->addWeeks($week);

            $events['service-08-'.$week] = Event::updateOrCreate(
                ['slug' => 'sunday-worship-08-'.$sunday->format('Y-m-d')],
                [
                    'title' => 'Sunday Worship (08:00)',
                    'description' => 'First morning service with praise, preaching and children\'s ministry.',
                    'category' => 'service',
                    'starts_at' => $sunday->copy(),
                    'ends_at' => $sunday->copy()->setTime(9, 30),
                    'location' => 'Main Sanctuary',
                    'room_id' => $rooms['Main Sanctuary']->id,
                    'is_public' => true,
                    'requires_rsvp' => false,
                    'fee' => 0,
                    'created_by' => $admin->id,
                ]
            );

            $events['service-1030-'.$week] = Event::updateOrCreate(
                ['slug' => 'sunday-worship-1030-'.$sunday->format('Y-m-d')],
                [
                    'title' => 'Sunday Worship (10:30)',
                    'description' => 'Second morning service with children\'s church and youth fellowship.',
                    'category' => 'service',
                    'starts_at' => $sunday->copy()->setTime(10, 30),
                    'ends_at' => $sunday->copy()->setTime(12, 0),
                    'location' => 'Main Sanctuary',
                    'room_id' => $rooms['Main Sanctuary']->id,
                    'is_public' => true,
                    'requires_rsvp' => false,
                    'fee' => 0,
                    'created_by' => $admin->id,
                ]
            );
        }

        $nextWednesday = now()->next(Carbon::WEDNESDAY)->setTime(17, 30);

        for ($week = 0; $week < 6; $week++) {
            $wednesday = $nextWednesday->copy()->addWeeks($week);

            $events['prayer-'.$week] = Event::updateOrCreate(
                ['slug' => 'midweek-prayer-'.$wednesday->format('Y-m-d')],
                [
                    'title' => 'Midweek Prayer Meeting',
                    'description' => 'An hour of intercession for the church, community and nation.',
                    'category' => 'service',
                    'starts_at' => $wednesday->copy(),
                    'ends_at' => $wednesday->copy()->setTime(18, 45),
                    'location' => 'Prayer Room',
                    'room_id' => $rooms['Prayer Room']->id,
                    'is_public' => true,
                    'requires_rsvp' => false,
                    'fee' => 0,
                    'created_by' => $admin->id,
                ]
            );
        }

        $nextFriday = now()->next(Carbon::FRIDAY)->setTime(16, 0);

        for ($week = 0; $week < 4; $week++) {
            $friday = $nextFriday->copy()->addWeeks($week);

            $events['youth-'.$week] = Event::updateOrCreate(
                ['slug' => 'youth-fellowship-'.$friday->format('Y-m-d')],
                [
                    'title' => 'Youth Fellowship',
                    'description' => 'Games, worship and Bible discussion for teens and young adults.',
                    'category' => 'youth',
                    'starts_at' => $friday->copy(),
                    'ends_at' => $friday->copy()->setTime(18, 30),
                    'location' => 'Youth Hall',
                    'room_id' => $rooms['Youth Hall']->id,
                    'is_public' => true,
                    'requires_rsvp' => false,
                    'fee' => 0,
                    'created_by' => $admin->id,
                ]
            );
        }

        $conference = now()->addWeeks(3)->next(Carbon::SATURDAY)->setTime(9, 0);

        $events['women'] = Event::updateOrCreate(
            ['slug' => 'womens-conference'],
            [
                'title' => 'Women\'s Conference: Daughters of Grace',
                'description' => 'A full day of worship, teaching and fellowship for women of all ages. Includes lunch and materials.',
                'category' => 'special',
                'starts_at' => $conference->copy(),
                'ends_at' => $conference->copy()->setTime(15, 0),
                'location' => 'Fellowship Hall',
                'room_id' => $rooms['Fellowship Hall']->id,
                'is_public' => true,
                'requires_rsvp' => true,
                'fee' => 5000,
                'capacity' => 200,
                'created_by' => $admin->id,
            ]
        );

        $retreat = now()->addWeeks(5)->next(Carbon::SATURDAY)->setTime(7, 0);

        $events['men'] = Event::updateOrCreate(
            ['slug' => 'mens-retreat'],
            [
                'title' => 'Men\'s Retreat: Stand Strong',
                'description' => 'A day retreat with teaching, sport and lunch. Transport from the church at 06:30.',
                'category' => 'special',
                'starts_at' => $retreat->copy(),
                'ends_at' => $retreat->copy()->setTime(17, 0),
                'location' => 'Youth Hall and grounds',
                'room_id' => $rooms['Youth Hall']->id,
                'is_public' => true,
                'requires_rsvp' => true,
                'fee' => 15000,
                'capacity' => 80,
                'created_by' => $admin->id,
            ]
        );

        $events['carols'] = Event::updateOrCreate(
            ['slug' => 'christmas-carol-service'],
            [
                'title' => 'Christmas Carol Service',
                'description' => 'An evening of carols, Scripture readings and candlelight. Everyone is welcome.',
                'category' => 'special',
                'starts_at' => now()->setDate(now()->year, 12, 24)->setTime(18, 0),
                'ends_at' => now()->setDate(now()->year, 12, 24)->setTime(20, 0),
                'location' => 'Main Sanctuary',
                'room_id' => $rooms['Main Sanctuary']->id,
                'is_public' => true,
                'requires_rsvp' => false,
                'fee' => 0,
                'created_by' => $admin->id,
            ]
        );

        $events['watchnight'] = Event::updateOrCreate(
            ['slug' => 'watchnight-service'],
            [
                'title' => 'Watchnight Service',
                'description' => 'Close the year in prayer and worship, and welcome the new year together.',
                'category' => 'service',
                'starts_at' => now()->setDate(now()->year, 12, 31)->setTime(21, 0),
                'ends_at' => now()->setDate(now()->year + 1, 1, 1)->setTime(0, 30),
                'location' => 'Main Sanctuary',
                'room_id' => $rooms['Main Sanctuary']->id,
                'is_public' => true,
                'requires_rsvp' => false,
                'fee' => 0,
                'created_by' => $admin->id,
            ]
        );

        $events['harvest'] = Event::updateOrCreate(
            ['slug' => 'harvest-thanksgiving'],
            [
                'title' => 'Harvest Thanksgiving',
                'description' => 'A service of thanksgiving for God\'s provision, with a shared meal after worship.',
                'category' => 'special',
                'starts_at' => now()->subMonths(2)->next(Carbon::SUNDAY)->setTime(10, 30),
                'ends_at' => now()->subMonths(2)->next(Carbon::SUNDAY)->setTime(13, 0),
                'location' => 'Main Sanctuary',
                'room_id' => $rooms['Main Sanctuary']->id,
                'is_public' => true,
                'requires_rsvp' => false,
                'fee' => 0,
                'created_by' => $admin->id,
            ]
        );

        EventRsvp::updateOrCreate(
            ['event_id' => $events['women']->id, 'member_id' => $members['Grace Banda']->id],
            ['guests' => 1, 'status' => 'confirmed', 'amount_paid' => 10000, 'payment_reference' => 'PAY-WOMEN-1001']
        );

        EventRsvp::updateOrCreate(
            ['event_id' => $events['women']->id, 'member_id' => $members['Esther Kadzamira']->id],
            ['guests' => 0, 'status' => 'confirmed', 'amount_paid' => 5000, 'payment_reference' => 'PAY-WOMEN-1002']
        );

        EventRsvp::updateOrCreate(
            ['event_id' => $events['men']->id, 'member_id' => $members['Chikondi Mbewe']->id],
            ['guests' => 0, 'status' => 'confirmed', 'amount_paid' => 15000, 'payment_reference' => 'PAY-MEN-2001']
        );

        EventRsvp::updateOrCreate(
            ['event_id' => $events['men']->id, 'member_id' => $members['Gift Nkhoma']->id],
            ['guests' => 0, 'status' => 'pending', 'amount_paid' => 0]
        );

        return $events;
    }

    protected function seedBookings(array $rooms, array $events, User $admin): void
    {
        $bookings = [
            ['Sunday first service', $rooms['Main Sanctuary'], null, 0, 6, 30, 9, 45],
            ['Sunday second service', $rooms['Main Sanctuary'], null, 0, 10, 15, 12, 15],
            ['Children\'s church', $rooms['Children\'s Hall'], null, 0, 7, 30, 12, 15],
            ['Choir rehearsal', $rooms['Main Sanctuary'], null, 2, 17, 0, 19, 0],
        ];

        foreach ($bookings as [$title, $room, $event, $weekOffset, $startHour, $startMinute, $endHour, $endMinute]) {
            $date = now()->next(Carbon::SUNDAY)->addWeeks($weekOffset);

            if ($title === 'Choir rehearsal') {
                $date = now()->next(Carbon::WEDNESDAY)->setTime(17, 0);
            }

            RoomBooking::updateOrCreate(
                ['room_id' => $room->id, 'title' => $title, 'starts_at' => $date->copy()->setTime($startHour, $startMinute)],
                [
                    'event_id' => $event?->id,
                    'booked_by' => $admin->id,
                    'ends_at' => $date->copy()->setTime($endHour, $endMinute),
                    'status' => 'confirmed',
                ]
            );
        }

        RoomBooking::updateOrCreate(
            ['room_id' => $rooms['Fellowship Hall']->id, 'title' => 'Women\'s Conference set-up', 'starts_at' => $events['women']->starts_at->copy()->subDay()->setTime(14, 0)],
            [
                'event_id' => $events['women']->id,
                'booked_by' => $admin->id,
                'ends_at' => $events['women']->starts_at->copy()->subDay()->setTime(18, 0),
                'status' => 'confirmed',
            ]
        );

        RoomBooking::updateOrCreate(
            ['room_id' => $rooms['Fellowship Hall']->id, 'title' => 'Women\'s Conference', 'starts_at' => $events['women']->starts_at->copy()],
            [
                'event_id' => $events['women']->id,
                'booked_by' => $admin->id,
                'ends_at' => $events['women']->ends_at->copy(),
                'status' => 'confirmed',
            ]
        );

        RoomBooking::updateOrCreate(
            ['room_id' => $rooms['Youth Hall']->id, 'title' => 'Men\'s Retreat', 'starts_at' => $events['men']->starts_at->copy()],
            [
                'event_id' => $events['men']->id,
                'booked_by' => $admin->id,
                'ends_at' => $events['men']->ends_at->copy(),
                'status' => 'confirmed',
            ]
        );
    }

    protected function seedMinistries(array $members): array
    {
        $definitions = [
            ['Worship & Music', 'Chikondi Mbewe', 'Sunday', '14:00', 'Choir, band and worship leading.', ['Chikondi Mbewe', 'Grace Banda', 'Mercy Chirwa', 'Gift Nkhoma']],
            ['Ushering & Welcome', 'Thoko Phiri', 'Sunday', '07:00', 'Welcoming members and visitors, offering and seating.', ['Thoko Phiri', 'Daniel Phiri', 'Esther Kadzamira']],
            ['Children\'s Ministry', 'Grace Banda', 'Sunday', '07:30', 'Sunday school, children\'s church and secure check-in.', ['Grace Banda', 'Tamara Mbewe', 'Mercy Chirwa']],
            ['Media & Sound', 'Gift Nkhoma', 'Sunday', '07:00', 'Sound desk, projection, livestream and recordings.', ['Gift Nkhoma', 'Limbani Chirwa']],
            ['Intercession', 'Ruth Kalua', 'Wednesday', '16:30', 'Prayer, intercession and pastoral care follow-up.', ['Ruth Kalua', 'James Mwale', 'Esther Kadzamira']],
            ['Youth Ministry', 'Limbani Chirwa', 'Friday', '16:00', 'Youth fellowship, mentoring and events.', ['Limbani Chirwa', 'Mercy Chirwa', 'Gift Nkhoma']],
            ['Hospitality', 'Tamara Mbewe', 'Sunday', '08:00', 'Tea, meals and caring for guests.', ['Tamara Mbewe', 'Ruth Kalua', 'Thoko Phiri']],
        ];

        $ministries = [];

        foreach ($definitions as [$name, $leader, $day, $time, $description, $team]) {
            $ministry = Ministry::updateOrCreate(
                ['name' => $name],
                [
                    'description' => $description,
                    'leader_id' => $members[$leader]->id,
                    'meeting_day' => $day,
                    'meeting_time' => $time,
                    'is_active' => true,
                ]
            );

            $ids = collect($team)->map(fn ($member) => $members[$member]->id)->all();
            $ministry->members()->sync($ids);

            $ministries[$name] = $ministry;
        }

        return $ministries;
    }

    protected function seedShifts(array $ministries, array $members): void
    {
        $nextSunday = now()->next(Carbon::SUNDAY);
        $lastSunday = now()->previous(Carbon::SUNDAY);

        $definitions = [
            ['Worship team — morning services', 'Worship & Music', $nextSunday->copy()->setTime(6, 30), $nextSunday->copy()->setTime(12, 15), 4, 'Main Sanctuary'],
            ['Children\'s check-in team', 'Children\'s Ministry', $nextSunday->copy()->setTime(7, 30), $nextSunday->copy()->setTime(12, 15), 3, 'Children\'s Hall'],
            ['Sound and livestream', 'Media & Sound', $nextSunday->copy()->setTime(7, 0), $nextSunday->copy()->setTime(12, 15), 2, 'Sound desk'],
            ['Welcome team', 'Ushering & Welcome', $nextSunday->copy()->setTime(7, 0), $nextSunday->copy()->setTime(12, 15), 3, 'Main entrance'],
            ['Youth fellowship leaders', 'Youth Ministry', now()->next(Carbon::FRIDAY)->setTime(15, 30), now()->next(Carbon::FRIDAY)->setTime(18, 30), 3, 'Youth Hall'],
        ];

        $assignments = [
            'Worship team — morning services' => [
                ['Chikondi Mbewe', 'accepted', null],
                ['Grace Banda', 'pending', null],
                ['Mercy Chirwa', 'accepted', null],
                ['Gift Nkhoma', 'pending', null],
            ],
            'Children\'s check-in team' => [
                ['Grace Banda', 'accepted', null],
                ['Tamara Mbewe', 'pending', null],
                ['Mercy Chirwa', 'pending', null],
            ],
            'Sound and livestream' => [
                ['Gift Nkhoma', 'accepted', null],
                ['Limbani Chirwa', 'accepted', null],
            ],
            'Welcome team' => [
                ['Thoko Phiri', 'accepted', null],
                ['Daniel Phiri', 'pending', null],
                ['Esther Kadzamira', 'pending', null],
            ],
            'Youth fellowship leaders' => [
                ['Limbani Chirwa', 'accepted', null],
                ['Gift Nkhoma', 'pending', null],
                ['Mercy Chirwa', 'pending', null],
            ],
        ];

        foreach ($definitions as [$title, $ministry, $start, $end, $slots, $location]) {
            $shift = VolunteerShift::updateOrCreate(
                ['title' => $title, 'starts_at' => $start],
                [
                    'ministry_id' => $ministries[$ministry]->id,
                    'ends_at' => $end,
                    'slots' => $slots,
                    'location' => $location,
                    'status' => 'open',
                    'notes' => 'Please arrive 15 minutes early and sign in at the welcome desk.',
                ]
            );

            foreach ($assignments[$title] as [$name, $status, $hours]) {
                ShiftAssignment::updateOrCreate(
                    ['volunteer_shift_id' => $shift->id, 'member_id' => $members[$name]->id],
                    [
                        'status' => $status,
                        'responded_at' => $status === 'pending' ? null : now()->subDays(2),
                        'reminder_sent_at' => null,
                        'hours_logged' => $hours,
                    ]
                );
            }
        }

        $pastDefinitions = [
            ['Worship team — last Sunday', 'Worship & Music', $lastSunday->copy()->setTime(6, 30), $lastSunday->copy()->setTime(12, 15), 3.5, 'Main Sanctuary', ['Chikondi Mbewe', 'Grace Banda', 'Mercy Chirwa']],
            ['Sound desk — last Sunday', 'Media & Sound', $lastSunday->copy()->setTime(7, 0), $lastSunday->copy()->setTime(12, 15), 4.0, 'Sound desk', ['Gift Nkhoma', 'Limbani Chirwa']],
            ['Welcome team — last Sunday', 'Ushering & Welcome', $lastSunday->copy()->setTime(7, 0), $lastSunday->copy()->setTime(12, 15), 4.5, 'Main entrance', ['Thoko Phiri', 'Esther Kadzamira']],
        ];

        foreach ($pastDefinitions as [$title, $ministry, $start, $end, $hours, $location, $team]) {
            $shift = VolunteerShift::updateOrCreate(
                ['title' => $title, 'starts_at' => $start],
                [
                    'ministry_id' => $ministries[$ministry]->id,
                    'ends_at' => $end,
                    'slots' => count($team),
                    'location' => $location,
                    'status' => 'filled',
                ]
            );

            foreach ($team as $name) {
                ShiftAssignment::updateOrCreate(
                    ['volunteer_shift_id' => $shift->id, 'member_id' => $members[$name]->id],
                    [
                        'status' => 'accepted',
                        'responded_at' => $start->copy()->subDays(3),
                        'reminder_sent_at' => $start->copy()->subDay(),
                        'hours_logged' => $hours,
                    ]
                );
            }
        }
    }

    protected function seedChildren(array $members): array
    {
        $definitions = [
            ['Chisomo', 'Banda', 'Grace Banda', '2016-05-10', 'female', 'Peanuts', 'Primary', 'Carries an adrenaline auto-injector in her bag.'],
            ['Takondwa', 'Banda', 'Grace Banda', '2019-11-02', 'male', null, 'Beginners', null],
            ['Thandiwe', 'Mbewe', 'Tamara Mbewe', '2018-03-15', 'female', 'Lactose intolerance', 'Beginners', null],
            ['Kondwani', 'Mbewe', 'Tamara Mbewe', '2021-06-28', 'male', null, 'Nursery', null],
        ];

        $children = [];

        foreach ($definitions as [$first, $last, $parent, $dob, $gender, $allergies, $class, $notes]) {
            $children[$first] = Child::updateOrCreate(
                ['first_name' => $first, 'last_name' => $last, 'member_id' => $members[$parent]->id],
                [
                    'date_of_birth' => $dob,
                    'gender' => $gender,
                    'allergies' => $allergies,
                    'medical_notes' => $notes,
                    'class_group' => $class,
                    'photo_consent' => true,
                    'is_active' => true,
                ]
            );
        }

        return $children;
    }

    protected function seedCheckIns(array $children, array $users): void
    {
        $lastSunday = now()->previous(Carbon::SUNDAY);

        foreach ($children as $child) {
            CheckIn::updateOrCreate(
                ['child_id' => $child->id, 'service_date' => $lastSunday->toDateString()],
                [
                    'checked_in_at' => $lastSunday->copy()->setTime(7, 45),
                    'checked_out_at' => $lastSunday->copy()->setTime(12, 10),
                    'checked_in_by' => $users['staff']->id,
                    'checked_out_by' => $users['staff']->id,
                    'security_code' => strtoupper(Str::random(6)),
                    'badge_printed' => true,
                ]
            );
        }

        CheckIn::updateOrCreate(
            ['child_id' => $children['Chisomo']->id, 'service_date' => today()->toDateString()],
            [
                'checked_in_at' => today()->setTime(7, 40),
                'checked_out_at' => null,
                'checked_in_by' => $users['staff']->id,
                'security_code' => 'GK7P2M',
                'badge_printed' => true,
            ]
        );

        CheckIn::updateOrCreate(
            ['child_id' => $children['Thandiwe']->id, 'service_date' => today()->toDateString()],
            [
                'checked_in_at' => today()->setTime(7, 52),
                'checked_out_at' => today()->setTime(10, 10),
                'checked_in_by' => $users['staff']->id,
                'checked_out_by' => $users['staff']->id,
                'security_code' => 'BT4Q9Z',
                'badge_printed' => true,
            ]
        );
    }
}

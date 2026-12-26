<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    // ================= CHANGE THESE =================
    private int $adminCount    = 3;      // how many admins
    private int $userCount     = 50;     // how many customers (50, 300, 500 ...)
    private int $bookingCount  = 120;    // how many random bookings
    private int $pastDays      = 14;     // days of past flights (for Completed bookings)
    private int $futureDays    = 45;     // days of upcoming flights
    private string $adminPassword = 'Admin@12345';
    private string $userPassword  = 'password';
    // =================================================

    private Carbon $now;

    private array $firstNames = [
        'Chinedu', 'Aisha', 'Tunde', 'Ngozi', 'Ibrahim', 'Fatima', 'Emeka', 'Zainab', 'Segun', 'Amina',
        'Chioma', 'Yusuf', 'Bola', 'Hauwa', 'Obinna', 'Kemi', 'Musa', 'Blessing', 'Abdullahi', 'Funke',
        'Ifeanyi', 'Halima', 'Daniel', 'Grace', 'Samuel', 'Maryam', 'David', 'Esther',
    ];

    private array $lastNames = [
        'Okafor', 'Bello', 'Adeyemi', 'Ibrahim', 'Eze', 'Abubakar', 'Balogun', 'Nwosu', 'Danjuma', 'Olawale',
        'Mohammed', 'Okonkwo', 'Suleiman', 'Afolabi', 'Yakubu', 'Chukwu', 'Lawal', 'Garba', 'Ogunleye', 'Musa',
        'Igwe', 'Umar', 'Salami', 'Aliyu',
    ];

    private array $cities = [
        'Lagos', 'Abuja', 'Kano', 'Ibadan', 'Port Harcourt', 'Kaduna', 'Katsina', 'Jos', 'Enugu', 'Benin City',
    ];

    private array $cancelReasons = [
        'Change of plans', 'Found a better price', 'Personal emergency', 'Visa not approved', 'Schedule conflict',
    ];

    private array $airlineAmenities = [
        'EK' => ['seating', 'meals', 'wifi', 'entertainment', 'baggage'],
        'BA' => ['seating', 'meals', 'wifi', 'baggage'],
        'AF' => ['seating', 'meals', 'entertainment', 'baggage'],
    ];

    // out_time = local time at origin, back_time = local time at the destination (return leg)
    private array $routes = [
        ['from' => 'LOS', 'to' => 'DXB', 'airline' => 'EK', 'out_no' => 'EK783',  'out_time' => '01:20', 'back_no' => 'EK784',  'back_time' => '03:35', 'minutes' => 445, 'economy' => 540,  'business' => 1450, 'taxes' => 80,  'aircraft' => 'Boeing 777-300ER', 'rows' => 30, 'biz_rows' => 4],
        ['from' => 'LOS', 'to' => 'LHR', 'airline' => 'BA', 'out_no' => 'BA75',   'out_time' => '22:30', 'back_no' => 'BA74',   'back_time' => '20:15', 'minutes' => 390, 'economy' => 620,  'business' => 1900, 'taxes' => 110, 'aircraft' => 'Boeing 787-9',      'rows' => 30, 'biz_rows' => 4],
        ['from' => 'LOS', 'to' => 'CDG', 'airline' => 'AF', 'out_no' => 'AF149',  'out_time' => '23:55', 'back_no' => 'AF148',  'back_time' => '13:10', 'minutes' => 375, 'economy' => 590,  'business' => 1750, 'taxes' => 95,  'aircraft' => 'Airbus A330-200',   'rows' => 28, 'biz_rows' => 4],
        ['from' => 'DXB', 'to' => 'JFK', 'airline' => 'EK', 'out_no' => 'EK201',  'out_time' => '08:45', 'back_no' => 'EK202',  'back_time' => '23:30', 'minutes' => 840, 'economy' => 980,  'business' => 3200, 'taxes' => 130, 'aircraft' => 'Airbus A380-800',   'rows' => 35, 'biz_rows' => 6],
        ['from' => 'DXB', 'to' => 'LHR', 'airline' => 'EK', 'out_no' => 'EK1',    'out_time' => '07:30', 'back_no' => 'EK2',    'back_time' => '14:15', 'minutes' => 450, 'economy' => 720,  'business' => 2400, 'taxes' => 115, 'aircraft' => 'Airbus A380-800',   'rows' => 35, 'biz_rows' => 6],
        ['from' => 'JFK', 'to' => 'LHR', 'airline' => 'BA', 'out_no' => 'BA112',  'out_time' => '19:00', 'back_no' => 'BA113',  'back_time' => '09:20', 'minutes' => 450, 'economy' => 430,  'business' => 1170, 'taxes' => 80,  'aircraft' => 'Boeing 777-200',    'rows' => 30, 'biz_rows' => 4],
        ['from' => 'JFK', 'to' => 'CDG', 'airline' => 'AF', 'out_no' => 'AF007',  'out_time' => '18:05', 'back_no' => 'AF008',  'back_time' => '11:35', 'minutes' => 450, 'economy' => 450,  'business' => 1650, 'taxes' => 90,  'aircraft' => 'Airbus A350-900',   'rows' => 30, 'biz_rows' => 4],
        ['from' => 'LHR', 'to' => 'CDG', 'airline' => 'BA', 'out_no' => 'BA304',  'out_time' => '09:10', 'back_no' => 'BA305',  'back_time' => '18:40', 'minutes' => 80,  'economy' => 120,  'business' => 380,  'taxes' => 35,  'aircraft' => 'Airbus A320',       'rows' => 24, 'biz_rows' => 3],
        ['from' => 'CDG', 'to' => 'BER', 'airline' => 'AF', 'out_no' => 'AF1734', 'out_time' => '07:15', 'back_no' => 'AF1735', 'back_time' => '19:30', 'minutes' => 105, 'economy' => 340,  'business' => 760,  'taxes' => 80,  'aircraft' => 'Airbus A320',       'rows' => 24, 'biz_rows' => 3],
        ['from' => 'LHR', 'to' => 'BER', 'airline' => 'BA', 'out_no' => 'BA986',  'out_time' => '06:45', 'back_no' => 'BA987',  'back_time' => '17:20', 'minutes' => 115, 'economy' => 160,  'business' => 450,  'taxes' => 40,  'aircraft' => 'Airbus A320',       'rows' => 24, 'biz_rows' => 3],
    ];

    public function run(): void
    {
        if (DB::table('airports')->exists()) {
            $this->command->warn('Database already has data. Run: php artisan migrate:fresh --seed');
            return;
        }

        $this->now = Carbon::now('UTC');

        DB::transaction(function () {
            $this->seedAirports();
            $this->seedAirlines();
            $this->seedUsers();
            $this->seedFlights();
            $this->seedBookings();
            $this->seedNotifications();
        });

        $this->command->info('Seeded: '
            . DB::table('users')->count() . ' users, '
            . DB::table('airports')->count() . ' airports, '
            . DB::table('airlines')->count() . ' airlines, '
            . DB::table('flights')->count() . ' flights, '
            . DB::table('bookings')->count() . ' bookings, '
            . DB::table('passengers')->count() . ' passengers, '
            . DB::table('payments')->count() . ' payments.');
    }

    // ------------------------------------------------------------------ AIRPORTS
    private function seedAirports(): void
    {
        $stamp = $this->stamp($this->now);
        $rows = [];

        foreach ([
            ['LOS', 'Murtala Muhammed Intl.', 'Lagos',    'Nigeria',        'Africa/Lagos',     6.5774000,   3.3212000, 'images/airports/lagos.png'],
            ['DXB', 'Dubai Intl.',            'Dubai',    'United Arab Emirates', 'Asia/Dubai', 25.2532000,  55.3657000, 'images/airports/dubai.png'],
            ['JFK', 'John F. Kennedy Intl.',  'New York', 'United States',  'America/New_York', 40.6413000, -73.7781000, 'images/airports/new-york.png'],
            ['LHR', 'Heathrow',               'London',   'United Kingdom', 'Europe/London',    51.4700000,  -0.4543000, 'images/airports/london.png'],
            ['CDG', 'Charles de Gaulle',      'Paris',    'France',         'Europe/Paris',     49.0097000,   2.5479000, 'images/airports/paris.png'],
            ['BER', 'Berlin Brandenburg',     'Berlin',   'Germany',        'Europe/Berlin',    52.3667000,  13.5033000, 'images/airports/berlin.png'],
        ] as [$code, $name, $city, $country, $tz, $lat, $lng, $image]) {
            $rows[] = [
                'code' => $code, 'name' => $name, 'city' => $city, 'country' => $country,
                'timezone' => $tz, 'latitude' => $lat, 'longitude' => $lng, 'image' => $image,
                'created_at' => $stamp, 'updated_at' => $stamp,
            ];
        }

        DB::table('airports')->insert($rows);
    }

    // ------------------------------------------------------------------ AIRLINES
    private function seedAirlines(): void
    {
        $stamp = $this->stamp($this->now);

        DB::table('airlines')->insert([
            ['code' => 'EK', 'name' => 'Emirates Airlines', 'logo' => 'images/airlines/aero-nova.png',         'tagline' => 'Fly Better',           'is_verified' => true, 'created_at' => $stamp, 'updated_at' => $stamp],
            ['code' => 'BA', 'name' => 'British Airways',   'logo' => 'images/airlines/horizon-jet.png',  'tagline' => 'To Fly. To Serve.',    'is_verified' => true, 'created_at' => $stamp, 'updated_at' => $stamp],
            ['code' => 'AF', 'name' => 'Air France',        'logo' => 'images/airlines/skyline-air.png',       'tagline' => 'France is in the air.', 'is_verified' => true, 'created_at' => $stamp, 'updated_at' => $stamp],
        ]);
    }

    // ------------------------------------------------------------------ USERS
    private function seedUsers(): void
    {
        $adminHash = Hash::make($this->adminPassword);   // hashed once, reused (fast)
        $userHash  = Hash::make($this->userPassword);
        $rows = [];

        for ($i = 1; $i <= $this->adminCount; $i++) {
            $rows[] = $this->userRow(
                $this->pick($this->firstNames), $this->pick($this->lastNames),
                "admin{$i}@example.com", 'admin', $adminHash, 'standard', 0
            );
        }

        // demo customer, matches your Dashboard screen
        if ($this->userCount >= 1) {
            $demo = $this->userRow('Usman', 'Adams', 'usmanadams551@gmail.com', 'customer', $userHash, 'premium', 1240.00);
            $demo['phone']  = '08123456789';
            $demo['gender'] = 'male';
            $rows[] = $demo;
        }

        for ($i = 2; $i <= $this->userCount; $i++) {
            $first = $this->pick($this->firstNames);
            $last  = $this->pick($this->lastNames);
            $rows[] = $this->userRow(
                $first, $last,
                Str::slug("{$first} {$last}", '.') . "{$i}@example.com",
                'customer', $userHash,
                mt_rand(1, 100) <= 20 ? 'premium' : 'standard',
                mt_rand(0, 200000) / 100          // 0.00 to 2000.00 USD
            );
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('users')->insert($chunk);
        }
    }

    private function userRow(string $first, string $last, string $email, string $role, string $hash, string $tier, float $wallet): array
    {
        $created = $this->now->copy()->subDays(mt_rand(1, 365))->subMinutes(mt_rand(0, 1439));

        return [
            'first_name' => $first,
            'last_name' => $last,
            'email' => $email,
            'phone' => $this->phone(),
            'password' => $hash,
            'role' => $role,
            'membership_tier' => $tier,
            'wallet_balance' => $wallet,
            'avatar' => null,
            'date_of_birth' => $this->now->copy()->subYears(mt_rand(20, 60))->subDays(mt_rand(0, 364))->format('Y-m-d'),
            'gender' => $this->pick(['male', 'female']),
            'nationality' => 'Nigerian',
            'address' => mt_rand(1, 99) . ' ' . $this->pick($this->lastNames) . ' Street',
            'city' => $this->pick($this->cities),
            'country' => 'Nigeria',
            'email_verified_at' => $this->stamp($created),
            'remember_token' => Str::random(10),
            'created_at' => $this->stamp($created),
            'updated_at' => $this->stamp($created),
            'passport_number' => 'A12345678',
            'passport_expiry' => '2030-12-31',
            'nin' => \Illuminate\Support\Facades\Crypt::encryptString('12345678901'),
            'emergency_contact_name' => 'Jane Doe',
            'emergency_contact_phone' => '+234 701 234 5678',
            'email_alerts' => true,
        ];
    }

    // ------------------------------------------------------------------ FLIGHTS
    private function seedFlights(): void
    {
        $airports = DB::table('airports')->pluck('id', 'code');
        $zones    = DB::table('airports')->pluck('timezone', 'code');
        $airlines = DB::table('airlines')->pluck('id', 'code');

        $base  = $this->now->copy()->startOfDay();
        $stamp = $this->stamp($this->now);
        $rows  = [];

        foreach ($this->routes as $r) {
            $legs = [
                [$r['from'], $r['to'],   $r['out_no'],  $r['out_time']],
                [$r['to'],   $r['from'], $r['back_no'], $r['back_time']],
            ];

            for ($d = -$this->pastDays; $d <= $this->futureDays; $d++) {
                $date = $base->copy()->addDays($d)->format('Y-m-d');

                foreach ($legs as [$from, $to, $number, $time]) {
                    // the time is local at the departure airport, we store UTC
                    $dep = Carbon::createFromFormat('Y-m-d H:i', "{$date} {$time}", $zones[$from])->utc();
                    $arr = $dep->copy()->addMinutes($r['minutes']);

                    $delay = 0;
                    if ($arr->lt($this->now)) {
                        $status = 'arrived';
                    } elseif ($dep->lt($this->now)) {
                        $status = 'departed';
                    } elseif (mt_rand(1, 100) <= 6) {
                        $status = 'delayed';
                        $delay = mt_rand(2, 12) * 15;     // 30 to 180 minutes
                    } elseif ($dep->lt($this->now->copy()->addDay())) {
                        $status = 'on_time';
                    } else {
                        $status = 'scheduled';
                    }

                    $rows[] = [
                        'airline_id' => $airlines[$r['airline']],
                        'origin_airport_id' => $airports[$from],
                        'destination_airport_id' => $airports[$to],
                        'flight_number' => $number,
                        'departure_at' => $this->stamp($dep),
                        'arrival_at' => $this->stamp($arr),
                        'stops' => 0,
                        'baggage_kg' => $r['minutes'] > 240 ? 30 : 23,
                        'terminal' => (string) mt_rand(1, 3),
                        'arrival_terminal' => (string) mt_rand(1, 3),
                        'gate' => chr(mt_rand(65, 70)) . mt_rand(1, 40),
                        'boarding_at' => $this->stamp($dep->copy()->subMinutes(45)),
                        'status' => $status,
                        'delay_minutes' => $delay,
                        'aircraft_model' => $r['aircraft'],
                        'seat_rows' => $r['rows'],
                        'seat_columns' => 'ABC DEF',
                        'business_rows' => $r['biz_rows'],
                        'economy_price' => $r['economy'],
                        'business_price' => $r['business'],
                        'taxes_fees' => $r['taxes'],
                        'amenities' => json_encode($this->airlineAmenities[$r['airline']]),
                        'is_active' => true,
                        'created_at' => $stamp,
                        'updated_at' => $stamp,
                    ];
                }
            }
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('flights')->insert($chunk);
        }
    }

    // ------------------------------------------------------------------ BOOKINGS + PASSENGERS + PAYMENTS
    private function seedBookings(): void
    {
        $customers = DB::table('users')->where('role', 'customer')->get()->keyBy('id');
        if ($customers->isEmpty()) {
            return;
        }

        $customerIds = $customers->keys()->all();
        $demoId  = DB::table('users')->where('email', 'usman.adams@example.com')->value('id');
        $flights = DB::table('flights')->get();
        $past    = $flights->filter(fn ($f) => Carbon::parse($f->arrival_at, 'UTC')->lt($this->now))->values();
        $future  = $flights->filter(fn ($f) => Carbon::parse($f->departure_at, 'UTC')->gt($this->now))->values();

        $taken = [];       // [flight_id => [seat => true]]
        $usedRefs = [];
        $usedTickets  = [];
        $airlineCodes = DB::table('airlines')->pluck('code', 'id');
        $ticketPrefix = ['EK' => '176', 'BA' => '125', 'AF' => '057'];   // real airline codes that start e-ticket numbers

        for ($i = 0; $i < $this->bookingCount; $i++) {
            // the first 8 bookings belong to the demo customer (mix of past and upcoming)
            $forDemo = $demoId && $i < 8;
            $userId  = $forDemo ? $demoId : $this->pick($customerIds);
            $user    = $customers[$userId];

            $pool = $forDemo ? (($i % 2 === 0) ? $past : $future) : $flights;
            if ($pool->isEmpty()) {
                $pool = $flights;
            }
            $flight = $pool->random();

            $dep    = Carbon::parse($flight->departure_at, 'UTC');
            $arr    = Carbon::parse($flight->arrival_at, 'UTC');
            $isPast = $arr->lt($this->now);

            $cabin = (mt_rand(1, 100) <= 15 && $flight->business_price !== null) ? 'business' : 'economy';
            $price = (float) ($cabin === 'business' ? $flight->business_price : $flight->economy_price);

            $roll = mt_rand(1, 100);
            if ($isPast) {
                $status = $roll <= 82 ? 'completed' : 'cancelled';
            } else {
                $status = $roll <= 85 ? 'confirmed' : 'cancelled';
            }

            $count = $this->pick([1, 1, 1, 1, 1, 1, 2, 2, 3, 4, 5, 6]);

            // seats: cancelled bookings hold no seats
            $seats = [];
            if ($status !== 'cancelled') {
                $free = $this->freeSeats($flight, $cabin, $taken[$flight->id] ?? []);
                if (count($free) < $count) {
                    continue;
                }
                $seats = array_slice($free, 0, $count);
                foreach ($seats as $seat) {
                    $taken[$flight->id][$seat] = true;
                }
            }

            // booking time
            if ($isPast) {
                $start = $dep->copy()->subDays(45);
                $end   = $dep->copy()->subDays(3);
            } else {
                $start = $this->now->copy()->subDays(30);
                $end   = $this->now->copy();
            }
            $createdAt = Carbon::createFromTimestamp(mt_rand($start->timestamp, $end->timestamp), 'UTC');

            // passengers
            $passengers = [];
            $extras = 0.0;
            $leadLast = $user->last_name;

            for ($p = 0; $p < $count; $p++) {
                if ($p === 0 && mt_rand(1, 100) <= 60) {
                    $first = $user->first_name;
                    $last  = $user->last_name;
                    $email = $user->email;
                    $phone = $user->phone;
                    $dob   = $user->date_of_birth;
                    $type  = 'adult';
                } elseif ($p > 0 && mt_rand(1, 100) <= 40) {
                    $first = $this->pick($this->firstNames);
                    $last  = $leadLast;
                    $email = null;
                    $phone = null;
                    $dob   = $this->now->copy()->subYears(mt_rand(2, 11))->subDays(mt_rand(0, 300))->format('Y-m-d');
                    $type  = 'child';
                } else {
                    $first = $this->pick($this->firstNames);
                    $last  = $this->pick($this->lastNames);
                    $email = Str::slug("{$first} {$last}", '.') . mt_rand(1, 999) . '@example.com';
                    $phone = $this->phone();
                    $dob   = $this->now->copy()->subYears(mt_rand(18, 65))->subDays(mt_rand(0, 364))->format('Y-m-d');
                    $type  = 'adult';
                }
                if ($p === 0) {
                    $leadLast = $last;
                }

                $bag = mt_rand(1, 100) <= 20;
                $fee = $bag ? 40.00 : 0.00;
                $extras += $fee;

                $passengers[] = [
                    'flight_id' => $flight->id,
                    'first_name' => $first,
                    'last_name' => $last,
                    'email' => $email,
                    'phone' => $phone,
                    'type' => $type,
                    'gender' => ($first === $user->first_name && $last === $user->last_name) ? $user->gender : $this->pick(['male', 'female']),
                    'ticket_number' => $status !== 'cancelled'
                        ? $this->ticketNumber($usedTickets, $ticketPrefix[$airlineCodes[$flight->airline_id]])
                        : null,
                    'date_of_birth' => $dob,
                    'passport_number' => ($type === 'adult' && mt_rand(1, 100) <= 70) ? 'A' . mt_rand(10000000, 99999999) : null,
                    'seat_number' => $seats[$p] ?? null,
                    'extra_baggage' => $bag,
                    'extra_baggage_fee' => $fee,
                    'special_assistance' => mt_rand(1, 100) <= 5,
                    'checked_in_at' => $status === 'completed' ? $this->stamp($dep->copy()->subHours(mt_rand(2, 24))) : null,
                    'created_at' => $this->stamp($createdAt),
                    'updated_at' => $this->stamp($createdAt),
                ];
            }

            // money (USD)
            $baseFare = round($price * $count, 2);
            $taxes    = round((float) $flight->taxes_fees * $count, 2);
            $total    = round($baseFare + $taxes + $extras, 2);

            // booking reference SV + 8 digits
            do {
                $ref = 'SV' . mt_rand(10000000, 99999999);
            } while (isset($usedRefs[$ref]));
            $usedRefs[$ref] = true;

            $cancelledAt = null;
            $cancelReason = null;
            if ($status === 'cancelled') {
                $cancelledAt = $createdAt->copy()->addHours(mt_rand(1, 48));
                if ($cancelledAt->gt($this->now)) {
                    $cancelledAt = $this->now->copy();
                }
                $cancelReason = $this->pick($this->cancelReasons);
            }

            $bookingId = DB::table('bookings')->insertGetId([
                'booking_ref' => $ref,
                'user_id' => $userId,
                'flight_id' => $flight->id,
                'cabin_class' => $cabin,
                'base_fare' => $baseFare,
                'taxes_fees' => $taxes,
                'extras_total' => $extras,
                'total_amount' => $total,
                'status' => $status,
                'expires_at' => null,
                'cancelled_at' => $cancelledAt ? $this->stamp($cancelledAt) : null,
                'cancel_reason' => $cancelReason,
                'rescheduled_from_id' => null,
                'created_at' => $this->stamp($createdAt),
                'updated_at' => $this->stamp($createdAt),
            ]);

            foreach ($passengers as &$row) {
                $row['booking_id'] = $bookingId;
            }
            unset($row);
            DB::table('passengers')->insert($passengers);

            $this->seedPayments($bookingId, $status, $total, $createdAt);
        }
    }

    private function seedPayments(int $bookingId, string $status, float $total, Carbon $createdAt): void
    {
        $rows = [];

        if ($status === 'cancelled') {
            $roll = mt_rand(1, 100);
            if ($roll <= 50) {
                $rows[] = $this->paymentRow($bookingId, $total, 'refunded', $createdAt->copy()->addMinutes(mt_rand(2, 10)), 'Refunded');
            } elseif ($roll <= 75) {
                $rows[] = $this->paymentRow($bookingId, $total, 'failed', $createdAt->copy()->addMinutes(2), 'Insufficient Funds');
            }
            // else: cancelled before any payment attempt
        } else {
            if (mt_rand(1, 100) <= 8) {   // one failed attempt before the successful one
                $rows[] = $this->paymentRow($bookingId, $total, 'failed', $createdAt->copy()->addMinutes(1), 'Insufficient Funds');
            }
            $rows[] = $this->paymentRow($bookingId, $total, 'success', $createdAt->copy()->addMinutes(mt_rand(3, 12)), 'Successful');
        }

        if ($rows) {
            DB::table('payments')->insert($rows);
        }
    }

    private function paymentRow(int $bookingId, float $usd, string $status, Carbon $at, string $response): array
    {
        $rate = mt_rand(145000, 165000) / 100;    // sample USD to NGN rate, 1450.00 to 1650.00

        return [
            'booking_id' => $bookingId,
            'reference' => 'SKY' . Str::upper(Str::random(14)),
            'channel' => $this->pick(['card', 'card', 'card', 'bank_transfer', 'ussd']),
            'amount' => $usd,
            'currency' => 'USD',
            'charged_amount' => round($usd * $rate, 2),
            'charged_currency' => 'NGN',
            'exchange_rate' => $rate,
            'status' => $status,
            'paid_at' => in_array($status, ['success', 'refunded'], true) ? $this->stamp($at) : null,
            'gateway_response' => $response,
            'created_at' => $this->stamp($at),
            'updated_at' => $this->stamp($at),
        ];
    }

    // ------------------------------------------------------------------ NOTIFICATIONS (3 unread for the demo user)
    private function seedNotifications(): void
    {
        if (! Schema::hasTable('notifications')) {
            return;
        }

        $demoId = DB::table('users')->where('email', 'usman.adams@example.com')->value('id');
        if (! $demoId) {
            return;
        }

        $stamp = $this->stamp($this->now);

        foreach ([
            ['Booking confirmed', 'Your flight booking has been confirmed.'],
            ['Check-in opens soon', 'Online check-in opens 24 hours before departure.'],
            ['Welcome to SkyTravel', 'Your Premium membership is active.'],
        ] as [$title, $message]) {
            DB::table('notifications')->insert([
                'id' => (string) Str::uuid(),
                'type' => 'App\\Notifications\\GeneralNotification',
                'notifiable_type' => 'App\\Models\\User',
                'notifiable_id' => $demoId,
                'data' => json_encode(['title' => $title, 'message' => $message]),
                'read_at' => null,
                'created_at' => $stamp,
                'updated_at' => $stamp,
            ]);
        }
    }

    // ------------------------------------------------------------------ HELPERS
    private function freeSeats(object $flight, string $cabin, array $takenSeats): array
    {
        $columns = str_split(str_replace(' ', '', $flight->seat_columns));
        $bizRows = (int) $flight->business_rows;
        $from = $cabin === 'business' ? 1 : $bizRows + 1;
        $to   = $cabin === 'business' ? $bizRows : (int) $flight->seat_rows;

        $free = [];
        for ($row = $from; $row <= $to; $row++) {
            foreach ($columns as $col) {
                $seat = $row . $col;
                if (! isset($takenSeats[$seat])) {
                    $free[] = $seat;
                }
            }
        }
        shuffle($free);

        return $free;
    }

    private function phone(): string
    {
        return '0' . $this->pick(['803', '806', '810', '813', '816', '703', '706', '708', '802', '805', '807', '815'])
            . mt_rand(1000000, 9999999);
    }

    private function stamp(Carbon $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    private function pick(array $items)
    {
        return $items[array_rand($items)];
    }

    private function ticketNumber(array &$used, string $prefix): string
    {
        do {
            $number = $prefix . mt_rand(1000000000, 9999999999);   // 13 digits, like a real e-ticket number
        } while (isset($used[$number]));

        $used[$number] = true;

        return $number;
    }
}
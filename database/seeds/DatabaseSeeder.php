<?php

use App\ArrivalRecord;
use App\Destination;
use App\DestinationImage;
use App\Facility;
use App\Feedback;
use App\Reservation;
use App\SafetyAlert;
use App\TimeSlot;
use App\TourismReport;
use App\TouristProfile;
use App\User;
use App\Vendor;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $password = Hash::make('password');

        // 1. Core 5 Role Accounts + 2 Extra Tourists
        $tourist = User::create([
            'full_name' => 'Elena Santos',
            'email' => 'tourist@tourism.test',
            'password' => $password,
            'role' => 'tourist',
        ]);

        TouristProfile::create([
            'user_id' => $tourist->user_id,
            'contact_number' => '+63 917 555 0142',
            'address' => '142 Katipunan Ave, Quezon City',
            'profile_picture' => null,
        ]);

        $tourist2 = User::create([
            'full_name' => 'Marco Villanueva',
            'email' => 'marco@tourism.test',
            'password' => $password,
            'role' => 'tourist',
        ]);

        TouristProfile::create([
            'user_id' => $tourist2->user_id,
            'contact_number' => '+63 918 555 0199',
            'address' => '88 Bonifacio High St, Taguig',
            'profile_picture' => null,
        ]);

        $lgu = User::create([
            'full_name' => 'Dir. Mateo Reyes',
            'email' => 'lgu@tourism.test',
            'password' => $password,
            'role' => 'admin_lgu',
        ]);

        $manager = User::create([
            'full_name' => 'Camille Mendoza',
            'email' => 'manager@tourism.test',
            'password' => $password,
            'role' => 'destination_manager',
        ]);

        $vendorUser = User::create([
            'full_name' => 'Aling Rosa Navarro',
            'email' => 'vendor@tourism.test',
            'password' => $password,
            'role' => 'vendor',
        ]);

        $vendorUser2 = User::create([
            'full_name' => 'Kuya Benjie Cruz',
            'email' => 'vendor2@tourism.test',
            'password' => $password,
            'role' => 'vendor',
        ]);

        $safety = User::create([
            'full_name' => 'Capt. Rafael Bautista',
            'email' => 'safety@tourism.test',
            'password' => $password,
            'role' => 'safety_personnel',
        ]);

        // 2. Facilities
        $facilityNames = [
            'Eco-Restrooms',
            'Guided Trails',
            'First Aid Station',
            'Viewing Deck',
            'Local Craft Market',
            'Kayak & Boat Dock',
            'Parking Area',
            'Picnic Pavilions',
        ];

        $facilities = [];
        foreach ($facilityNames as $name) {
            $facilities[$name] = Facility::create(['facility_name' => $name]);
        }

        // 3. Destinations
        $destinationsData = [
            [
                'destination_name' => 'Emerald Lagoon Eco-Park',
                'description' => 'A protected karst-ringed tidal lagoon managed under strict daily eco-loop quotas. Visitors enjoy electric-paddle kayaking, boardwalk mangrove tours, and zero-plastic picnic zones.',
                'location' => 'El Nido Eco-Corridor, Palawan',
                'price' => 450.00,
                'capacity' => 120,
                'status' => 'available',
                'category' => 'Island',
                'images' => ['/images/destinations/emerald-lagoon.jpg', '/images/destinations/emerald-lagoon-2.jpg'],
                'facilities' => ['Eco-Restrooms', 'First Aid Station', 'Kayak & Boat Dock', 'Local Craft Market'],
                'fill_ratio' => 0.35, // Safe
            ],
            [
                'destination_name' => 'Cloudline Ridge Sanctuary',
                'description' => 'High-altitude cloud forest and sunrise ridge trails overlooking terraced valleys. Timed entry slots protect fragile mossy habitats and prevent summit bottlenecks.',
                'location' => 'Sagada Highlands, Mountain Province',
                'price' => 320.00,
                'capacity' => 80,
                'status' => 'available',
                'category' => 'Highland',
                'images' => ['/images/destinations/cloudline-ridge.jpg', '/images/destinations/cloudline-ridge-2.jpg'],
                'facilities' => ['Guided Trails', 'Viewing Deck', 'First Aid Station', 'Eco-Restrooms'],
                'fill_ratio' => 0.78, // Moderate
            ],
            [
                'destination_name' => 'Coral Garden Marine Reserve',
                'description' => 'Community-stewarded reef sanctuary featuring marked snorkel corridors, guided marine-life briefings, and shore-based sea-turtle conservation kiosks.',
                'location' => 'Balicasag Zone, Bohol',
                'price' => 550.00,
                'capacity' => 60,
                'status' => 'available',
                'category' => 'Island',
                'images' => ['/images/destinations/coral-sanctuary.jpg'],
                'facilities' => ['First Aid Station', 'Kayak & Boat Dock', 'Eco-Restrooms', 'Local Craft Market'],
                'fill_ratio' => 0.92, // Near Capacity
            ],
            [
                'destination_name' => 'Old Stone Heritage Quarter',
                'description' => 'Preserved colonial cobblestone district and artisan courtyard showcasing heritage architecture, bamboo weaving demonstrations, and regional culinary stalls.',
                'location' => 'Vigan Heritage Zone, Ilocos Sur',
                'price' => 180.00,
                'capacity' => 180,
                'status' => 'available',
                'category' => 'Heritage',
                'images' => ['/images/destinations/heritage-plaza.jpg'],
                'facilities' => ['Local Craft Market', 'Parking Area', 'Eco-Restrooms', 'Guided Trails'],
                'fill_ratio' => 0.45, // Safe
            ],
            [
                'destination_name' => 'Whispering Pine Eco-Trail',
                'description' => 'Low-impact woodland loop shaded by century-old Benguet pines, complete with botanical signage, birdwatching decks, and farm-to-table rest pavilions.',
                'location' => 'Camp John Eco-Reserve, Benguet',
                'price' => 240.00,
                'capacity' => 100,
                'status' => 'available',
                'category' => 'Eco-Park',
                'images' => ['/images/destinations/pine-valley.jpg'],
                'facilities' => ['Guided Trails', 'Picnic Pavilions', 'Parking Area', 'Viewing Deck', 'Eco-Restrooms'],
                'fill_ratio' => 0.55, // Safe
            ],
            [
                'destination_name' => 'Limestone Cove & Tidal Caves',
                'description' => 'Scenic sea-stack cove accessible via low-tide eco-passages with mandatory ranger escort and real-time swell monitoring.',
                'location' => 'Caramoan Peninsula, Camarines Sur',
                'price' => 390.00,
                'capacity' => 90,
                'status' => 'available',
                'category' => 'Eco-Park',
                'images' => ['/images/destinations/limestone-cove.jpg'],
                'facilities' => ['First Aid Station', 'Viewing Deck', 'Kayak & Boat Dock', 'Eco-Restrooms'],
                'fill_ratio' => 0.72, // Moderate
            ],
        ];

        $createdDestinations = [];
        $allSlots = [];

        foreach ($destinationsData as $index => $item) {
            $dest = Destination::create([
                'destination_name' => $item['destination_name'],
                'description' => $item['description'],
                'location' => $item['location'],
                'price' => $item['price'],
                'capacity' => $item['capacity'],
                'status' => $item['status'],
                'category' => $item['category'],
            ]);

            foreach ($item['images'] as $imgPath) {
                DestinationImage::create([
                    'destination_id' => $dest->destination_id,
                    'image_path' => $imgPath,
                ]);
            }

            $facilityIds = array_map(function ($name) use ($facilities) {
                return $facilities[$name]->facility_id;
            }, $item['facilities']);
            $dest->facilities()->attach($facilityIds);

            $createdDestinations[] = $dest;

            // 4. Generate 7 days of Morning & Afternoon TimeSlots
            $slotCap = (int) floor($dest->capacity / 2);
            for ($day = 0; $day < 7; $day++) {
                $date = Carbon::today()->addDays($day)->toDateString();

                $morningBooked = $day === 0 ? (int) round($slotCap * $item['fill_ratio']) : (int) round($slotCap * 0.25);
                $afternoonBooked = $day === 0 ? (int) round($slotCap * ($item['fill_ratio'] * 0.9)) : (int) round($slotCap * 0.20);

                $morning = TimeSlot::create([
                    'destination_id' => $dest->destination_id,
                    'slot_date' => $date,
                    'start_time' => '08:00:00',
                    'end_time' => '12:00:00',
                    'capacity' => $slotCap,
                    'available_slots' => max(0, $slotCap - $morningBooked),
                ]);

                $afternoon = TimeSlot::create([
                    'destination_id' => $dest->destination_id,
                    'slot_date' => $date,
                    'start_time' => '13:00:00',
                    'end_time' => '17:00:00',
                    'capacity' => $slotCap,
                    'available_slots' => max(0, $slotCap - $afternoonBooked),
                ]);

                $allSlots[$dest->destination_id][] = $morning;
                $allSlots[$dest->destination_id][] = $afternoon;
            }
        }

        // 5. Sample Reservations
        $dest1 = $createdDestinations[0];
        $dest2 = $createdDestinations[1];
        $dest3 = $createdDestinations[2];
        $dest4 = $createdDestinations[3];

        $res1 = Reservation::create([
            'user_id' => $tourist->user_id,
            'destination_id' => $dest1->destination_id,
            'slot_id' => $allSlots[$dest1->destination_id][0]->slot_id,
            'visitor_count' => 3,
            'total_amount' => 3 * $dest1->price,
            'reservation_status' => 'confirmed',
            'booking_date' => Carbon::now()->subDays(1),
            'booking_reference' => 'ECO-2026-1001',
        ]);

        $res2 = Reservation::create([
            'user_id' => $tourist->user_id,
            'destination_id' => $dest2->destination_id,
            'slot_id' => $allSlots[$dest2->destination_id][2]->slot_id,
            'visitor_count' => 2,
            'total_amount' => 2 * $dest2->price,
            'reservation_status' => 'pending',
            'booking_date' => Carbon::now()->subHours(5),
            'booking_reference' => 'ECO-2026-1002',
        ]);

        $res3 = Reservation::create([
            'user_id' => $tourist2->user_id,
            'destination_id' => $dest3->destination_id,
            'slot_id' => $allSlots[$dest3->destination_id][0]->slot_id,
            'visitor_count' => 4,
            'total_amount' => 4 * $dest3->price,
            'reservation_status' => 'confirmed',
            'booking_date' => Carbon::now()->subDays(2),
            'booking_reference' => 'ECO-2026-1003',
        ]);

        $res4 = Reservation::create([
            'user_id' => $tourist->user_id,
            'destination_id' => $dest4->destination_id,
            'slot_id' => $allSlots[$dest4->destination_id][1]->slot_id,
            'visitor_count' => 2,
            'total_amount' => 2 * $dest4->price,
            'reservation_status' => 'completed',
            'booking_date' => Carbon::now()->subDays(4),
            'booking_reference' => 'ECO-2026-1004',
        ]);

        // 6. Arrival Records (Visitor Tracking)
        ArrivalRecord::create([
            'user_id' => $tourist->user_id,
            'reservation_id' => $res4->reservation_id,
            'destination_id' => $dest4->destination_id,
            'actual_visitors' => 2,
            'arrival_time' => Carbon::now()->subDays(3)->setTime(13, 15),
            'arrival_status' => 'checked_out',
        ]);

        ArrivalRecord::create([
            'user_id' => $tourist2->user_id,
            'reservation_id' => $res3->reservation_id,
            'destination_id' => $dest3->destination_id,
            'actual_visitors' => 4,
            'arrival_time' => Carbon::now()->subHours(2),
            'arrival_status' => 'checked_in',
        ]);

        ArrivalRecord::create([
            'user_id' => $tourist->user_id,
            'reservation_id' => $res1->reservation_id,
            'destination_id' => $dest1->destination_id,
            'actual_visitors' => 3,
            'arrival_time' => Carbon::now()->subHour(),
            'arrival_status' => 'checked_in',
        ]);

        // 7. Local Vendors (3 Approved, 1 Pending)
        Vendor::create([
            'user_id' => $vendorUser->user_id,
            'destination_id' => $dest1->destination_id,
            'business_name' => 'Lagoon Bamboo & Kayak Outfitters',
            'category' => 'Eco-Gear & Rentals',
            'products_services' => 'Dry bags, reef-safe mineral sunscreen, bamboo water flasks, and guided paddleboard briefings.',
            'contact_number' => '+63 917 882 1104',
            'status' => 'approved',
        ]);

        Vendor::create([
            'user_id' => $vendorUser2->user_id,
            'destination_id' => $dest2->destination_id,
            'business_name' => 'Cordillera Harvest Roastery',
            'category' => 'Local Food & Coffee',
            'products_services' => 'Single-origin Sagada Arabica pour-overs, red-rice suman, and zero-waste trail snack packs.',
            'contact_number' => '+63 917 882 2208',
            'status' => 'approved',
        ]);

        Vendor::create([
            'user_id' => $vendorUser2->user_id,
            'destination_id' => $dest4->destination_id,
            'business_name' => 'Inabel Loom Artisans Guild',
            'category' => 'Handicrafts & Souvenirs',
            'products_services' => 'Handwoven Abel Iloco scarves, natural-dye pouches, and live heritage weaving workshops.',
            'contact_number' => '+63 917 882 3312',
            'status' => 'approved',
        ]);

        Vendor::create([
            'user_id' => $vendorUser->user_id,
            'destination_id' => $dest3->destination_id,
            'business_name' => 'Reef Safe Snorkel Rentals',
            'category' => 'Eco-Gear & Rentals',
            'products_services' => 'Sanitized panoramic snorkel sets, buoyancy vests, and waterproof fish-ID slates.',
            'contact_number' => '+63 917 882 4419',
            'status' => 'pending',
        ]);

        // 8. Visitor Feedback
        Feedback::create([
            'user_id' => $tourist->user_id,
            'destination_id' => $dest1->destination_id,
            'rating' => 5,
            'comment' => 'Timed slots completely eliminated the usual dock congestion. The boardwalk and local kayak vendors were seamless.',
        ]);

        Feedback::create([
            'user_id' => $tourist2->user_id,
            'destination_id' => $dest2->destination_id,
            'rating' => 5,
            'comment' => 'Seeing real-time capacity before booking helped us pick a quiet morning window. Sunrise from the deck was unforgettable.',
        ]);

        Feedback::create([
            'user_id' => $tourist->user_id,
            'destination_id' => $dest4->destination_id,
            'rating' => 4,
            'comment' => 'Clean heritage paths, QR-style booking check-in took under 30 seconds, and the weaving guild stall was a highlight.',
        ]);

        // 9. Safety Alerts & Policy Updates
        SafetyAlert::create([
            'user_id' => $safety->user_id,
            'destination_id' => $dest3->destination_id,
            'title' => 'Coral Reserve Nearing Daily Eco-Cap (92%)',
            'severity' => 'warning',
            'message' => 'Morning snorkel windows are at 92% capacity. Visitors without confirmed slot references will be redirected to afternoon windows.',
            'policy_update' => 'Mandatory reef-safe sunscreen inspection at Boat Dock Gate 1 effective immediately.',
            'status' => 'active',
        ]);

        SafetyAlert::create([
            'user_id' => $safety->user_id,
            'destination_id' => $dest2->destination_id,
            'title' => 'Ridge Trail Morning Mist Advisory',
            'severity' => 'advisory',
            'message' => 'Light mountain fog expected between 05:30 and 07:30. Guided trail buddies and headlamps are required on Upper Ridge.',
            'policy_update' => 'Maximum group size per ranger escort capped at 12 hikers.',
            'status' => 'active',
        ]);

        SafetyAlert::create([
            'user_id' => $safety->user_id,
            'destination_id' => null,
            'title' => 'Municipal Zero-Single-Use-Plastic Eco-Loop Policy',
            'severity' => 'info',
            'message' => 'All registered destinations and accredited local vendors operate under LGU Ordinance 2026-04 prohibiting single-use plastics.',
            'policy_update' => 'Refillable hydration stations are active at every eco-park entrance.',
            'status' => 'active',
        ]);

        // 10. Sample Tourism Reports
        TourismReport::create([
            'generated_by' => $lgu->user_id,
            'report_type' => 'Eco-Loop Capacity & Flow',
            'title' => 'Weekly Municipal Tourist Flow & Eco-Cap Audit',
            'period_start' => Carbon::today()->subDays(7),
            'period_end' => Carbon::today(),
            'summary_json' => [
                'total_reservations' => 4,
                'confirmed_visitors' => 11,
                'checked_in_visitors' => 9,
                'total_revenue' => 5620.00,
                'top_destination' => 'Coral Garden Marine Reserve',
                'approved_vendors' => 3,
                'active_alerts' => 3,
            ],
            'notes' => 'Coral Garden Marine Reserve approached 92% morning capacity; afternoon redistribution recommended.',
        ]);

        TourismReport::create([
            'generated_by' => $lgu->user_id,
            'report_type' => 'Vendor & Revenue Summary',
            'title' => 'Monthly Accredited Vendor Integration Report',
            'period_start' => Carbon::today()->subDays(30),
            'period_end' => Carbon::today(),
            'summary_json' => [
                'total_reservations' => 4,
                'confirmed_visitors' => 11,
                'checked_in_visitors' => 9,
                'total_revenue' => 5620.00,
                'top_destination' => 'Emerald Lagoon Eco-Park',
                'approved_vendors' => 3,
                'active_alerts' => 3,
            ],
            'notes' => 'Three local MSMEs accredited and linked to eco-loop destinations; one marine gear vendor awaiting LGU inspection.',
        ]);
    }
}

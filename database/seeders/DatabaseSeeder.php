<?php

namespace Database\Seeders;

use App\Models\Artist;
use App\Models\Event;
use App\Models\PricingTier;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\Seat;
use App\Models\User;
use App\Models\Venue;
use App\Models\Zone;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        // === USERS ===
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@venuetickets.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        User::factory()->create([
            'name' => 'Jane Buyer',
            'email' => 'buyer@venuetickets.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);

        // === VENUES ===
        $arena = Venue::create(['name' => 'Grand Arena', 'location' => 'Downtown, New York', 'capacity' => 200]);
        $stadium = Venue::create(['name' => 'Starlight Stadium', 'location' => 'Los Angeles, CA', 'capacity' => 300]);
        $club = Venue::create(['name' => 'Neon Club', 'location' => 'Miami Beach, FL', 'capacity' => 100]);

        // === ARTISTS ===
        $drake = Artist::create(['name' => 'Drake', 'genre' => 'Rap', 'bio' => 'Canadian rapper and global superstar.', 'image_url' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=200&h=200&fit=crop']);
        $weeknd = Artist::create(['name' => 'The Weeknd', 'genre' => 'Pop', 'bio' => 'Award-winning singer and songwriter.', 'image_url' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=200&h=200&fit=crop']);
        $billie = Artist::create(['name' => 'Billie Eilish', 'genre' => 'Pop', 'bio' => 'Multi-Grammy winning artist.', 'image_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200&h=200&fit=crop']);
        $travis = Artist::create(['name' => 'Travis Scott', 'genre' => 'Rap', 'bio' => 'Electrifying performer and producer.', 'image_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop']);
        $dua = Artist::create(['name' => 'Dua Lipa', 'genre' => 'Pop', 'bio' => 'International pop sensation.', 'image_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200&h=200&fit=crop']);
        $calvin = Artist::create(['name' => 'Calvin Harris', 'genre' => 'EDM', 'bio' => 'World-renowned DJ and producer.', 'image_url' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=200&h=200&fit=crop']);
        $eminem = Artist::create(['name' => 'Eminem', 'genre' => 'Rap', 'bio' => 'Rap legend and lyrical genius.', 'image_url' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=200&h=200&fit=crop']);
        $amr = Artist::create(['name' => 'Amr Diab', 'genre' => 'Arabic', 'bio' => 'The father of Mediterranean music.', 'image_url' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=200&h=200&fit=crop']);

        // === ZONES per Venue ===
        $arenaVip = Zone::create(['venue_id' => $arena->id, 'name' => 'VIP', 'color_code' => '#FFD700']);
        $arenaGen = Zone::create(['venue_id' => $arena->id, 'name' => 'General', 'color_code' => '#6366f1']);

        $stadiumVip = Zone::create(['venue_id' => $stadium->id, 'name' => 'VIP', 'color_code' => '#FFD700']);
        $stadiumPrem = Zone::create(['venue_id' => $stadium->id, 'name' => 'Premium', 'color_code' => '#f59e0b']);
        $stadiumGen = Zone::create(['venue_id' => $stadium->id, 'name' => 'General', 'color_code' => '#6366f1']);

        $clubVip = Zone::create(['venue_id' => $club->id, 'name' => 'VIP', 'color_code' => '#FFD700']);
        $clubGen = Zone::create(['venue_id' => $club->id, 'name' => 'General', 'color_code' => '#22d3ee']);

        // === SEATS ===
        $seatConfig = [
            [$arenaVip, 'A', 20], [$arenaGen, 'B', 80],
            [$stadiumVip, 'A', 30], [$stadiumPrem, 'B', 60], [$stadiumGen, 'C', 100],
            [$clubVip, 'A', 15], [$clubGen, 'B', 50],
        ];
        foreach ($seatConfig as [$zone, $row, $count]) {
            for ($i = 1; $i <= $count; $i++) Seat::create(['zone_id' => $zone->id, 'row' => $row, 'number' => $i]);
        }

        // === EVENTS ===
        $events = [
            ['name' => 'Drake: For All The Dogs Tour', 'venue' => $arena, 'artist' => $drake, 'category' => 'Rap', 'days' => 10, 'featured' => true,
             'image_url' => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=600&h=400&fit=crop',
             'banner_url' => 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=1200&h=500&fit=crop',
             'prices' => [[$arenaVip, 250], [$arenaGen, 85]]],
            ['name' => 'The Weeknd: After Hours Experience', 'venue' => $stadium, 'artist' => $weeknd, 'category' => 'Pop', 'days' => 15, 'featured' => true,
             'image_url' => 'https://images.unsplash.com/photo-1501386761578-eac5c94b800a?w=600&h=400&fit=crop',
             'banner_url' => 'https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?w=1200&h=500&fit=crop',
             'prices' => [[$stadiumVip, 300], [$stadiumPrem, 180], [$stadiumGen, 75]]],
            ['name' => 'Billie Eilish: Happier Than Ever', 'venue' => $arena, 'artist' => $billie, 'category' => 'Pop', 'days' => 22, 'featured' => true,
             'image_url' => 'https://images.unsplash.com/photo-1524368535928-5b5e00ddc76b?w=600&h=400&fit=crop',
             'banner_url' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=1200&h=500&fit=crop',
             'prices' => [[$arenaVip, 220], [$arenaGen, 70]]],
            ['name' => 'Travis Scott: Utopia Nights', 'venue' => $stadium, 'artist' => $travis, 'category' => 'Rap', 'days' => 30, 'featured' => false,
             'image_url' => 'https://images.unsplash.com/photo-1429962714451-bb934ecdc4ec?w=600&h=400&fit=crop',
             'prices' => [[$stadiumVip, 280], [$stadiumPrem, 160], [$stadiumGen, 65]]],
            ['name' => 'Dua Lipa: Future Nostalgia Live', 'venue' => $club, 'artist' => $dua, 'category' => 'Pop', 'days' => 35, 'featured' => true,
             'image_url' => 'https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?w=600&h=400&fit=crop',
             'prices' => [[$clubVip, 200], [$clubGen, 60]]],
            ['name' => 'Calvin Harris: Summer Rave', 'venue' => $club, 'artist' => $calvin, 'category' => 'EDM', 'days' => 45, 'featured' => false,
             'image_url' => 'https://images.unsplash.com/photo-1574391884720-bbc3740c59d1?w=600&h=400&fit=crop',
             'prices' => [[$clubVip, 180], [$clubGen, 55]]],
            ['name' => 'Eminem: The Curtain Call Tour', 'venue' => $stadium, 'artist' => $eminem, 'category' => 'Rap', 'days' => 50, 'featured' => true,
             'image_url' => 'https://images.unsplash.com/photo-1506157786151-b8491531f063?w=600&h=400&fit=crop',
             'prices' => [[$stadiumVip, 350], [$stadiumPrem, 200], [$stadiumGen, 90]]],
            ['name' => 'Amr Diab: Desert Nights', 'venue' => $arena, 'artist' => $amr, 'category' => 'Arabic', 'days' => 60, 'featured' => false,
             'image_url' => 'https://images.unsplash.com/photo-1504680177321-2e6a879aac86?w=600&h=400&fit=crop',
             'prices' => [[$arenaVip, 190], [$arenaGen, 60]]],
        ];

        foreach ($events as $data) {
            $event = Event::create([
                'venue_id' => $data['venue']->id,
                'artist_id' => $data['artist']->id,
                'name' => $data['name'],
                'category' => $data['category'],
                'description' => "Experience the incredible live performance of {$data['artist']->name}. An unforgettable night of music at {$data['venue']->name}.",
                'start_time' => now()->addDays($data['days'])->setTime(20, 0),
                'end_time' => now()->addDays($data['days'])->setTime(23, 30),
                'status' => 'upcoming',
                'is_featured' => $data['featured'],
                'image_url' => $data['image_url'] ?? null,
                'banner_url' => $data['banner_url'] ?? null,
            ]);

            foreach ($data['prices'] as [$zone, $price]) {
                PricingTier::create([
                    'event_id' => $event->id,
                    'zone_id' => $zone->id,
                    'name' => $zone->name,
                    'price' => $price,
                ]);
            }
        }

        // === PROMO CODES ===
        PromoCode::create(['code' => 'WELCOME10', 'discount_amount' => 10, 'discount_type' => 'percentage', 'expiry_date' => now()->addMonths(3), 'max_uses' => 100, 'times_used' => 0]);
        PromoCode::create(['code' => 'SAVE20', 'discount_amount' => 20, 'discount_type' => 'fixed', 'expiry_date' => now()->addMonths(1), 'max_uses' => 50, 'times_used' => 0]);
        PromoCode::create(['code' => 'VIP50', 'discount_amount' => 50, 'discount_type' => 'fixed', 'expiry_date' => now()->addMonths(2), 'max_uses' => 25, 'times_used' => 0]);

        // === PRODUCTS CRUD DEMO ===
        Product::create([
            'code' => 'VT-SEC-001',
            'name' => 'Secure Event Pass',
            'model' => 'Digital QR',
            'price' => 49.99,
            'description' => 'A sample product used to demonstrate safe Eloquent search, validation, CSRF-protected forms, and escaped Blade output.',
            'image_url' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=800&h=500&fit=crop',
        ]);
        Product::create([
            'code' => 'VT-SEC-002',
            'name' => 'VIP Access Bundle',
            'model' => 'VIP-2026',
            'price' => 149.99,
            'description' => 'VIP sample product with admin-only create, edit, and delete permissions.',
            'image_url' => 'https://images.unsplash.com/photo-1501386761578-eac5c94b800a?w=800&h=500&fit=crop',
        ]);
        Product::create([
            'code' => 'VT-SEC-003',
            'name' => 'Merchandise Voucher',
            'model' => 'MERCH-STD',
            'price' => 25.00,
            'description' => 'Normal users can browse this product, while only admins can change it.',
            'image_url' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=800&h=500&fit=crop',
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Jobs\GenerateTicketPdf;
use App\Models\Artist;
use App\Models\Event;
use App\Models\Seat;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Venue;
use App\Models\Zone;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Tests\TestCase;

class SecurityAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_area(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_normal_user_cannot_access_admin_area(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_create_product(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'code' => 'TEST-001',
                'name' => 'Test Product',
                'model' => 'T-100',
                'price' => '19.99',
                'description' => 'Safe escaped description',
                'image_url' => 'https://example.com/product.jpg',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'code' => 'TEST-001',
            'name' => 'Test Product',
        ]);
    }

    public function test_normal_user_cannot_create_product(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->post(route('admin.products.store'), [
                'code' => 'DENIED-001',
                'name' => 'Denied Product',
                'price' => '19.99',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('products', [
            'code' => 'DENIED-001',
        ]);
    }

    public function test_admin_user_creation_hashes_password(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Discussion User',
                'email' => 'discussion@example.com',
                'password' => 'secure-password',
                'password_confirmation' => 'secure-password',
                'is_admin' => '0',
            ])
            ->assertRedirect(route('admin.users.index'));

        $createdUser = User::where('email', 'discussion@example.com')->firstOrFail();

        $this->assertNotSame('secure-password', $createdUser->password);
        $this->assertTrue(Hash::check('secure-password', $createdUser->password));
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('welcome'));

        $this->assertGuest();
    }

    public function test_user_can_log_in_with_livewire_form(): void
    {
        User::factory()->create([
            'email' => 'login-test@example.com',
            'is_admin' => false,
            'password' => Hash::make('password'),
        ]);

        Livewire::test(\App\Livewire\Auth\Login::class)
            ->set('email', 'login-test@example.com')
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('home'));

        $this->assertAuthenticated();
    }

    public function test_user_can_change_own_password(): void
    {
        $user = User::factory()->create([
            'is_admin' => false,
            'password' => Hash::make('old-password'),
        ]);

        $this->actingAs($user)
            ->put(route('profile.password'), [
                'current_password' => 'old-password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }

    public function test_public_product_search_treats_input_as_data(): void
    {
        Product::create([
            'code' => 'SAFE-001',
            'name' => 'Searchable Product',
            'price' => 10,
            'description' => '<script>alert(1)</script>',
        ]);

        $this->get(route('products.index', ['search' => "' OR 1=1 --"]))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_ticket_owner_can_view_working_qr_code_and_verification_page(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['is_admin' => false]);
        $ticket = $this->createPaidTicketFor($user);

        $this->actingAs($user)
            ->get(route('tickets.qr', $ticket))
            ->assertOk()
            ->assertSee('Ticket QR Code')
            ->assertSee('Scan this code');

        $ticket->refresh();

        $this->assertNotEmpty($ticket->verification_token);
        $this->assertSame('qrcodes/ticket-' . $ticket->id . '.svg', $ticket->qr_code_path);
        Storage::disk('public')->assertExists($ticket->qr_code_path);

        $verificationUrl = URL::signedRoute('ticket.verify', [
            'ticket' => $ticket->id,
            'token' => $ticket->verification_token,
        ]);

        $this->get($verificationUrl)
            ->assertOk()
            ->assertSee('Ticket verified')
            ->assertSee($ticket->event->name);

        $this->getJson($verificationUrl)
            ->assertOk()
            ->assertJson([
                'valid' => true,
                'ticket' => [
                    'id' => $ticket->id,
                    'event' => $ticket->event->name,
                ],
            ]);
    }

    public function test_other_users_cannot_view_ticket_qr_code(): void
    {
        $owner = User::factory()->create(['is_admin' => false]);
        $otherUser = User::factory()->create(['is_admin' => false]);
        $ticket = $this->createPaidTicketFor($owner);

        $this->actingAs($otherUser)
            ->get(route('tickets.qr', $ticket))
            ->assertForbidden();
    }

    public function test_ticket_pdf_job_generates_qr_and_pdf_immediately(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['is_admin' => false]);
        $ticket = $this->createPaidTicketFor($user);

        GenerateTicketPdf::dispatchSync($ticket);

        $ticket->refresh();

        $this->assertSame('qrcodes/ticket-' . $ticket->id . '.svg', $ticket->qr_code_path);
        $this->assertSame('tickets/ticket-' . $ticket->id . '.pdf', $ticket->pdf_ticket_path);
        Storage::disk('public')->assertExists($ticket->qr_code_path);
        Storage::disk('public')->assertExists($ticket->pdf_ticket_path);
    }

    public function test_public_support_pages_are_reachable(): void
    {
        foreach (['help-center', 'ticket-protection', 'terms', 'privacy', 'cookies'] as $page) {
            $this->get(route('support.show', $page))->assertOk();
        }
    }

    private function createPaidTicketFor(User $user): Ticket
    {
        $venue = Venue::create([
            'name' => 'Discussion Arena',
            'location' => 'Campus',
            'capacity' => 100,
        ]);

        $artist = Artist::create([
            'name' => 'Discussion Artist',
            'genre' => 'Pop',
        ]);

        $event = Event::create([
            'venue_id' => $venue->id,
            'artist_id' => $artist->id,
            'name' => 'Discussion Concert',
            'category' => 'Pop',
            'description' => 'A test concert for QR verification.',
            'start_time' => now()->addWeek(),
            'end_time' => now()->addWeek()->addHours(2),
            'status' => 'upcoming',
            'is_featured' => true,
        ]);

        $zone = Zone::create([
            'venue_id' => $venue->id,
            'name' => 'VIP',
            'color_code' => '#bc13fe',
        ]);

        $seat = Seat::create([
            'zone_id' => $zone->id,
            'row' => 'A',
            'number' => 1,
        ]);

        return Ticket::create([
            'event_id' => $event->id,
            'seat_id' => $seat->id,
            'user_id' => $user->id,
            'status' => 'paid',
            'price' => 99.99,
        ]);
    }
}

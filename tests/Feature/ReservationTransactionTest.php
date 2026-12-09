<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Category;
use App\Models\Reservation;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class ReservationTransactionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Connect only to the isolated testing database.
        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database'
                => 'boarding_house_db_testing',
            'database.connections.mysql.url' => null,
            'session.driver' => 'array',
            'cache.default' => 'array',
        ]);

        DB::purge('mysql');

        // Safety check before running any migrations.
        $database = DB::selectOne(
            'SELECT DATABASE() AS db'
        )->db;

        $this->assertSame(
            'boarding_house_db_testing',
            $database
        );

        $exitCode = Artisan::call('migrate', [
            '--database' => 'mysql',
            '--force' => true,
        ]);

        $this->assertSame(0, $exitCode);
    }

    private function createAccommodation(
        int $vacancies = 1
    ): Accommodation {

        $suffix = Str::random(8);

        $category = Category::create([
            'name' => 'QA Category ' . $suffix,
            'description' => 'Automated test category',
        ]);

        return Accommodation::create([
            'category_id' => $category->id,
            'name' => 'M4-QA-' . $suffix,
            'description' => 'Transaction testing room',
            'rental_rate' => 3500,
            'capacity' => 1,
            'vacancies' => $vacancies,
        ]);
    }

    private function reservationData(): array
    {
        return [
            'student_name' => 'Test Student',
            'email' => 'qa-' . Str::random(10)
                . '@example.com',
            'contact_number' => '09123456789',
            'move_in_date' => now('Asia/Manila')
                ->addDays(7)
                ->toDateString(),
        ];
    }

    public function test_successful_reservation_updates_both_tables(): void
    {
        $room = $this->createAccommodation();

        $data = $this->reservationData();

        $response = $this->post(
            route('reservations.store', $room),
            $data
        );

        $reservation = Reservation::where(
            'email',
            $data['email']
        )->firstOrFail();

        $response->assertRedirect(
            route('reservations.show', [
                'reference' => $reservation->reference_no,
            ])
        );

        $response->assertSessionHas('success');

        $response->assertSessionHas(
            'last_reservation_reference',
            $reservation->reference_no
        );

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'accommodation_id' => $room->id,
            'status' => 'Pending',
        ]);

        $this->assertDatabaseHas('accommodations', [
            'id' => $room->id,
            'vacancies' => 0,
        ]);

        $this->assertMatchesRegularExpression(
            '/\ABBB-[A-F0-9]{20}\z/',
            $reservation->reference_no
        );
    }

    public function test_failed_transaction_rolls_back_both_tables(): void
    {
        $room = $this->createAccommodation();

        $data = $this->reservationData();

        $failureTriggered = false;

        $previousReference =
            'BBB-AAAAAAAAAAAAAAAAAAAA';

        // Trigger an exception after the vacancy SQL update.
        Accommodation::updated(function (
            Accommodation $accommodation
        ) use ($room, &$failureTriggered) {

            if (
                $accommodation->id === $room->id
                && $accommodation->vacancies == 0
            ) {

                $failureTriggered = true;

                throw new RuntimeException(
                    'Controlled rollback test failure.'
                );
            }

        });

        $response = $this
            ->withSession([
                'last_reservation_reference'
                    => $previousReference,
            ])
            ->post(
                route('reservations.store', $room),
                $data
            );

        $this->assertTrue($failureTriggered);

        $response->assertRedirect(
            route('reservations.create', $room)
        );

        $response->assertSessionHas(
            'error',
            'Unable to save your reservation. Please try again.'
        );

        $response->assertSessionMissing('success');

        $response->assertSessionHas(
            'last_reservation_reference',
            $previousReference
        );

        // Reservation insertion must be reversed.
        $this->assertDatabaseMissing('reservations', [
            'email' => $data['email'],
        ]);

        // Vacancy reduction must also be reversed.
        $this->assertDatabaseHas('accommodations', [
            'id' => $room->id,
            'vacancies' => 1,
        ]);
    }

    public function test_second_request_cannot_claim_last_vacancy(): void
    {
        $room = $this->createAccommodation();

        $firstStudent = $this->reservationData();

        $secondStudent = $this->reservationData();

        // First student successfully claims the vacancy.
        $this->post(
            route('reservations.store', $room),
            $firstStudent
        )->assertSessionHas('success');

        // Second student attempts to reserve the same space.
        $response = $this->post(
            route('reservations.store', $room),
            $secondStudent
        );

        $response->assertRedirect(
            route('accommodations.index')
        );

        $response->assertSessionHas(
            'error',
            'This accommodation has no available spaces.'
        );

        $this->assertDatabaseMissing('reservations', [
            'email' => $secondStudent['email'],
        ]);

        $this->assertDatabaseHas('accommodations', [
            'id' => $room->id,
            'vacancies' => 0,
        ]);

        $this->assertSame(
            1,
            Reservation::where(
                'accommodation_id',
                $room->id
            )->count()
        );
    }
}
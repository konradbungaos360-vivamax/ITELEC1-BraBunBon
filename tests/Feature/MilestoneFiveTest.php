<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\Category;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class MilestoneFiveTest extends TestCase
{
    private bool $isolatedTransaction = false;

    private User $admin;

    private Category $privateCategory;

    private Category $sharedCategory;

    protected function setUp(): void
    {
        parent::setUp();

        // SAFETY CHECK: Never modify the development database.
        if (
            !app()->environment('testing') ||
            DB::connection()->getDriverName() !== 'mysql'
        ) {
            throw new RuntimeException(
                'Tests require the MySQL testing environment.'
            );
        }

        $database = DB::selectOne(
            'SELECT DATABASE() AS db'
        )->db;

        if ($database !== 'boarding_house_db_testing') {
            throw new RuntimeException(
                'Unsafe database connection: ' . $database
            );
        }

        // All temporary test changes are rolled back.
        DB::beginTransaction();

        $this->isolatedTransaction = true;

        // Prepare a predictable catalog inside the transaction.
        DB::table('reservations')->delete();
        DB::table('accommodations')->delete();

        $this->privateCategory = Category::firstOrCreate(
            ['name' => 'Private Room'],
            ['description' => 'Private accommodation.']
        );

        $this->sharedCategory = Category::firstOrCreate(
            ['name' => 'Shared Bed Space'],
            ['description' => 'Shared accommodation.']
        );

        $this->admin = User::forceCreate([
            'name' => 'M5 Test Administrator',
            'email' => Str::random(16) . '@example.com',
            'password' => Hash::make('M5TestPassword123!'),
            'is_admin' => true,
        ]);
    }

    protected function tearDown(): void
    {
        try {

            if ($this->isolatedTransaction) {

                while (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }

            }

        } finally {

            parent::tearDown();

        }
    }

    // ==========================================
    // TEST DATA HELPERS
    // ==========================================

    private function room(array $attributes = []): Accommodation
    {
        return Accommodation::forceCreate(
            array_merge([
                'category_id' => $this->privateCategory->id,
                'name' => 'M5 Test Room',
                'description' => 'Temporary M5 test accommodation.',
                'rental_rate' => '3500.00',
                'capacity' => 4,
                'vacancies' => 4,
            ], $attributes)
        );
    }

    private function reservation(
        Accommodation $room,
        string $status = 'Pending'
    ): Reservation {

        return Reservation::forceCreate([
            'accommodation_id' => $room->id,
            'reference_no' =>
                'BBB-' . strtoupper(bin2hex(random_bytes(10))),
            'student_name' => 'M5 Test Student',
            'email' => 'student@example.com',
            'contact_number' => '09170000001',
            'move_in_date' =>
                now('Asia/Manila')->addDays(5)->toDateString(),
            'status' => $status,
        ]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'M5 Test Room',
            'category_id' => $this->privateCategory->id,
            'description' => 'Valid accommodation description.',
            'rental_rate' => '3500.00',
            'capacity' => 4,
        ], $overrides);
    }

    // ==========================================
    // ADMIN AUTHENTICATION AND AUTHORIZATION
    // ==========================================

    public function test_guest_cannot_access_admin_pages(): void
    {
        $room = $this->room(['vacancies' => 3]);
        $reservation = $this->reservation($room);

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.accommodations.index'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.reservations.index'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.reservations.show', $reservation))
            ->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_access_admin_pages(): void
    {
        $student = User::forceCreate([
            'name' => 'Non Administrator',
            'email' => Str::random(16) . '@example.com',
            'password' => Hash::make('StudentPassword123!'),
            'is_admin' => false,
        ]);

        $this->actingAs($student)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->get(route('admin.accommodations.index'))
            ->assertForbidden();

        $this->get(route('admin.reservations.index'))
            ->assertForbidden();
    }

    public function test_administrator_can_login_and_logout(): void
    {
        $this->post(route('admin.login.store'), [
            'email' => $this->admin->email,
            'password' => 'M5TestPassword123!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($this->admin);

        $this->get(route('admin.dashboard'))
            ->assertOk();

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_invalid_admin_credentials_are_rejected(): void
    {
        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => $this->admin->email,
                'password' => 'IncorrectPassword',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_guest_cannot_create_accommodation(): void
    {
        $this->post(
            route('admin.accommodations.store'),
            $this->payload()
        )->assertRedirect(route('admin.login'));

        $this->assertDatabaseMissing('accommodations', [
            'name' => 'M5 Test Room',
        ]);
    }

    // ==========================================
    // ACCOMMODATION LISTING
    // ==========================================

    public function test_accommodation_search_and_filters(): void
    {
        $this->room([
            'name' => 'Private Test Room',
            'capacity' => 1,
            'vacancies' => 0,
        ]);

        $this->room([
            'name' => 'Shared Test Room',
            'category_id' => $this->sharedCategory->id,
            'capacity' => 4,
            'vacancies' => 4,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.accommodations.index', [
                'search' => 'Shared',
                'category_id' => $this->sharedCategory->id,
                'availability' => 'available',
            ]))
            ->assertOk()
            ->assertViewHas(
                'accommodations',
                fn ($records) =>
                    $records->total() === 1 &&
                    $records->getCollection()->first()->name
                        === 'Shared Test Room'
            );
    }

    public function test_accommodation_pagination(): void
    {
        for ($i = 1; $i <= 11; $i++) {
            $this->room([
                'name' => 'M5 Pagination Room ' . $i,
            ]);
        }

        $this->actingAs($this->admin)
            ->get(route('admin.accommodations.index'))
            ->assertOk()
            ->assertViewHas(
                'accommodations',
                fn ($records) =>
                    $records->total() === 11 &&
                    $records->count() === 10
            );

        $this->get(route('admin.accommodations.index', [
            'page' => 2,
        ]))
            ->assertOk()
            ->assertViewHas(
                'accommodations',
                fn ($records) =>
                    $records->currentPage() === 2 &&
                    $records->count() === 1
            );
    }

    // ==========================================
    // ACCOMMODATION CREATION
    // ==========================================

    public function test_admin_can_create_accommodation(): void
    {
        $this->actingAs($this->admin)
            ->post(
                route('admin.accommodations.store'),
                $this->payload([
                    // A submitted vacancy value must be ignored.
                    'vacancies' => 0,
                ])
            )
            ->assertRedirect(route('admin.accommodations.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('accommodations', [
            'name' => 'M5 Test Room',
            'capacity' => 4,
            'vacancies' => 4,
        ]);
    }

    public function test_invalid_accommodation_creation_is_rejected(): void
    {
        $this->actingAs($this->admin)
            ->from(route('admin.accommodations.create'))
            ->post(route('admin.accommodations.store'), [
                'name' => '',
                'category_id' => '',
                'description' => '',
                'rental_rate' => -100,
                'capacity' => 0,
            ])
            ->assertSessionHasErrors([
                'name',
                'category_id',
                'description',
                'rental_rate',
                'capacity',
            ]);

        $this->assertDatabaseCount('accommodations', 0);
    }

    public function test_duplicate_accommodation_name_is_rejected(): void
    {
        $this->room();

        $this->actingAs($this->admin)
            ->from(route('admin.accommodations.create'))
            ->post(
                route('admin.accommodations.store'),
                $this->payload()
            )
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('accommodations', 1);
    }

    // ==========================================
    // ACCOMMODATION UPDATING
    // ==========================================

    public function test_admin_can_update_unused_accommodation(): void
    {
        $room = $this->room();

        $this->actingAs($this->admin)
            ->put(
                route('admin.accommodations.update', $room),
                $this->payload([
                    'category_id' => $this->sharedCategory->id,
                    'rental_rate' => '1800.00',
                    'capacity' => 6,
                ])
            )
            ->assertRedirect(route('admin.accommodations.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('accommodations', [
            'id' => $room->id,
            'category_id' => $this->sharedCategory->id,
            'capacity' => 6,
            'vacancies' => 6,
            'rental_rate' => '1800.00',
        ]);

        $this->assertDatabaseCount('accommodations', 1);
    }

    public function test_capacity_update_preserves_allocated_spaces(): void
    {
        $room = $this->room([
            'capacity' => 4,
            'vacancies' => 2,
        ]);

        $this->reservation($room);
        $this->reservation($room);

        $this->actingAs($this->admin)
            ->put(
                route('admin.accommodations.update', $room),
                $this->payload([
                    'capacity' => 5,
                ])
            )
            ->assertSessionHas('success');

        $this->assertDatabaseHas('accommodations', [
            'id' => $room->id,
            'capacity' => 5,
            'vacancies' => 3,
        ]);

        $this->assertDatabaseCount('reservations', 2);
    }

    public function test_capacity_cannot_be_lower_than_allocations(): void
    {
        $room = $this->room([
            'capacity' => 4,
            'vacancies' => 2,
        ]);

        $this->reservation($room);
        $this->reservation($room);

        $this->actingAs($this->admin)
            ->from(route('admin.accommodations.edit', $room))
            ->put(
                route('admin.accommodations.update', $room),
                $this->payload([
                    'capacity' => 1,
                ])
            )
            ->assertSessionHasErrors('capacity');

        $this->assertDatabaseHas('accommodations', [
            'id' => $room->id,
            'capacity' => 4,
            'vacancies' => 2,
        ]);
    }

    public function test_category_change_with_reservation_history_is_rejected(): void
    {
        $room = $this->room();

        // Even rejected reservations protect history.
        $this->reservation($room, 'Rejected');

        $this->actingAs($this->admin)
            ->from(route('admin.accommodations.edit', $room))
            ->put(
                route('admin.accommodations.update', $room),
                $this->payload([
                    'category_id' => $this->sharedCategory->id,
                ])
            )
            ->assertSessionHasErrors('category_id');

        $this->assertDatabaseHas('accommodations', [
            'id' => $room->id,
            'category_id' => $this->privateCategory->id,
        ]);

        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_update_cannot_use_another_accommodation_name(): void
    {
        $room = $this->room();

        $this->room([
            'name' => 'Another Existing Room',
        ]);

        $this->actingAs($this->admin)
            ->from(route('admin.accommodations.edit', $room))
            ->put(
                route('admin.accommodations.update', $room),
                $this->payload([
                    'name' => 'Another Existing Room',
                ])
            )
            ->assertSessionHasErrors('name');

        $this->assertDatabaseHas('accommodations', [
            'id' => $room->id,
            'name' => 'M5 Test Room',
        ]);
    }

    // ==========================================
    // ACCOMMODATION DELETION
    // ==========================================

    public function test_admin_can_delete_unused_accommodation(): void
    {
        $room = $this->room();

        $this->actingAs($this->admin)
            ->delete(route('admin.accommodations.destroy', $room))
            ->assertRedirect(route('admin.accommodations.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('accommodations', [
            'id' => $room->id,
        ]);
    }

    #[DataProvider('reservationStatuses')]
    public function test_reservation_history_prevents_deletion(
        string $status
    ): void {

        $allocated = in_array(
            $status,
            ['Pending', 'Approved', 'Completed'],
            true
        );

        $room = $this->room([
            'vacancies' => $allocated ? 3 : 4,
        ]);

        $reservation = $this->reservation($room, $status);

        $this->actingAs($this->admin)
            ->delete(route('admin.accommodations.destroy', $room))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('accommodations', [
            'id' => $room->id,
        ]);

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => $status,
        ]);
    }

    public static function reservationStatuses(): array
    {
        return [
            'pending' => ['Pending'],
            'approved' => ['Approved'],
            'rejected' => ['Rejected'],
            'cancelled' => ['Cancelled'],
            'completed' => ['Completed'],
        ];
    }

    public function test_deletion_rejects_unexplained_allocations(): void
    {
        $room = $this->room([
            'capacity' => 4,
            'vacancies' => 3,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.accommodations.destroy', $room))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('accommodations', [
            'id' => $room->id,
        ]);
    }

    // ==========================================
    // RESERVATION STATUS TRANSITIONS
    // ==========================================

    #[DataProvider('validTransitions')]
    public function test_valid_reservation_status_transition(
        string $current,
        string $next,
        int $expectedVacancies
    ): void {

        $room = $this->room([
            'capacity' => 4,
            'vacancies' => 3,
        ]);

        $reservation = $this->reservation($room, $current);

        $this->actingAs($this->admin)
            ->patch(
                route(
                    'admin.reservations.update-status',
                    $reservation
                ),
                ['status' => $next]
            )
            ->assertRedirect(
                route('admin.reservations.show', $reservation)
            )
            ->assertSessionHas('success');

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => $next,
        ]);

        $this->assertDatabaseHas('accommodations', [
            'id' => $room->id,
            'vacancies' => $expectedVacancies,
        ]);
    }

    public static function validTransitions(): array
    {
        return [
            'approve pending' => [
                'Pending', 'Approved', 3,
            ],
            'reject pending' => [
                'Pending', 'Rejected', 4,
            ],
            'cancel pending' => [
                'Pending', 'Cancelled', 4,
            ],
            'complete approved' => [
                'Approved', 'Completed', 3,
            ],
            'cancel approved' => [
                'Approved', 'Cancelled', 4,
            ],
        ];
    }

    #[DataProvider('invalidTransitions')]
    public function test_invalid_status_transition_is_rejected(
        string $current,
        string $next
    ): void {

        $allocated = in_array(
            $current,
            ['Pending', 'Approved', 'Completed'],
            true
        );

        $originalVacancies = $allocated ? 3 : 4;

        $room = $this->room([
            'vacancies' => $originalVacancies,
        ]);

        $reservation = $this->reservation($room, $current);

        $this->actingAs($this->admin)
            ->patch(
                route(
                    'admin.reservations.update-status',
                    $reservation
                ),
                ['status' => $next]
            )
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => $current,
        ]);

        $this->assertDatabaseHas('accommodations', [
            'id' => $room->id,
            'vacancies' => $originalVacancies,
        ]);
    }

    public static function invalidTransitions(): array
    {
        return [
            'reopen rejected' => [
                'Rejected', 'Approved',
            ],
            'reopen cancelled' => [
                'Cancelled', 'Pending',
            ],
            'cancel completed' => [
                'Completed', 'Cancelled',
            ],
            'reject approved' => [
                'Approved', 'Rejected',
            ],
            'complete pending' => [
                'Pending', 'Completed',
            ],
        ];
    }

    #[DataProvider('releaseStatuses')]
    public function test_duplicate_status_updates_restore_only_one_vacancy(
        string $status
    ): void {

        $room = $this->room([
            'capacity' => 4,
            'vacancies' => 2,
        ]);

        $reservation = $this->reservation($room);
        $this->reservation($room);

        $this->actingAs($this->admin);

        // Submit the same release request twice.
        for ($i = 0; $i < 2; $i++) {

            $this->patch(
                route(
                    'admin.reservations.update-status',
                    $reservation
                ),
                ['status' => $status]
            )->assertSessionHas('success');

        }

        $this->assertDatabaseHas('accommodations', [
            'id' => $room->id,
            'vacancies' => 3,
        ]);

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => $status,
        ]);
    }

    public static function releaseStatuses(): array
    {
        return [
            'duplicate rejection' => ['Rejected'],
            'duplicate cancellation' => ['Cancelled'],
        ];
    }

    public function test_unknown_status_is_rejected(): void
    {
        $room = $this->room(['vacancies' => 3]);
        $reservation = $this->reservation($room);

        $this->actingAs($this->admin)
            ->from(route('admin.reservations.show', $reservation))
            ->patch(
                route(
                    'admin.reservations.update-status',
                    $reservation
                ),
                ['status' => 'Unknown']
            )
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'Pending',
        ]);
    }

    public function test_inconsistent_inventory_is_rejected(): void
    {
        $room = $this->room([
            'capacity' => 4,
            'vacancies' => 4,
        ]);

        $reservation = $this->reservation($room);

        $this->actingAs($this->admin)
            ->patch(
                route(
                    'admin.reservations.update-status',
                    $reservation
                ),
                ['status' => 'Rejected']
            )
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('accommodations', [
            'id' => $room->id,
            'vacancies' => 4,
        ]);

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'Pending',
        ]);
    }

    public function test_failed_status_update_rolls_back_vacancy_restoration(): void
    {
        $room = $this->room([
            'capacity' => 4,
            'vacancies' => 3,
        ]);

        $reservation = $this->reservation($room);

        // Deliberately fail the reservation save
        // after the vacancy restoration is attempted.
        Reservation::saving(
            function (Reservation $model) use ($reservation) {

                if (
                    $model->id === $reservation->id &&
                    $model->isDirty('status')
                ) {
                    return false;
                }

            }
        );

        $this->actingAs($this->admin)
            ->patch(
                route(
                    'admin.reservations.update-status',
                    $reservation
                ),
                ['status' => 'Rejected']
            )
            ->assertSessionHas('error');

        // Both database records must remain unchanged.
        $this->assertDatabaseHas('accommodations', [
            'id' => $room->id,
            'vacancies' => 3,
        ]);

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'Pending',
        ]);
    }

    public function test_guest_cannot_update_reservation_status(): void
    {
        $room = $this->room(['vacancies' => 3]);
        $reservation = $this->reservation($room);

        $this->patch(
            route(
                'admin.reservations.update-status',
                $reservation
            ),
            ['status' => 'Rejected']
        )->assertRedirect(route('admin.login'));

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'Pending',
        ]);

        $this->assertDatabaseHas('accommodations', [
            'id' => $room->id,
            'vacancies' => 3,
        ]);
    }

    // ==========================================
    // JSON CATALOG WEB SERVICE
    // ==========================================

    public function test_public_catalog_returns_expected_json(): void
    {
        $room = $this->room();

        $this->getJson('/api/catalog')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertExactJson([
                'success' => true,
                'total' => 1,
                'data' => [
                    [
                        'id' => $room->id,
                        'name' => 'M5 Test Room',
                        'category' => 'Private Room',
                        'description' =>
                            'Temporary M5 test accommodation.',
                        'rental_rate' => '3500.00',
                        'capacity' => 4,
                        'vacancies' => 4,
                        'rental_unit' => 'Per room',
                        'available' => true,
                    ],
                ],
            ]);
    }

    public function test_api_includes_unavailable_accommodations(): void
    {
        $room = $this->room([
            'category_id' => $this->sharedCategory->id,
            'capacity' => 1,
            'vacancies' => 0,
        ]);

        $this->reservation($room);

        $this->getJson('/api/catalog')
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.vacancies', 0)
            ->assertJsonPath('data.0.available', false)
            ->assertJsonPath('data.0.rental_unit', 'Per bed space')
            ->assertDontSee('student@example.com')
            ->assertDontSee('09170000001')
            ->assertDontSee('M5 Test Student');
    }

    public function test_empty_catalog_returns_empty_json_array(): void
    {
        $this->getJson('/api/catalog')
            ->assertOk()
            ->assertExactJson([
                'success' => true,
                'total' => 0,
                'data' => [],
            ]);
    }

    public function test_catalog_api_is_read_only(): void
    {
        $this->postJson('/api/catalog', [])
            ->assertStatus(405);

        $this->putJson('/api/catalog', [])
            ->assertStatus(405);

        $this->patchJson('/api/catalog', [])
            ->assertStatus(405);

        $this->deleteJson('/api/catalog')
            ->assertStatus(405);
    }

    public function test_catalog_reflects_admin_crud_operations(): void
    {
        $this->actingAs($this->admin)
            ->post(
                route('admin.accommodations.store'),
                $this->payload()
            )
            ->assertSessionHas('success');

        $room = Accommodation::where(
            'name',
            'M5 Test Room'
        )->firstOrFail();

        $this->getJson('/api/catalog')
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.rental_rate', '3500.00')
            ->assertJsonPath('data.0.vacancies', 4);

        $this->put(
            route('admin.accommodations.update', $room),
            $this->payload([
                'rental_rate' => '4000.00',
                'capacity' => 5,
            ])
        )->assertSessionHas('success');

        $this->getJson('/api/catalog')
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.rental_rate', '4000.00')
            ->assertJsonPath('data.0.vacancies', 5);

        $this->delete(
            route('admin.accommodations.destroy', $room)
        )->assertSessionHas('success');

        $this->getJson('/api/catalog')
            ->assertJsonPath('total', 0)
            ->assertJsonCount(0, 'data');
    }

    // ==========================================
    // END-TO-END RESERVATION SYNCHRONIZATION
    // ==========================================

    public function test_reservation_and_rejection_update_public_catalog(): void
    {
        $room = $this->room([
            'capacity' => 1,
            'vacancies' => 1,
        ]);

        // Submit a reservation through the public form.
        $this->post(
            route('reservations.store', $room),
            [
                'student_name' => 'M5 End To End Student',
                'email' => 'endtoend@example.com',
                'contact_number' => '09170000002',
                'move_in_date' =>
                    now('Asia/Manila')->addDays(5)->toDateString(),
            ]
        )->assertRedirect()
         ->assertSessionHas('success');

        $reservation = Reservation::where(
            'accommodation_id',
            $room->id
        )->firstOrFail();

        $this->assertSame('Pending', $reservation->status);

        // The public reservation consumes the last vacancy.
        $this->getJson('/api/catalog')
            ->assertJsonPath('data.0.vacancies', 0)
            ->assertJsonPath('data.0.available', false);

        // Administrator rejects the reservation.
        $this->actingAs($this->admin)
            ->patch(
                route(
                    'admin.reservations.update-status',
                    $reservation
                ),
                ['status' => 'Rejected']
            )
            ->assertSessionHas('success');

        // The public API immediately reflects the restored space.
        $this->getJson('/api/catalog')
            ->assertJsonPath('data.0.vacancies', 1)
            ->assertJsonPath('data.0.available', true);

        // Sign out before checking public tracking.
        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('reservations.show', [
            'reference' => $reservation->reference_no,
        ]))
            ->assertOk()
            ->assertSee('Rejected')
            ->assertDontSee('endtoend@example.com')
            ->assertDontSee('09170000002');
    }
}

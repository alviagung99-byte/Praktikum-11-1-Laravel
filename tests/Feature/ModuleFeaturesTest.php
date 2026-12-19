<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Loans\Models\Loan;
use Tests\TestCase;

class ModuleFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_open_admin_user_management(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/users')
            ->assertForbidden();
    }

    public function test_registration_always_creates_a_regular_user(): void
    {
        $this->post('/register', [
            'name' => 'Anggota Baru',
            'email' => 'anggota@example.test',
            'password' => 'password-123',
            'password_confirmation' => 'password-123',
            'role' => 'admin',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'anggota@example.test',
            'role' => 'user',
        ]);
    }

    public function test_user_can_log_in_through_fortify(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.test',
            'password' => 'password-123',
        ]);

        $this->post('/login', [
            'email' => 'login@example.test',
            'password' => 'password-123',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_user_can_log_out_through_fortify(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_admin_cannot_remove_or_demote_their_own_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->put("/users/{$admin->id}", [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'user',
            'password' => '',
        ])->assertSessionHasErrors('role');

        $this->delete("/users/{$admin->id}")
            ->assertSessionHasErrors('user');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'admin',
        ]);
    }

    public function test_loan_ajax_endpoints_validate_and_return_the_users_loans(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->postJson('/api/loans', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'nama_peminjam',
                'judul_buku',
                'tanggal_pinjam',
                'status',
            ]);

        $this->postJson('/api/loans', [
            'nama_peminjam' => 'Anggota',
            'judul_buku' => 'Buku Contoh',
            'tanggal_pinjam' => '2026-11-21',
            'status' => 'Dipinjam',
            'bukti' => UploadedFile::fake()->create('terlalu-besar.pdf', 2049, 'application/pdf'),
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('bukti');

        $this->postJson('/api/loans', [
            'nama_peminjam' => 'Anggota',
            'judul_buku' => 'Buku Contoh',
            'tanggal_pinjam' => '2026-11-21',
            'tanggal_kembali' => null,
            'status' => 'Dipinjam',
        ])
            ->assertCreated()
            ->assertJsonPath('user_id', $user->id);

        $this->getJson('/api/loans')
            ->assertOk()
            ->assertJsonCount(1);
    }

    public function test_loan_proof_is_replaced_and_deleted_with_its_record(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        $loan = $this->postJson('/api/loans', [
            'nama_peminjam' => 'Anggota',
            'judul_buku' => 'Buku Contoh',
            'tanggal_pinjam' => '2026-11-21',
            'status' => 'Dipinjam',
            'bukti' => UploadedFile::fake()->create('bukti-lama.pdf', 10, 'application/pdf'),
        ])->assertCreated();

        $record = Loan::firstOrFail();
        $oldProof = $record->bukti;
        Storage::disk('public')->assertExists($oldProof);

        $this->postJson("/api/loans/{$record->id}", [
            'nama_peminjam' => 'Anggota',
            'judul_buku' => 'Buku Contoh',
            'tanggal_pinjam' => '2026-11-21',
            'status' => 'Dipinjam',
            'bukti' => UploadedFile::fake()->create('bukti-baru.pdf', 10, 'application/pdf'),
        ])->assertOk();

        $record->refresh();
        $newProof = $record->bukti;
        $this->assertNotSame($oldProof, $newProof);
        Storage::disk('public')->assertMissing($oldProof);
        Storage::disk('public')->assertExists($newProof);

        $this->deleteJson("/api/loans/{$record->id}")->assertOk();
        Storage::disk('public')->assertMissing($newProof);
    }
}

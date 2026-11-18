<?php

namespace Tests\Feature;

use App\Models\Pengajuan;
use App\Models\User;
use App\Notifications\PengajuanBaruNotification;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PengajuanStatusTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('notifications');
        Schema::dropIfExists('pengajuans');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->nullable();
            $table->string('email')->nullable();
            $table->string('password');
            $table->string('role')->default('staff');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->string('nama_staff')->nullable();
            $table->string('nama_barang');
            $table->unsignedInteger('jumlah');
            $table->decimal('harga_satuan', 12, 2)->default(0);
            $table->text('alasan')->nullable();
            $table->date('tanggal_pengajuan')->nullable();
            $table->string('status')->default('menunggu');
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function test_admin_can_approve_pending_request_with_a_message_to_the_submitter(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $staff = User::create([
            'name' => 'Staff',
            'username' => 'staff',
            'email' => 'staff@example.test',
            'password' => 'password',
            'role' => 'staff',
        ]);
        $pengajuan = Pengajuan::create([
            'user_id' => $staff->id,
            'nama_staff' => $staff->name,
            'nama_barang' => 'Kertas HVS',
            'jumlah' => 3,
            'harga_satuan' => 50000,
            'alasan' => 'Kebutuhan kantor',
            'status' => 'menunggu',
        ]);
        $pesan = 'Pengajuan disetujui. Silakan ke ruangan saya untuk mengambil barang.';

        $this->actingAs($staff)
            ->patch(route('pengajuan.status', $pengajuan), [
                'status' => 'Disetujui',
                'pesan' => $pesan,
            ])
            ->assertForbidden();

        $this->actingAs($admin)
            ->patch(route('pengajuan.status', $pengajuan), [
                'status' => 'Disetujui',
                'pesan' => $pesan,
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'status' => 'Disetujui',
        ]);
        $this->assertSame($pesan, $staff->notifications()->first()->data['pesan_admin']);
        $this->actingAs($staff)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee($pesan);
    }

    public function test_dashboard_shows_quick_actions_only_for_pending_requests(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $pending = Pengajuan::create([
            'nama_barang' => 'Kertas HVS',
            'jumlah' => 3,
            'status' => 'menunggu',
        ]);
        Pengajuan::create([
            'nama_barang' => 'Mouse',
            'jumlah' => 1,
            'status' => 'Ditolak',
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('approval-dialog-'.$pending->id)
            ->assertSee('Setuju')
            ->assertSee('Tolak')
            ->assertSee('Pengajuan disetujui. Silakan ke ruangan saya untuk mengambil barang.')
            ->assertDontSee('approval-dialog-2');
    }

    public function test_admin_can_delete_only_their_own_notification(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $otherAdmin = User::create([
            'name' => 'Other Admin',
            'username' => 'other-admin',
            'email' => 'other-admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $pengajuan = Pengajuan::create([
            'nama_barang' => 'Kertas HVS',
            'jumlah' => 3,
            'status' => 'menunggu',
        ]);
        $admin->notify(new PengajuanBaruNotification($pengajuan));
        $otherAdmin->notify(new PengajuanBaruNotification($pengajuan));
        $notificationId = $admin->notifications()->first()->id;
        $otherNotificationId = $otherAdmin->notifications()->first()->id;

        $this->actingAs($admin)
            ->delete(route('admin.notifications.destroy', $notificationId))
            ->assertRedirect();

        $this->assertDatabaseMissing('notifications', ['id' => $notificationId]);
        $this->assertDatabaseHas('notifications', ['id' => $otherNotificationId]);
    }

    public function test_staff_cannot_delete_notifications(): void
    {
        $staff = User::create([
            'name' => 'Staff',
            'username' => 'staff',
            'email' => 'staff@example.test',
            'password' => 'password',
            'role' => 'staff',
        ]);

        $this->actingAs($staff)
            ->delete(route('admin.notifications.destroy', 'notification-id'))
            ->assertForbidden();
    }

    public function test_admin_can_delete_a_single_request_from_the_monthly_recap(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $pengajuan = Pengajuan::create([
            'nama_barang' => 'Kertas HVS',
            'jumlah' => 3,
            'harga_satuan' => 50000,
            'tanggal_pengajuan' => '2026-10-29',
            'status' => 'menunggu',
        ]);
        $otherPengajuan = Pengajuan::create([
            'nama_barang' => 'Spidol',
            'jumlah' => 2,
            'tanggal_pengajuan' => '2026-10-29',
            'status' => 'menunggu',
        ]);

        $this->actingAs($admin)
            ->delete(route('rekap.destroy', $pengajuan), [
                'tahun' => 2026,
                'bulan' => 10,
                'tab' => 'bulanan',
            ])
            ->assertRedirect(route('rekap.index', ['tahun' => 2026, 'bulan' => 10, 'tab' => 'bulanan']))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('pengajuans', ['id' => $pengajuan->id]);
        $this->assertDatabaseHas('pengajuans', ['id' => $otherPengajuan->id]);
    }

    public function test_only_approved_requests_are_included_in_recap_queries(): void
    {
        Pengajuan::create([
            'nama_barang' => 'Belum Disetujui',
            'jumlah' => 1,
            'status' => 'menunggu',
        ]);
        Pengajuan::create([
            'nama_barang' => 'Ditolak',
            'jumlah' => 1,
            'status' => 'Ditolak',
        ]);
        $approved = Pengajuan::create([
            'nama_barang' => 'Disetujui',
            'jumlah' => 1,
            'status' => 'Disetujui',
        ]);
        $legacyApproved = Pengajuan::create([
            'nama_barang' => 'Status lama',
            'jumlah' => 1,
            'status' => ' selesai ',
        ]);

        $this->assertEqualsCanonicalizing(
            [$approved->id, $legacyApproved->id],
            Pengajuan::approved()->pluck('id')->all()
        );
    }
}

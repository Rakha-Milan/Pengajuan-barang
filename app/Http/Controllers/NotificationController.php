<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Tandai satu notifikasi yg udah dibaca dan diarahkan ke detail pengajuan
     */
    public function read(string $id)
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdmin()) {
            abort(403, 'Akses khusus admin.');
        }

        $notification = $user->notifications()->where('id', $id)->first();

        if ($notification) {
            if (is_null($notification->read_at)) {
                $notification->markAsRead();
            }

            $pengajuanId = $notification->data['pengajuan_id'] ?? null;
            if ($pengajuanId) {
                if ($pengajuan = Pengajuan::find($pengajuanId)) {
                    return redirect()->route('pengajuan.show', $pengajuan->id);
                }
            }
        }

        return redirect()->route('pengajuan.index')->with('success', 'Notifikasi telah dibuka.');
    }

    /**
     * tanda semua notifikasi telah dibaca
     */
    public function markAllAsRead(Request $request)
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdmin()) {
            abort(403, 'Akses khusus admin.');
        }

        $user->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi telah ditandai sebagai sudah dibaca.');
    }

    public function destroy(string $id)
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdmin()) {
            abort(403, 'Akses khusus admin.');
        }

        $notification = $user->notifications()->where('id', $id)->firstOrFail();
        $notification->delete();

        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }
}

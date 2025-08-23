<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // For BAAK - get all notifications
        if ($user->role === 'baak') {
            $notifications = $user->notifications()
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }
        // For others - only get specific notifications
        else {
            $notifications = $user->notifications()
                ->where(function($query) {
                    $query->whereJsonContains('data->type', 'peminjaman_status')
                        ->orWhereJsonContains('data->type', 'pengaduan_status')
                        ->orWhereJsonContains('data->type', 'saran_respon');
                })
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }

        return view($user->role . '.notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notification = DatabaseNotification::findOrFail($id);

        // Authorization check
        if ($notification->notifiable_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $notification->markAsRead();

        return redirect()->to($notification->data['action_url'] ?? route('home'));
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        return redirect()->back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca');
    }
}

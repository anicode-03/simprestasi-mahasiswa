<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index() {
        $user = Auth::user();
        $notifications = $user->notifications()->latest()->take(10)->get();
        $unreadCount = $user->unreadNotifications()->count();

        return response()->json([
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);

    }

    public function markAsRead(Request $request) {
        $request->validate(['ids' => 'required|array']);
        Auth::user()->notifications()
            ->whereIn('id', $request->ids)
            ->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }
}

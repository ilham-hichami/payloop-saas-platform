<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
   
    public function index(Request $request)
    {
        $companyId = $request->user()->company_id;

        $notifications = Notification::where('company_id', $companyId)
            ->latest()
            ->take(50)
            ->get();

        $unreadCount = Notification::where('company_id', $companyId)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count'  => $unreadCount,
        ]);
    }
    public function markAsRead(Request $request, $id)
    {
        $notif = Notification::where('company_id', $request->user()->company_id)
            ->findOrFail($id);

        $notif->update(['is_read' => true]);

        return response()->json([
            'message' => 'Notification marquée comme lue',
            'data'    => $notif,
        ]);
    }
    public function markAllAsRead(Request $request)
    {
        Notification::where('company_id', $request->user()->company_id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'message' => 'Toutes les notifications sont lues',
        ]);
    }
    
    public function destroy(Request $request, $id)
    {
        $notif = Notification::where('company_id', $request->user()->company_id)
            ->findOrFail($id);

        $notif->delete();

        return response()->json([
            'message' => 'Notification supprimée',
        ]);
    }
}
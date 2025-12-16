<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\WorkspaceNotification;
use App\Services\WorkspaceNotificationService;

class WorkspaceNotificationController extends Controller
{
    // Obtener todas las notificaciones del usuario
    public function index()
    {
        $notifications = Auth::user()
            ->workspaceNotifications()
            ->with(['job', 'relatedUser'])
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get()
            ->map(function($notification) {
                return [
                    'id' => $notification->id,
                    'type' => $notification->type,
                    'message' => $notification->message,
                    'job_id' => $notification->job_id,
                    'related_user' => $notification->relatedUser ? $notification->relatedUser->name : null,
                    'data' => $notification->data,
                    'read' => $notification->read,
                    'created_at' => $notification->created_at->diffForHumans()
                ];
            });

        $unreadCount = WorkspaceNotificationService::getUnreadCount(Auth::id());

        return response()->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unreadCount
        ]);
    }

    // Marcar una notificación como leída
    public function markAsRead($id)
    {
        $notification = Auth::user()
            ->workspaceNotifications()
            ->findOrFail($id);

        $notification->markAsRead();

        return response()->json([
            'success' => true,
            'message' => 'Notificación marcada como leída'
        ]);
    }

    // Marcar todas las notificaciones como leídas
    public function markAllAsRead()
    {
        Auth::user()
            ->workspaceNotifications()
            ->where('read', false)
            ->update([
                'read' => true,
                'read_at' => now()
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Todas las notificaciones marcadas como leídas'
        ]);
    }
}

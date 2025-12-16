<?php

namespace App\Services;

use App\Models\WorkspaceNotification;

class WorkspaceNotificationService
{
    /**
     * Notificar al cliente que el freelancer entregó el trabajo
     */
    public static function notifyCompletionRequest($job)
    {
        $notification = WorkspaceNotification::create([
            'user_id' => $job->client_id,
            'type' => 'completion_request',
            'job_id' => $job->id,
            'related_user_id' => $job->assigned_freelancer_id,
            'message' => "{$job->assignedFreelancer->name} ha entregado el trabajo '{$job->title}' y está pendiente de tu aprobación",
            'data' => [
                'job_title' => $job->title,
                'job_budget' => $job->budget,
                'freelancer_name' => $job->assignedFreelancer->name,
                'action_url' => "/workspace-cliente"
            ]
        ]);

        return $notification;
    }

    /**
     * Notificar al freelancer que el cliente solicitó correcciones
     */
    public static function notifyCorrectionsRequested($job, $message)
    {
        $notification = WorkspaceNotification::create([
            'user_id' => $job->assigned_freelancer_id,
            'type' => 'corrections_requested',
            'job_id' => $job->id,
            'related_user_id' => $job->client_id,
            'message' => "{$job->client->name} solicitó correcciones en el trabajo '{$job->title}'",
            'data' => [
                'job_title' => $job->title,
                'correction_message' => $message,
                'client_name' => $job->client->name,
                'action_url' => "/workspace-freelancer"
            ]
        ]);

        return $notification;
    }

    /**
     * Notificar al freelancer que el cliente aprobó el trabajo
     */
    public static function notifyJobApproved($job)
    {
        $notification = WorkspaceNotification::create([
            'user_id' => $job->assigned_freelancer_id,
            'type' => 'job_approved',
            'job_id' => $job->id,
            'related_user_id' => $job->client_id,
            'message' => "¡Felicidades! {$job->client->name} aprobó el trabajo '{$job->title}'",
            'data' => [
                'job_title' => $job->title,
                'job_budget' => $job->budget,
                'client_name' => $job->client->name,
                'action_url' => "/workspace-freelancer"
            ]
        ]);

        return $notification;
    }

    /**
     * Obtener notificaciones no leídas de un usuario
     */
    public static function getUnreadCount($userId)
    {
        return WorkspaceNotification::where('user_id', $userId)
            ->where('read', false)
            ->count();
    }
}

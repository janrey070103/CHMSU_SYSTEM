<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NotificationService
{
    public function sendNotification($userId, $type, $message, $link = null)
    {
        $id = (string) Str::uuid();

        // Format type (e.g., 'task_assigned' -> 'App\Notifications\TaskAssigned')
        $formattedType = 'App\Notifications\\' . str_replace(' ', '', ucwords(str_replace('_', ' ', $type)));

        DB::table('notifications')->insert([
            'id' => $id,
            'type' => $formattedType,
            'notifiable_type' => \App\Models\User::class,
            'notifiable_id' => $userId,
            'data' => json_encode([
                'type' => $type, // Store raw type string inside data for the JS poller
                'message' => $message,
                'link' => $link,
            ]),
            'read_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('notifications')->where('id', $id)->first();
    }

    public function markAsRead($id)
    {
        DB::table('notifications')
            ->where('id', $id)
            ->update(['read_at' => now()]);
    }
}


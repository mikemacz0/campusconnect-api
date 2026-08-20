<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * NotificationController
 *
 * Manages push notification data endpoints for the CampusConnect API.
 *
 * Note: Data is currently hardcoded for Module 9 demonstration purposes.
 * In Module 10, notifications will be stored in MySQL and filtered
 * per authenticated user using Eloquent.
 *
 * Endpoints:
 *   GET    /api/v1/notifications              → index()       List all notifications
 *   GET    /api/v1/notifications/{id}         → show()        Get single notification
 *   PATCH  /api/v1/notifications/{id}/read    → markAsRead()  Mark as read
 *   DELETE /api/v1/notifications/{id}         → destroy()     Delete notification
 */
class NotificationController extends Controller
{
    use ApiResponseTrait;

    /**
     * In-memory sample notification data.
     * Will be replaced by Eloquent queries in Module 10.
     */
    private function getSampleNotifications(): array
    {
        return [
            [
                'id'         => 1,
                'title'      => 'Enrollment Reminder',
                'message'    => 'Your enrollment deadline is on August 30. You have 3 subjects pending enrollment. Please complete your enrollment immediately to avoid being dropped from class lists.',
                'type'       => 'warning',
                'icon'       => 'school',
                'is_read'    => false,
                'action_url' => '/enrollment',
                'created_at' => '2025-08-10 08:00:00',
                'read_at'    => null,
            ],
            [
                'id'         => 2,
                'title'      => 'Event Reminder: IT Summit 2025',
                'message'    => 'The IT Summit 2025 you RSVPed for is tomorrow, September 22 at 8:00 AM. Location: College of IT Auditorium. Please bring your student ID.',
                'type'       => 'info',
                'icon'       => 'event',
                'is_read'    => false,
                'action_url' => '/events/2',
                'created_at' => '2025-09-21 07:00:00',
                'read_at'    => null,
            ],
            [
                'id'         => 3,
                'title'      => 'Grade Released: Mobile Computing',
                'message'    => 'Your grade for IT321 - Mobile Computing (Midterm) has been released. Log in to the student portal to view your grade.',
                'type'       => 'success',
                'icon'       => 'grade',
                'is_read'    => true,
                'action_url' => '/grades',
                'created_at' => '2025-08-15 14:30:00',
                'read_at'    => '2025-08-15 15:00:00',
            ],
            [
                'id'         => 4,
                'title'      => 'New Announcement: Foundation Week',
                'message'    => 'A new announcement has been posted: "Foundation Week Activities — August 18-22". Tap to read the full announcement.',
                'type'       => 'info',
                'icon'       => 'announcement',
                'is_read'    => false,
                'action_url' => '/announcements/3',
                'created_at' => '2025-08-07 10:00:00',
                'read_at'    => null,
            ],
            [
                'id'         => 5,
                'title'      => 'Campus WiFi Maintenance Tonight',
                'message'    => 'Reminder: Campus WiFi will be unavailable tonight (August 10) from 12:00 AM to 4:00 AM for scheduled maintenance. Please save your work.',
                'type'       => 'warning',
                'icon'       => 'wifi_off',
                'is_read'    => true,
                'action_url' => '/announcements/2',
                'created_at' => '2025-08-09 20:00:00',
                'read_at'    => '2025-08-09 20:45:00',
            ],
            [
                'id'         => 6,
                'title'      => 'Scholarship Application Open',
                'message'    => 'Scholarship applications for the 2nd Semester are now open. Submit your requirements at the Office of Student Services on or before September 15.',
                'type'       => 'info',
                'icon'       => 'star',
                'is_read'    => false,
                'action_url' => '/announcements/4',
                'created_at' => '2025-08-08 08:00:00',
                'read_at'    => null,
            ],
        ];
    }

    /**
     * GET /api/v1/notifications
     *
     * Return all notifications for the current user.
     * Unread notifications appear first.
     *
     * Query Parameters (optional):
     *   ?unread=true        — Show only unread notifications
     *   ?type=warning       — Filter by type (info, warning, success, alert)
     */
    public function index(Request $request): JsonResponse
    {
        $notifications = collect($this->getSampleNotifications());

        // Optional: filter by unread only
        if ($request->boolean('unread')) {
            $notifications = $notifications->where('is_read', false);
        }

        // Optional: filter by type
        if ($request->has('type')) {
            $notifications = $notifications->where('type', $request->query('type'));
        }

        // Sort: unread first, then by date descending
        $sorted = $notifications
            ->sortBy('is_read')
            ->sortByDesc('created_at')
            ->values()
            ->all();

        $unreadCount = collect($this->getSampleNotifications())
            ->where('is_read', false)
            ->count();

        return $this->successResponse(
            [
                'unread_count'  => $unreadCount,
                'notifications' => $sorted,
            ],
            'Notifications retrieved successfully.'
        );
    }

    /**
     * GET /api/v1/notifications/{id}
     *
     * Return a single notification by ID.
     */
    public function show(string $id): JsonResponse
    {
        $notifications = collect($this->getSampleNotifications());
        $notification  = $notifications->firstWhere('id', (int) $id);

        if (!$notification) {
            return $this->notFoundResponse('Notification');
        }

        return $this->successResponse(
            $notification,
            'Notification retrieved successfully.'
        );
    }

    /**
     * PATCH /api/v1/notifications/{id}/read
     *
     * Mark a specific notification as read.
     * Updates is_read to true and sets read_at timestamp.
     */
    public function markAsRead(string $id): JsonResponse
    {
        $notifications = collect($this->getSampleNotifications());
        $notification  = $notifications->firstWhere('id', (int) $id);

        if (!$notification) {
            return $this->notFoundResponse('Notification');
        }

        // Simulate marking as read
        $updatedNotification = array_merge($notification, [
            'is_read' => true,
            'read_at' => now()->toDateTimeString(),
        ]);

        return $this->successResponse(
            $updatedNotification,
            'Notification marked as read.'
        );
    }

    /**
     * DELETE /api/v1/notifications/{id}
     *
     * Delete a notification.
     */
    public function destroy(string $id): JsonResponse
    {
        $notifications = collect($this->getSampleNotifications());
        $notification  = $notifications->firstWhere('id', (int) $id);

        if (!$notification) {
            return $this->notFoundResponse('Notification');
        }

        return $this->successResponse(
            null,
            "Notification \"{$notification['title']}\" has been deleted."
        );
    }
}

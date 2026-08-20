<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * AnnouncementController
 *
 * Manages campus announcement endpoints for the CampusConnect API.
 *
 * Note: Data is currently hardcoded for Module 9 demonstration purposes.
 * In Module 10, all methods will query the MySQL database via Eloquent ORM.
 *
 * Endpoints:
 *   GET    /api/v1/announcements          → index()    List all announcements
 *   POST   /api/v1/announcements          → store()    Create new announcement
 *   GET    /api/v1/announcements/{id}     → show()     Get single announcement
 *   PUT    /api/v1/announcements/{id}     → update()   Update announcement
 *   DELETE /api/v1/announcements/{id}     → destroy()  Delete announcement
 */
class AnnouncementController extends Controller
{
    use ApiResponseTrait;

    /**
     * In-memory sample data.
     * This will be replaced by Eloquent model queries in Module 10.
     * Stored as a private method to keep the controller DRY.
     */
    private function getSampleAnnouncements(): array
    {
        return [
            [
                'id'          => 1,
                'title'       => 'Enrollment for Second Semester Now Open',
                'body'        => 'All students are advised that enrollment for the Second Semester of AY 2025-2026 is now open. Please log in to the student portal and complete your enrollment on or before the deadline. Late enrollment will incur additional fees.',
                'category'    => 'Academic',
                'priority'    => 'high',
                'is_pinned'   => true,
                'posted_by'   => 'Registrar\'s Office',
                'posted_at'   => '2025-08-01 08:00:00',
                'expires_at'  => '2025-08-30 23:59:59',
                'image_url'   => null,
            ],
            [
                'id'          => 2,
                'title'       => 'Campus WiFi Maintenance — August 10',
                'body'        => 'The campus-wide WiFi network will undergo scheduled maintenance on August 10, 2025 from 12:00 AM to 4:00 AM. Internet access will be temporarily unavailable during this period. Please plan accordingly and save all important work beforehand.',
                'category'    => 'IT Services',
                'priority'    => 'medium',
                'is_pinned'   => false,
                'posted_by'   => 'IT Department',
                'posted_at'   => '2025-08-05 09:00:00',
                'expires_at'  => '2025-08-10 04:00:00',
                'image_url'   => null,
            ],
            [
                'id'          => 3,
                'title'       => 'Foundation Week Activities — August 18-22',
                'body'        => 'Join us for a week-long celebration of our university\'s founding anniversary! Activities include the sports festival, cultural night, academic quiz bowl, food bazaar, and the grand alumni homecoming. All students are encouraged to participate.',
                'category'    => 'Events',
                'priority'    => 'medium',
                'is_pinned'   => true,
                'posted_by'   => 'Student Affairs Office',
                'posted_at'   => '2025-08-07 10:00:00',
                'expires_at'  => '2025-08-22 23:59:59',
                'image_url'   => null,
            ],
            [
                'id'          => 4,
                'title'       => 'Scholarship Application Period Open',
                'body'        => 'The Office of Student Services is now accepting scholarship applications for the Second Semester. Available scholarships include Academic Excellence, Financial Assistance, and Sports scholarships. Submit complete requirements at the OSS office.',
                'category'    => 'Financial Aid',
                'priority'    => 'high',
                'is_pinned'   => false,
                'posted_by'   => 'Office of Student Services',
                'posted_at'   => '2025-08-08 08:00:00',
                'expires_at'  => '2025-09-15 17:00:00',
                'image_url'   => null,
            ],
            [
                'id'          => 5,
                'title'       => 'Library Hours Extended During Exam Week',
                'body'        => 'In support of students during examination week (August 25-29), the university library will extend its operating hours to 6:00 AM - 10:00 PM Monday to Friday and 8:00 AM - 6:00 PM on weekends.',
                'category'    => 'Academic',
                'priority'    => 'low',
                'is_pinned'   => false,
                'posted_by'   => 'University Library',
                'posted_at'   => '2025-08-10 11:00:00',
                'expires_at'  => '2025-08-29 23:59:59',
                'image_url'   => null,
            ],
        ];
    }

    /**
     * GET /api/v1/announcements
     *
     * Return all announcements, with optional category filtering.
     * Pinned announcements appear first.
     *
     * Query Parameters (optional):
     *   ?category=Academic   — Filter by category
     *   ?pinned=true         — Show only pinned announcements
     */
    public function index(Request $request): JsonResponse
    {
        $announcements = collect($this->getSampleAnnouncements());

        // Optional: filter by category
        if ($request->has('category')) {
            $announcements = $announcements->where('category', $request->query('category'));
        }

        // Optional: filter pinned only
        if ($request->boolean('pinned')) {
            $announcements = $announcements->where('is_pinned', true);
        }

        // Sort: pinned first, then by date descending
        $sorted = $announcements
            ->sortByDesc('is_pinned')
            ->values()
            ->all();

        return $this->successResponse(
            $sorted,
            'Announcements retrieved successfully.'
        );
    }

    /**
     * POST /api/v1/announcements
     *
     * Create a new campus announcement.
     * In a real application, this would be restricted to admin/faculty roles.
     *
     * Request Body (JSON):
     * {
     *   "title": "New Announcement",
     *   "body": "Announcement details here...",
     *   "category": "Academic",
     *   "priority": "medium",
     *   "is_pinned": false,
     *   "expires_at": "2025-09-01 23:59:59"
     * }
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'      => ['required', 'string', 'max:255'],
            'body'       => ['required', 'string'],
            'category'   => ['required', 'string', 'max:100'],
            'priority'   => ['nullable', 'in:low,medium,high'],
            'is_pinned'  => ['nullable', 'boolean'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        // Simulate saving — will persist to DB in Module 10
        $newAnnouncement = [
            'id'         => 6,   // Auto-increment in real DB
            'title'      => $validated['title'],
            'body'       => $validated['body'],
            'category'   => $validated['category'],
            'priority'   => $validated['priority']  ?? 'medium',
            'is_pinned'  => $validated['is_pinned'] ?? false,
            'posted_by'  => $request->user()->name,
            'posted_at'  => now()->toDateTimeString(),
            'expires_at' => $validated['expires_at'] ?? null,
            'image_url'  => null,
        ];

        return $this->createdResponse(
            $newAnnouncement,
            'Announcement created successfully.'
        );
    }

    /**
     * GET /api/v1/announcements/{id}
     *
     * Return a single announcement by ID.
     */
    public function show(string $id): JsonResponse
    {
        $announcements  = collect($this->getSampleAnnouncements());
        $announcement   = $announcements->firstWhere('id', (int) $id);

        if (!$announcement) {
            return $this->notFoundResponse('Announcement');
        }

        return $this->successResponse(
            $announcement,
            'Announcement retrieved successfully.'
        );
    }

    /**
     * PUT /api/v1/announcements/{id}
     *
     * Update an existing announcement.
     * Uses 'sometimes' validation — only validates fields that are present.
     *
     * Request Body (partial update allowed):
     * {
     *   "title": "Updated Title",
     *   "is_pinned": true
     * }
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $announcements = collect($this->getSampleAnnouncements());
        $announcement  = $announcements->firstWhere('id', (int) $id);

        if (!$announcement) {
            return $this->notFoundResponse('Announcement');
        }

        $validated = $request->validate([
            'title'      => ['sometimes', 'string', 'max:255'],
            'body'       => ['sometimes', 'string'],
            'category'   => ['sometimes', 'string', 'max:100'],
            'priority'   => ['sometimes', 'in:low,medium,high'],
            'is_pinned'  => ['sometimes', 'boolean'],
            'expires_at' => ['sometimes', 'nullable', 'date'],
        ]);

        // Merge changes into existing announcement
        $updatedAnnouncement = array_merge($announcement, $validated);

        return $this->successResponse(
            $updatedAnnouncement,
            'Announcement updated successfully.'
        );
    }

    /**
     * DELETE /api/v1/announcements/{id}
     *
     * Delete an announcement.
     * Returns 200 with a success message (no data).
     */
    public function destroy(string $id): JsonResponse
    {
        $announcements = collect($this->getSampleAnnouncements());
        $announcement  = $announcements->firstWhere('id', (int) $id);

        if (!$announcement) {
            return $this->notFoundResponse('Announcement');
        }

        // Simulate deletion
        return $this->successResponse(
            null,
            "Announcement \"{$announcement['title']}\" has been deleted successfully."
        );
    }
}

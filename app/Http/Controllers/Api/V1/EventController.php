<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * EventController
 *
 * Manages campus event endpoints for the CampusConnect API.
 *
 * Note: Data is currently hardcoded for Module 9 demonstration purposes.
 * In Module 10, all methods will query the MySQL database via Eloquent ORM.
 *
 * Endpoints:
 *   GET    /api/v1/events               → index()    List all events
 *   POST   /api/v1/events               → store()    Create a new event
 *   GET    /api/v1/events/{id}          → show()     Get single event
 *   PUT    /api/v1/events/{id}          → update()   Update an event
 *   DELETE /api/v1/events/{id}          → destroy()  Delete an event
 *   POST   /api/v1/events/{id}/rsvp     → rsvp()     RSVP to an event
 */
class EventController extends Controller
{
    use ApiResponseTrait;

    /**
     * In-memory sample event data.
     * Will be replaced by Eloquent queries in Module 10.
     */
    private function getSampleEvents(): array
    {
        return [
            [
                'id'             => 1,
                'title'          => 'University Foundation Week 2025',
                'description'    => 'Annual week-long celebration of the university\'s founding anniversary, featuring sports, cultural performances, academic competitions, and a grand alumni homecoming night.',
                'location'       => 'Main Campus Grounds & Gymnasium',
                'date'           => '2025-08-18',
                'time_start'     => '08:00:00',
                'time_end'       => '22:00:00',
                'category'       => 'University Event',
                'status'         => 'upcoming',
                'capacity'       => 2000,
                'rsvp_count'     => 847,
                'is_free'        => true,
                'registration_deadline' => '2025-08-15',
                'organizer'      => 'Student Affairs Office',
                'contact_email'  => 'sao@university.edu',
                'image_url'      => null,
                'tags'           => ['culture', 'sports', 'community'],
            ],
            [
                'id'             => 2,
                'title'          => 'IT Summit 2025: AI in the Real World',
                'description'    => 'The annual IT Summit returns with the theme "AI in the Real World." Featuring keynote speakers from leading tech companies, panel discussions, live demos, and networking opportunities for IT students and professionals.',
                'location'       => 'College of IT Auditorium, Building C',
                'date'           => '2025-09-22',
                'time_start'     => '08:00:00',
                'time_end'       => '17:00:00',
                'category'       => 'Academic',
                'status'         => 'upcoming',
                'capacity'       => 300,
                'rsvp_count'     => 178,
                'is_free'        => true,
                'registration_deadline' => '2025-09-20',
                'organizer'      => 'College of Information Technology',
                'contact_email'  => 'it.dept@university.edu',
                'image_url'      => null,
                'tags'           => ['technology', 'AI', 'networking', 'academic'],
            ],
            [
                'id'             => 3,
                'title'          => 'Campus Job Fair 2025',
                'description'    => 'Connect with recruiters from over 50 companies across various industries. Bring your resume, dress professionally, and be ready for on-the-spot interviews. Open to all graduating students and alumni.',
                'location'       => 'Student Center, Ground Floor',
                'date'           => '2025-10-05',
                'time_start'     => '09:00:00',
                'time_end'       => '16:00:00',
                'category'       => 'Career',
                'status'         => 'upcoming',
                'capacity'       => 500,
                'rsvp_count'     => 312,
                'is_free'        => true,
                'registration_deadline' => '2025-10-03',
                'organizer'      => 'Career Development & Placement Center',
                'contact_email'  => 'careers@university.edu',
                'image_url'      => null,
                'tags'           => ['career', 'employment', 'networking'],
            ],
            [
                'id'             => 4,
                'title'          => 'Research Paper Writing Workshop',
                'description'    => 'A hands-on workshop designed to help students develop their academic research and paper writing skills. Topics include research methodology, APA citation, thesis structure, and anti-plagiarism guidelines.',
                'location'       => 'Library Conference Room, 3rd Floor',
                'date'           => '2025-09-10',
                'time_start'     => '13:00:00',
                'time_end'       => '17:00:00',
                'category'       => 'Academic',
                'status'         => 'upcoming',
                'capacity'       => 50,
                'rsvp_count'     => 48,
                'is_free'        => true,
                'registration_deadline' => '2025-09-08',
                'organizer'      => 'Research and Development Center',
                'contact_email'  => 'rdc@university.edu',
                'image_url'      => null,
                'tags'           => ['research', 'academic', 'workshop'],
            ],
            [
                'id'             => 5,
                'title'          => 'Mental Health Awareness Seminar',
                'description'    => 'A free seminar on student mental health and wellness, featuring licensed counselors and psychologists. Topics include stress management, academic burnout, anxiety, and available campus counseling resources.',
                'location'       => 'Health Services Center, Seminar Hall',
                'date'           => '2025-09-05',
                'time_start'     => '10:00:00',
                'time_end'       => '12:00:00',
                'category'       => 'Health & Wellness',
                'status'         => 'upcoming',
                'capacity'       => 100,
                'rsvp_count'     => 76,
                'is_free'        => true,
                'registration_deadline' => '2025-09-03',
                'organizer'      => 'Guidance and Counseling Center',
                'contact_email'  => 'guidance@university.edu',
                'image_url'      => null,
                'tags'           => ['health', 'wellness', 'mental-health'],
            ],
        ];
    }

    /**
     * GET /api/v1/events
     *
     * Return all upcoming events with optional filtering.
     *
     * Query Parameters (optional):
     *   ?category=Academic          — Filter by category
     *   ?status=upcoming            — Filter by status (upcoming, ongoing, past)
     *   ?free=true                  — Show only free events
     */
    public function index(Request $request): JsonResponse
    {
        $events = collect($this->getSampleEvents());

        // Optional filters
        if ($request->has('category')) {
            $events = $events->where('category', $request->query('category'));
        }

        if ($request->has('status')) {
            $events = $events->where('status', $request->query('status'));
        }

        if ($request->boolean('free')) {
            $events = $events->where('is_free', true);
        }

        // Sort by date ascending (soonest first)
        $sorted = $events->sortBy('date')->values()->all();

        return $this->successResponse(
            $sorted,
            'Events retrieved successfully.'
        );
    }

    /**
     * POST /api/v1/events
     *
     * Create a new campus event.
     *
     * Request Body (JSON):
     * {
     *   "title": "New Event",
     *   "description": "Event description...",
     *   "location": "Building A, Room 101",
     *   "date": "2025-11-01",
     *   "time_start": "09:00:00",
     *   "time_end": "17:00:00",
     *   "category": "Academic",
     *   "capacity": 100,
     *   "is_free": true
     * }
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'                   => ['required', 'string', 'max:255'],
            'description'             => ['required', 'string'],
            'location'                => ['required', 'string', 'max:255'],
            'date'                    => ['required', 'date', 'after_or_equal:today'],
            'time_start'              => ['required', 'date_format:H:i:s'],
            'time_end'                => ['required', 'date_format:H:i:s', 'after:time_start'],
            'category'                => ['required', 'string', 'max:100'],
            'capacity'                => ['required', 'integer', 'min:1'],
            'is_free'                 => ['nullable', 'boolean'],
            'registration_deadline'   => ['nullable', 'date', 'before_or_equal:date'],
        ]);

        $newEvent = array_merge($validated, [
            'id'                => 6,
            'status'            => 'upcoming',
            'rsvp_count'        => 0,
            'is_free'           => $validated['is_free'] ?? true,
            'organizer'         => $request->user()->name,
            'contact_email'     => $request->user()->email,
            'image_url'         => null,
            'tags'              => [],
        ]);

        return $this->createdResponse(
            $newEvent,
            'Event created successfully.'
        );
    }

    /**
     * GET /api/v1/events/{id}
     *
     * Return a single event by ID with full details.
     */
    public function show(string $id): JsonResponse
    {
        $events = collect($this->getSampleEvents());
        $event  = $events->firstWhere('id', (int) $id);

        if (!$event) {
            return $this->notFoundResponse('Event');
        }

        // Add availability info
        $event['seats_available'] = $event['capacity'] - $event['rsvp_count'];
        $event['is_full']         = $event['rsvp_count'] >= $event['capacity'];

        return $this->successResponse(
            $event,
            'Event retrieved successfully.'
        );
    }

    /**
     * PUT /api/v1/events/{id}
     *
     * Update an existing event.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $events = collect($this->getSampleEvents());
        $event  = $events->firstWhere('id', (int) $id);

        if (!$event) {
            return $this->notFoundResponse('Event');
        }

        $validated = $request->validate([
            'title'                 => ['sometimes', 'string', 'max:255'],
            'description'           => ['sometimes', 'string'],
            'location'              => ['sometimes', 'string', 'max:255'],
            'date'                  => ['sometimes', 'date'],
            'time_start'            => ['sometimes', 'date_format:H:i:s'],
            'time_end'              => ['sometimes', 'date_format:H:i:s'],
            'category'              => ['sometimes', 'string', 'max:100'],
            'capacity'              => ['sometimes', 'integer', 'min:1'],
            'status'                => ['sometimes', 'in:upcoming,ongoing,past,cancelled'],
            'is_free'               => ['sometimes', 'boolean'],
            'registration_deadline' => ['sometimes', 'nullable', 'date'],
        ]);

        $updatedEvent = array_merge($event, $validated);

        return $this->successResponse(
            $updatedEvent,
            'Event updated successfully.'
        );
    }

    /**
     * DELETE /api/v1/events/{id}
     *
     * Delete a campus event.
     */
    public function destroy(string $id): JsonResponse
    {
        $events = collect($this->getSampleEvents());
        $event  = $events->firstWhere('id', (int) $id);

        if (!$event) {
            return $this->notFoundResponse('Event');
        }

        return $this->successResponse(
            null,
            "Event \"{$event['title']}\" has been deleted successfully."
        );
    }

    /**
     * POST /api/v1/events/{id}/rsvp
     *
     * Register the current user for an event (RSVP).
     * In Module 10, this will create a pivot record in an
     * event_user table and check for duplicate RSVPs.
     */
    public function rsvp(Request $request, string $id): JsonResponse
    {
        $events = collect($this->getSampleEvents());
        $event  = $events->firstWhere('id', (int) $id);

        if (!$event) {
            return $this->notFoundResponse('Event');
        }

        // Check if event is already full
        if ($event['rsvp_count'] >= $event['capacity']) {
            return $this->errorResponse(
                'This event is fully booked. No more slots are available.',
                409   // 409 Conflict
            );
        }

        // Check if registration deadline has passed
        if (
            isset($event['registration_deadline']) &&
            now()->gt(\Carbon\Carbon::parse($event['registration_deadline']))
        ) {
            return $this->errorResponse(
                'The registration deadline for this event has already passed.',
                422
            );
        }

        $user = $request->user();

        // Simulate successful RSVP
        return $this->createdResponse(
            [
                'rsvp_id'       => rand(100, 999),   // Will be real DB ID in Module 10
                'event_id'      => (int) $id,
                'event_title'   => $event['title'],
                'event_date'    => $event['date'],
                'event_time'    => $event['time_start'],
                'event_location'=> $event['location'],
                'user_id'       => $user->id,
                'user_name'     => $user->name,
                'user_email'    => $user->email,
                'rsvp_at'       => now()->toDateTimeString(),
                'status'        => 'confirmed',
            ],
            "RSVP confirmed! You are registered for \"{$event['title']}\"."
        );
    }
}

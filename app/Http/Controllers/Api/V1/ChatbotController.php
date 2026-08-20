<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ChatbotController
 *
 * Manages AI chatbot interactions for the CampusConnect API.
 *
 * Current Status (Module 9):
 *   This controller returns a structured placeholder response so the
 *   Flutter app can be built around the expected response format.
 *
 * Module 16+ Enhancement:
 *   This controller will be connected to the OpenAI or Gemini API to
 *   provide intelligent, context-aware responses about campus services,
 *   enrollment procedures, schedules, and general student queries.
 *
 * Endpoints:
 *   POST /api/v1/chatbot    → chat()    Send a message and receive a response
 */
class ChatbotController extends Controller
{
    use ApiResponseTrait;

    /**
     * Keyword-to-response mapping for the simple rule-based chatbot.
     * This will be replaced by real AI in Module 16.
     */
    private array $responses = [
        // Enrollment queries
        'enrollment' => [
            'keywords' => ['enroll', 'enrollment', 'register', 'registration', 'subject', 'add subject'],
            'response' => 'Enrollment for the 1st Semester AY 2025-2026 is currently OPEN. The deadline is August 30, 2025. You can enroll through the Student Portal at portal.university.edu or visit the Registrar\'s Office at Building A, Ground Floor, from 8:00 AM to 5:00 PM, Monday to Friday.',
        ],
        // Schedule queries
        'schedule' => [
            'keywords' => ['schedule', 'class', 'subject', 'timetable', 'time', 'room'],
            'response' => 'You can view your class schedule in the "Schedule" tab of the CampusConnect app. Your schedule shows all enrolled subjects, instructors, room assignments, and class times for the current semester.',
        ],
        // Events queries
        'events' => [
            'keywords' => ['event', 'activity', 'seminar', 'workshop', 'summit', 'foundation week'],
            'response' => 'Upcoming campus events are listed in the "Events" section of the app. You can filter by category (Academic, Sports, Cultural, Career) and RSVP directly from the app. Check out the IT Summit 2025 on September 22 and the Campus Job Fair on October 5!',
        ],
        // Scholarship queries
        'scholarship' => [
            'keywords' => ['scholarship', 'financial aid', 'grant', 'allowance', 'stipend'],
            'response' => 'Scholarship applications for the 2nd Semester are now open until September 15, 2025. Available scholarships include: Academic Excellence Scholarship, Financial Assistance Grant, and Sports Scholarship. Submit complete requirements to the Office of Student Services (OSS) at Building B, 2nd Floor.',
        ],
        // Library queries
        'library' => [
            'keywords' => ['library', 'book', 'borrow', 'reading', 'librarian', 'research'],
            'response' => 'The University Library is open Monday-Friday, 7:00 AM - 9:00 PM, and Saturday 8:00 AM - 5:00 PM. During exam weeks, hours are extended. You can borrow up to 3 books for 7 days. For online resources, visit library.university.edu using your student credentials.',
        ],
        // WiFi queries
        'wifi' => [
            'keywords' => ['wifi', 'internet', 'network', 'connection', 'password', 'connect'],
            'response' => 'Campus WiFi networks available to students: (1) UNIV-Student — use your student ID and portal password. (2) UNIV-Lab — available in all computer laboratories. For connection issues, contact the IT Help Desk at Building C, Room 101 or email helpdesk@university.edu.',
        ],
        // Grades queries
        'grades' => [
            'keywords' => ['grade', 'grades', 'score', 'result', 'pass', 'fail', 'gpa'],
            'response' => 'Your grades are available in the Student Portal at portal.university.edu. Midterm grades are typically released 2 weeks after the midterm examination period. Final grades are released within 1 week after the final exam. Contact your subject instructor directly for grade concerns.',
        ],
        // Counseling queries
        'counseling' => [
            'keywords' => ['counseling', 'mental health', 'stress', 'anxiety', 'guidance', 'counselor', 'psychology'],
            'response' => 'The Guidance and Counseling Center offers free counseling services to all students. Walk-in consultations are accepted Monday-Friday, 8:00 AM - 5:00 PM at Building D, Room 203. You can also book an appointment through the app. Remember: asking for help is a sign of strength.',
        ],
        // Greeting
        'greeting' => [
            'keywords' => ['hello', 'hi', 'hey', 'good morning', 'good afternoon', 'good evening'],
            'response' => 'Hello! I\'m Campus, your CampusConnect AI assistant. I can help you with enrollment, schedules, events, scholarships, library services, WiFi, grades, and more. What can I help you with today?',
        ],
        // Thank you
        'thanks' => [
            'keywords' => ['thank', 'thanks', 'thank you', 'salamat', 'appreciate'],
            'response' => 'You\'re welcome! Is there anything else I can help you with? Remember, you can also check the Announcements and Events sections of CampusConnect for the latest campus updates.',
        ],
    ];

    /**
     * POST /api/v1/chatbot
     *
     * Process a student message and return an AI/rule-based response.
     * In Module 16, this will send the message to OpenAI/Gemini and
     * return a dynamically generated response.
     *
     * Request Body (JSON):
     * {
     *   "message": "When is the enrollment deadline?",
     *   "conversation_id": "optional-uuid-for-multi-turn"
     * }
     */
    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message'         => ['required', 'string', 'max:1000'],
            'conversation_id' => ['nullable', 'string', 'max:100'],
        ]);

        $userMessage = strtolower(trim($validated['message']));
        $botReply    = $this->getRuleBasedResponse($userMessage);

        // Simulate processing time (will be real API call in Module 16)
        $processingTime = rand(200, 800); // milliseconds

        return $this->successResponse(
            [
                'conversation_id'   => $validated['conversation_id'] ?? uniqid('conv_', true),
                'user_message'      => $validated['message'],
                'bot_response'      => $botReply,
                'bot_name'          => 'Campus',
                'bot_avatar'        => null,
                'response_at'       => now()->toDateTimeString(),
                'processing_ms'     => $processingTime,
                'powered_by'        => 'Rule-based (AI integration coming in Module 16)',
                'suggestions'       => $this->getFollowUpSuggestions($userMessage),
            ],
            'Response generated successfully.'
        );
    }

    /**
     * Match user input to a predefined response using keyword matching.
     * This is the simple rule-based engine used before AI integration.
     */
    private function getRuleBasedResponse(string $message): string
    {
        foreach ($this->responses as $topic => $data) {
            foreach ($data['keywords'] as $keyword) {
                if (str_contains($message, $keyword)) {
                    return $data['response'];
                }
            }
        }

        // Default fallback response
        return "I'm sorry, I didn't quite understand your question. Here are some things I can help you with:\n\n"
            . "📚 Enrollment deadlines and procedures\n"
            . "📅 Class schedules and room assignments\n"
            . "🎉 Campus events and activities\n"
            . "🏆 Scholarship applications\n"
            . "📖 Library services and hours\n"
            . "📶 Campus WiFi and IT support\n"
            . "📊 Grade inquiries\n"
            . "💚 Guidance and counseling services\n\n"
            . "Please try asking about one of the topics above, or visit the Registrar's Office for specific concerns.";
    }

    /**
     * Generate follow-up question suggestions based on the user's message.
     * Helps guide the conversation and improves UX in the Flutter app.
     */
    private function getFollowUpSuggestions(string $message): array
    {
        if (str_contains($message, 'enroll')) {
            return [
                'What are the enrollment requirements?',
                'Where is the Registrar\'s Office?',
                'How do I check my enrolled subjects?',
            ];
        }

        if (str_contains($message, 'event') || str_contains($message, 'activity')) {
            return [
                'How do I RSVP to an event?',
                'Are there any free events this month?',
                'What is happening this week?',
            ];
        }

        if (str_contains($message, 'grade') || str_contains($message, 'score')) {
            return [
                'When are final grades released?',
                'How do I contact my instructor?',
                'What is the passing grade?',
            ];
        }

        // Default suggestions
        return [
            'What events are happening this week?',
            'When is the enrollment deadline?',
            'How do I connect to campus WiFi?',
        ];
    }
}

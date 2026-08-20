<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ScheduleController
 *
 * Manages student class schedule endpoints for the CampusConnect API.
 *
 * Note: Data is currently hardcoded for Module 9 demonstration purposes.
 * In Module 10, schedules will be fetched from the MySQL database
 * and filtered per authenticated student.
 *
 * Endpoints:
 *   GET /api/v1/schedules    → index()    Get authenticated student's schedule
 */
class ScheduleController extends Controller
{
    use ApiResponseTrait;

    /**
     * GET /api/v1/schedules
     *
     * Return the authenticated student's weekly class schedule.
     * Organized by day for easy rendering in the Flutter calendar widget.
     *
     * Query Parameters (optional):
     *   ?day=Monday     — Filter by specific day
     *   ?semester=2     — Specify semester (for future use)
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        // Weekly schedule data
        // In Module 10, this will be: Schedule::where('student_id', $user->id)->get()
        $schedule = [
            'student' => [
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'student_id' => $user->student_id ?? '2021-00123',
                'course'     => 'Bachelor of Science in Information Technology',
                'year_level' => '3rd Year',
                'section'    => 'BSIT-3A',
                'semester'   => '1st Semester, AY 2025-2026',
            ],
            'weekly_schedule' => [
                [
                    'day'     => 'Monday',
                    'day_code' => 'MON',
                    'classes' => [
                        [
                            'id'          => 1,
                            'subject_code'=> 'IT321',
                            'subject_name'=> 'Mobile Computing',
                            'section'     => 'BSIT-3A',
                            'instructor'  => 'Prof. Maria Santos',
                            'room'        => 'IT Lab 3, Building C',
                            'time_start'  => '07:30',
                            'time_end'    => '09:00',
                            'type'        => 'Lecture/Laboratory',
                            'units'       => 3,
                        ],
                        [
                            'id'          => 2,
                            'subject_code'=> 'IT322',
                            'subject_name'=> 'Web Systems and Technologies',
                            'section'     => 'BSIT-3A',
                            'instructor'  => 'Prof. Jose Reyes',
                            'room'        => 'IT Lab 1, Building C',
                            'time_start'  => '09:00',
                            'time_end'    => '10:30',
                            'type'        => 'Lecture/Laboratory',
                            'units'       => 3,
                        ],
                        [
                            'id'          => 3,
                            'subject_code'=> 'GE101',
                            'subject_name'=> 'Purposive Communication',
                            'section'     => 'BSIT-3A',
                            'instructor'  => 'Prof. Ana Dizon',
                            'room'        => 'Room 201, Building A',
                            'time_start'  => '13:00',
                            'time_end'    => '14:30',
                            'type'        => 'Lecture',
                            'units'       => 3,
                        ],
                    ],
                ],
                [
                    'day'      => 'Tuesday',
                    'day_code' => 'TUE',
                    'classes'  => [
                        [
                            'id'          => 4,
                            'subject_code'=> 'IT323',
                            'subject_name'=> 'Information Assurance and Security',
                            'section'     => 'BSIT-3A',
                            'instructor'  => 'Prof. Carlos Mendoza',
                            'room'        => 'Room 305, Building B',
                            'time_start'  => '10:30',
                            'time_end'    => '12:00',
                            'type'        => 'Lecture',
                            'units'       => 3,
                        ],
                        [
                            'id'          => 5,
                            'subject_code'=> 'IT324',
                            'subject_name'=> 'System Integration and Architecture',
                            'section'     => 'BSIT-3A',
                            'instructor'  => 'Prof. Lorna Cruz',
                            'room'        => 'Room 302, Building B',
                            'time_start'  => '13:00',
                            'time_end'    => '14:30',
                            'type'        => 'Lecture',
                            'units'       => 3,
                        ],
                    ],
                ],
                [
                    'day'      => 'Wednesday',
                    'day_code' => 'WED',
                    'classes'  => [
                        [
                            'id'          => 1,
                            'subject_code'=> 'IT321',
                            'subject_name'=> 'Mobile Computing',
                            'section'     => 'BSIT-3A',
                            'instructor'  => 'Prof. Maria Santos',
                            'room'        => 'IT Lab 3, Building C',
                            'time_start'  => '07:30',
                            'time_end'    => '09:00',
                            'type'        => 'Lecture/Laboratory',
                            'units'       => 3,
                        ],
                        [
                            'id'          => 6,
                            'subject_code'=> 'PE302',
                            'subject_name'=> 'Physical Education 3',
                            'section'     => 'BSIT-3A',
                            'instructor'  => 'Coach Ramon Villanueva',
                            'room'        => 'University Gymnasium',
                            'time_start'  => '15:00',
                            'time_end'    => '16:30',
                            'type'        => 'Laboratory',
                            'units'       => 2,
                        ],
                    ],
                ],
                [
                    'day'      => 'Thursday',
                    'day_code' => 'THU',
                    'classes'  => [
                        [
                            'id'          => 4,
                            'subject_code'=> 'IT323',
                            'subject_name'=> 'Information Assurance and Security',
                            'section'     => 'BSIT-3A',
                            'instructor'  => 'Prof. Carlos Mendoza',
                            'room'        => 'IT Lab 2, Building C',
                            'time_start'  => '10:30',
                            'time_end'    => '12:00',
                            'type'        => 'Laboratory',
                            'units'       => 3,
                        ],
                        [
                            'id'          => 7,
                            'subject_code'=> 'IT325',
                            'subject_name'=> 'Capstone Project 1',
                            'section'     => 'BSIT-3A',
                            'instructor'  => 'Prof. Maria Santos',
                            'room'        => 'IT Lab 4, Building C',
                            'time_start'  => '13:00',
                            'time_end'    => '16:00',
                            'type'        => 'Laboratory',
                            'units'       => 3,
                        ],
                    ],
                ],
                [
                    'day'      => 'Friday',
                    'day_code' => 'FRI',
                    'classes'  => [
                        [
                            'id'          => 2,
                            'subject_code'=> 'IT322',
                            'subject_name'=> 'Web Systems and Technologies',
                            'section'     => 'BSIT-3A',
                            'instructor'  => 'Prof. Jose Reyes',
                            'room'        => 'IT Lab 1, Building C',
                            'time_start'  => '09:00',
                            'time_end'    => '10:30',
                            'type'        => 'Laboratory',
                            'units'       => 3,
                        ],
                        [
                            'id'          => 3,
                            'subject_code'=> 'GE101',
                            'subject_name'=> 'Purposive Communication',
                            'section'     => 'BSIT-3A',
                            'instructor'  => 'Prof. Ana Dizon',
                            'room'        => 'Room 201, Building A',
                            'time_start'  => '10:30',
                            'time_end'    => '12:00',
                            'type'        => 'Lecture',
                            'units'       => 3,
                        ],
                    ],
                ],
                [
                    'day'      => 'Saturday',
                    'day_code' => 'SAT',
                    'classes'  => [],
                ],
                [
                    'day'      => 'Sunday',
                    'day_code' => 'SUN',
                    'classes'  => [],
                ],
            ],
            'summary' => [
                'total_subjects' => 7,
                'total_units'    => 20,
                'school_year'    => '2025-2026',
                'semester'       => '1st',
            ],
        ];

        // Optional: filter by day
        if ($request->has('day')) {
            $dayFilter = ucfirst(strtolower($request->query('day')));
            $schedule['weekly_schedule'] = array_values(
                array_filter(
                    $schedule['weekly_schedule'],
                    fn($d) => $d['day'] === $dayFilter
                )
            );
        }

        return $this->successResponse(
            $schedule,
            'Class schedule retrieved successfully.'
        );
    }
}

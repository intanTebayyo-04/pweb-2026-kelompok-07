<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\ClassMembership;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $studentProfile = $request->user()->studentProfile;

        if (! $studentProfile) {
            return view('mahasiswa.attendances.index', [
                'studentProfile' => null,
                'memberships' => collect(),
                'selectedMembership' => null,
                'meetingHistories' => collect(),
                'stats' => [
                    'total_meetings' => 0,
                    'hadir' => 0,
                    'izin_sakit' => 0,
                    'alpa' => 0,
                    'percentage' => 0.0,
                ],
            ]);
        }

        $memberships = ClassMembership::with([
            'practicumClass.practicum',
            'practicumClass.academicPeriod',
            'practicumClass.lecturer.user',
            'practicumClass.meetings' => fn ($query) => $query->orderBy('meeting_number'),
            'attendances.recordedBy',
        ])
            ->where('student_id', $studentProfile->id)
            ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
            ->orderByDesc('id')
            ->get();

        $selectedMembership = null;
        if ($memberships->isNotEmpty()) {
            $requestedMembershipId = $request->integer('membership_id');
            $selectedMembership = $requestedMembershipId
                ? $memberships->firstWhere('id', $requestedMembershipId)
                : $memberships->first();

            if (! $selectedMembership) {
                $selectedMembership = $memberships->first();
            }
        }

        $meetingHistories = collect();
        $stats = [
            'total_meetings' => 0,
            'hadir' => 0,
            'izin_sakit' => 0,
            'alpa' => 0,
            'percentage' => 0.0,
        ];

        if ($selectedMembership) {
            $attendancesByMeeting = $selectedMembership->attendances->keyBy('meeting_id');
            $meetings = $selectedMembership->practicumClass->meetings;

            $hadirCount = 0;
            $izinSakitCount = 0;
            $alpaCount = 0;

            $meetingHistories = $meetings->map(function ($meeting) use (
                $attendancesByMeeting,
                &$hadirCount,
                &$izinSakitCount,
                &$alpaCount
            ) {
                $attendance = $attendancesByMeeting->get($meeting->id);
                $status = $attendance?->status;

                if ($status === 'hadir') {
                    $hadirCount++;
                } elseif (in_array($status, ['izin', 'sakit'], true)) {
                    $izinSakitCount++;
                } elseif ($status === 'alpa') {
                    $alpaCount++;
                }

                return [
                    'meeting' => $meeting,
                    'attendance' => $attendance,
                    'status' => $status,
                ];
            });

            $totalMeetings = $meetings->count();

            $stats = [
                'total_meetings' => $totalMeetings,
                'hadir' => $hadirCount,
                'izin_sakit' => $izinSakitCount,
                'alpa' => $alpaCount,
                'percentage' => $totalMeetings > 0
                    ? round(($hadirCount / $totalMeetings) * 100, 1)
                    : 0.0,
            ];
        }

        return view('mahasiswa.attendances.index', [
            'studentProfile' => $studentProfile,
            'memberships' => $memberships,
            'selectedMembership' => $selectedMembership,
            'meetingHistories' => $meetingHistories,
            'stats' => $stats,
        ]);
    }
}
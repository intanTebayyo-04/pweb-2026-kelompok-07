<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\ClassMembership;
use App\Models\Meeting;
use App\Models\PracticumClass;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AttendanceService
{
    public const ALLOWED_STATUSES = [
        'hadir',
        'izin',
        'sakit',
        'alpa',
    ];

    /**
     * Ambil daftar kelas praktikum yang diampu user sebagai dosen atau asisten.
     */
    public function getAssignedClassesForUser(User $user): Collection
    {
        $pengelola = $user->pengelolaProfile;

        if (! $pengelola) {
            return collect();
        }

        return PracticumClass::with(['practicum', 'academicPeriod', 'lecturer.user'])
            ->where(function ($query) use ($pengelola) {
                $query->where('lecturer_id', $pengelola->id)
                    ->orWhereHas('assistants', function ($assistantQuery) use ($pengelola) {
                        $assistantQuery->where('pengelola_profiles.id', $pengelola->id);
                    });
            })
            ->orderByDesc('academic_period_id')
            ->orderBy('class_code')
            ->get();
    }

    /**
     * Pastikan pengelola yang login memang ditugaskan pada kelas terkait.
     */
    public function ensureUserCanManageClass(User $user, PracticumClass $practicumClass): void
    {
        $pengelola = $user->pengelolaProfile;

        if (! $pengelola) {
            abort(403, 'Profil pengelola tidak ditemukan.');
        }

        $isLecturer = (int) $practicumClass->lecturer_id === (int) $pengelola->id;
        $isAssistant = $practicumClass->assistants()
            ->where('pengelola_profiles.id', $pengelola->id)
            ->exists();

        if (! $isLecturer && ! $isAssistant) {
            abort(403, 'Anda tidak memiliki akses untuk mengelola presensi pada kelas ini.');
        }
    }

    /**
     * Simpan atau perbarui presensi seluruh mahasiswa pada satu pertemuan.
     *
     * @param  array<int|string, string>  $statuses  [membership_id => status]
     */
    public function recordMeetingAttendances(Meeting $meeting, array $statuses, User $recorder): int
    {
        $validMembershipIds = ClassMembership::where('class_id', $meeting->class_id)
            ->where(function ($query) use ($meeting) {
                $query->where('status', 'aktif')
                    ->orWhereHas('attendances', fn ($q) => $q->where('meeting_id', $meeting->id));
            })
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $validLookup = array_flip($validMembershipIds);

        return DB::transaction(function () use ($meeting, $statuses, $recorder, $validLookup) {
            $savedCount = 0;

            foreach ($statuses as $membershipId => $status) {
                $membershipId = (int) $membershipId;

                if (! isset($validLookup[$membershipId])) {
                    throw new InvalidArgumentException("Keanggotaan kelas #{$membershipId} tidak valid untuk pertemuan ini.");
                }

                if (! in_array($status, self::ALLOWED_STATUSES, true)) {
                    throw new InvalidArgumentException("Status presensi '{$status}' tidak valid.");
                }

                Attendance::updateOrCreate(
                    [
                        'meeting_id' => $meeting->id,
                        'membership_id' => $membershipId,
                    ],
                    [
                        'status' => $status,
                        'recorded_by' => $recorder->id,
                    ]
                );

                $savedCount++;
            }

            return $savedCount;
        });
    }

    /**
     * Susun matriks rekapitulasi presensi per mahasiswa untuk satu kelas praktikum.
     */
    public function buildClassRecap(PracticumClass $practicumClass): array
    {
        $meetings = $practicumClass->meetings()
            ->orderBy('meeting_number')
            ->get();

        $memberships = $practicumClass->memberships()
            ->with(['student', 'attendances'])
            ->where(function ($query) {
                $query->where('status', 'aktif')
                    ->orWhereHas('attendances');
            })
            ->get()
            ->sortBy(fn ($membership) => $membership->student?->nim ?? '')
            ->values();

        $totalMeetings = $meetings->count();

        $rows = $memberships->map(function (ClassMembership $membership) use ($meetings, $totalMeetings) {
            $attendanceByMeeting = $membership->attendances->keyBy('meeting_id');

            $counts = [
                'hadir' => 0,
                'izin' => 0,
                'sakit' => 0,
                'alpa' => 0,
            ];

            $perMeeting = [];

            foreach ($meetings as $meeting) {
                $record = $attendanceByMeeting->get($meeting->id);
                $status = $record?->status;

                if ($status && isset($counts[$status])) {
                    $counts[$status]++;
                }

                $perMeeting[$meeting->id] = $status;
            }

            $percentage = $totalMeetings > 0
                ? round(($counts['hadir'] / $totalMeetings) * 100, 1)
                : 0.0;

            return [
                'membership' => $membership,
                'student' => $membership->student,
                'per_meeting' => $perMeeting,
                'counts' => $counts,
                'percentage' => $percentage,
            ];
        });

        return [
            'meetings' => $meetings,
            'rows' => $rows,
            'average_percentage' => $rows->isNotEmpty()
                ? round($rows->avg('percentage'), 1)
                : 0.0,
        ];
    }
}
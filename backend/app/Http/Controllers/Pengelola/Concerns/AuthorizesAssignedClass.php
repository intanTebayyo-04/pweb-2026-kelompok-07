<?php

namespace App\Http\Controllers\Pengelola\Concerns;

use App\Models\PracticumClass;
use Illuminate\Database\Eloquent\Builder;

/**
 * Pengelola (dosen/asisten lab) hanya boleh mengakses kelas yang ditugaskan kepadanya.
 */
trait AuthorizesAssignedClass
{
    protected function pengelolaProfileId(): int
    {
        $profile = auth()->user()?->pengelolaProfile;

        abort_unless($profile, 403, 'Profil pengelola tidak ditemukan.');

        return (int) $profile->id;
    }

    protected function assignedClasses(): Builder
    {
        $profileId = $this->pengelolaProfileId();

        return PracticumClass::query()->where(function ($query) use ($profileId) {
            $query->where('lecturer_id', $profileId)
                ->orWhereHas('assistants', function ($assistant) use ($profileId) {
                    $assistant->where('pengelola_profiles.id', $profileId);
                });
        });
    }

    protected function authorizeClass(PracticumClass $class): void
    {
        abort_unless(
            $this->assignedClasses()->whereKey($class->id)->exists(),
            403,
            'Anda tidak ditugaskan pada kelas ini.'
        );
    }
}

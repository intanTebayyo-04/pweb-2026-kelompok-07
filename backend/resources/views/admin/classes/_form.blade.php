@if ($errors->any())
    <div class="alert-validation">Data belum bisa disimpan. Periksa isian yang bertanda merah.</div>
@endif

<div class="form-grid">
    <div class="form-group">
        <label for="practicum_id">Praktikum</label>
        <select id="practicum_id" name="practicum_id" class="form-control" @disabled($locked) required>
            <option value="">Pilih praktikum</option>
            @foreach ($practicums as $practicum)
                <option value="{{ $practicum->id }}" @selected(old('practicum_id', $practicumClass?->practicum_id) == $practicum->id)>
                    {{ $practicum->code }} - {{ $practicum->name }}
                </option>
            @endforeach
        </select>
        @error('practicum_id') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="academic_period_id">Periode akademik</label>
        <select id="academic_period_id" name="academic_period_id" class="form-control" @disabled($locked) required>
            <option value="">Pilih periode</option>
            @foreach ($periods as $period)
                <option value="{{ $period->id }}" @selected(old('academic_period_id', $practicumClass?->academic_period_id) == $period->id)>
                    {{ ucfirst($period->semester) }} {{ $period->academic_year }}
                </option>
            @endforeach
        </select>
        @error('academic_period_id') <div class="form-error">{{ $message }}</div> @enderror
    </div>
</div>

@if ($locked)
    <p class="form-hint" style="margin:-6px 0 18px;">
        Praktikum dan periode dikunci karena kelas ini sudah memiliki riwayat anggota.
    </p>
@endif

<div class="form-grid">
    <div class="form-group">
        <label for="class_code">Kode kelas</label>
        <input id="class_code" type="text" name="class_code" class="form-control" maxlength="30"
               value="{{ old('class_code', $practicumClass?->class_code) }}" placeholder="Contoh: A" required>
        @error('class_code') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="lecturer_id">Dosen pengampu</label>
        <select id="lecturer_id" name="lecturer_id" class="form-control" required>
            <option value="">Pilih dosen</option>
            @foreach ($lecturers as $lecturer)
                <option value="{{ $lecturer->id }}" @selected(old('lecturer_id', $practicumClass?->lecturer_id) == $lecturer->id)>
                    {{ $lecturer->user?->name ?? 'Tanpa nama' }}
                </option>
            @endforeach
        </select>
        @error('lecturer_id') <div class="form-error">{{ $message }}</div> @enderror
        @if ($lecturers->isEmpty())
            <div class="form-hint">Belum ada dosen. Tambahkan dulu di Data Pengelola.</div>
        @endif
    </div>
</div>

@php
    $selectedAssistants = collect(old('assistants', $practicumClass?->assistants->pluck('id')->all() ?? []))
        ->map(fn ($id) => (int) $id);
@endphp

<div class="form-group">
    <label>Asisten laboratorium</label>
    <div class="check-list">
        @forelse ($assistantOptions as $assistant)
            <label class="check-item">
                <input type="checkbox" name="assistants[]" value="{{ $assistant->id }}"
                       @checked($selectedAssistants->contains($assistant->id))>
                {{ $assistant->user?->name ?? 'Tanpa nama' }}
            </label>
        @empty
            <div class="form-hint">Belum ada asisten laboratorium. Kelas tetap bisa disimpan tanpa asisten.</div>
        @endforelse
    </div>
    @error('assistants.*') <div class="form-error">{{ $message }}</div> @enderror
</div>

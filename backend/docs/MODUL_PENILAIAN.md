# Modul Penilaian (Anggota 7)

## Aturan perhitungan
- Komponen penilaian dan bobot (%) diatur **per kelas** oleh Pengelola (dosen/asisten yang ditugaskan di kelas tersebut).
- Total bobot kelas harus tepat 100%.
- Nilai akhir = jumlah (nilai komponen x bobot / 100), dibulatkan 2 desimal.
- Nilai akhir hanya terbit (baris di tabel `grades`) jika total bobot = 100 dan semua komponen sudah terisi.
- Lulus jika nilai akhir >= `GRADING_PASSING_SCORE` (default 60, atur di `.env`).
- Komponen yang sudah punya nilai tidak bisa dihapus.

## Tabel baru (tidak mengubah tabel yang sudah ada)
- `grade_components` (class_id, name, weight)
- `grade_component_scores` (component_id, membership_id, score, graded_by)
- Tabel `grades` yang sudah ada dipakai sebagai nilai akhir hasil hitung.

## Route
| Method | URL | Nama | Role |
|---|---|---|---|
| GET | /pengelola/grades | pengelola.grades.index | pengelola |
| GET | /pengelola/grades/classes/{kelas} | pengelola.grades.show | pengelola |
| PUT | /pengelola/grades/classes/{kelas}/scores | pengelola.grades.scores.update | pengelola |
| POST | /pengelola/grades/classes/{kelas}/components | pengelola.grades.components.store | pengelola |
| PUT | /pengelola/grades/classes/{kelas}/components/{komponen} | pengelola.grades.components.update | pengelola |
| DELETE | /pengelola/grades/classes/{kelas}/components/{komponen} | pengelola.grades.components.destroy | pengelola |
| GET | /mahasiswa/grades | mahasiswa.grades.index | mahasiswa |

## Perlu dikoordinasikan dengan Anggota 1
1. Dua migrasi baru (tabel tambahan).
2. Satu baris di `routes/web.php`: `require __DIR__.'/grades.php';`
3. `resources/views/pengelola/grades/index.blade.php` dan `mahasiswa/grades/index.blade.php` menggantikan placeholder.

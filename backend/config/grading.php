<?php

return [
    /*
    | Nilai minimum (0-100) agar mahasiswa dinyatakan "lulus".
    | Dapat diubah lewat .env: GRADING_PASSING_SCORE=60
    */
    'passing_score' => (float) env('GRADING_PASSING_SCORE', 60),
];

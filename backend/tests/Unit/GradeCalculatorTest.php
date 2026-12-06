<?php

namespace Tests\Unit;

use App\Services\GradeCalculator;
use PHPUnit\Framework\TestCase;

class GradeCalculatorTest extends TestCase
{
    public function test_final_score_is_weighted_sum(): void
    {
        $final = (new GradeCalculator())->finalScore(
            [1 => 40.0, 2 => 60.0],
            [1 => 80.0, 2 => 70.0]
        );

        $this->assertEqualsWithDelta(74.0, $final, 0.001);
    }

    public function test_final_score_is_rounded_to_two_decimals(): void
    {
        $final = (new GradeCalculator())->finalScore(
            [1 => 33.33, 2 => 33.33, 3 => 33.34],
            [1 => 85.5, 2 => 90.0, 3 => 77.25]
        );

        $this->assertEqualsWithDelta(84.25, $final, 0.001);
    }

    public function test_returns_null_when_a_score_is_missing(): void
    {
        $this->assertNull((new GradeCalculator())->finalScore(
            [1 => 40.0, 2 => 60.0],
            [1 => 80.0]
        ));
    }

    public function test_returns_null_when_total_weight_is_not_100(): void
    {
        $this->assertNull((new GradeCalculator())->finalScore(
            [1 => 40.0, 2 => 50.0],
            [1 => 80.0, 2 => 70.0]
        ));
    }

    public function test_returns_null_without_components(): void
    {
        $this->assertNull((new GradeCalculator())->finalScore([], []));
    }
}

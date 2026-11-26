<?php

namespace Tests\Unit;

use App\Enums\Difficulty;
use App\Enums\TimeRange;
use App\Models\Recipe;
use PHPUnit\Framework\TestCase;

class RecipeFormattingTest extends TestCase
{
    public function test_minutes_are_formatted_for_humans(): void
    {
        $this->assertSame('45 min', Recipe::formatMinutes(45));
        $this->assertSame('1h', Recipe::formatMinutes(60));
        $this->assertSame('1h35', Recipe::formatMinutes(95));
    }

    public function test_iso_durations_for_schema_org(): void
    {
        $this->assertSame('PT0M', Recipe::isoDuration(0));
        $this->assertSame('PT45M', Recipe::isoDuration(45));
        $this->assertSame('PT2H', Recipe::isoDuration(120));
        $this->assertSame('PT1H20M', Recipe::isoDuration(80));
    }

    public function test_enums(): void
    {
        $this->assertSame(3, Difficulty::Hard->level());
        $this->assertSame([60, null], TimeRange::Over60->bounds());
        $this->assertArrayHasKey('facil', Difficulty::options());
    }
}

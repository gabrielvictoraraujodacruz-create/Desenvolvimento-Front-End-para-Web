<?php

namespace App\Enums;

enum Difficulty: string
{
    case Easy = 'facil';
    case Medium = 'medio';
    case Hard = 'dificil';

    public function label(): string
    {
        return match ($this) {
            self::Easy => 'Fácil',
            self::Medium => 'Médio',
            self::Hard => 'Difícil',
        };
    }

    /** Nível de 1 a 3, usado no indicador visual de dificuldade. */
    public function level(): int
    {
        return match ($this) {
            self::Easy => 1,
            self::Medium => 2,
            self::Hard => 3,
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $case) => [$case->value => $case->label()])->all();
    }
}

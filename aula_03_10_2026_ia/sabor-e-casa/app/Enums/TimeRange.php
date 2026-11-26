<?php

namespace App\Enums;

/** Faixas de tempo total usadas no filtro de receitas. */
enum TimeRange: string
{
    case UpTo30 = 'ate-30';
    case UpTo60 = 'ate-60';
    case Over60 = 'mais-60';

    public function label(): string
    {
        return match ($this) {
            self::UpTo30 => 'Até 30 min',
            self::UpTo60 => 'Até 1 hora',
            self::Over60 => 'Mais de 1 hora',
        };
    }

    /** @return array{0: int|null, 1: int|null} limites [mínimo exclusivo, máximo inclusivo] em minutos */
    public function bounds(): array
    {
        return match ($this) {
            self::UpTo30 => [null, 30],
            self::UpTo60 => [null, 60],
            self::Over60 => [60, null],
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $case) => [$case->value => $case->label()])->all();
    }
}

<?php

namespace App\Enums;

enum RecipeType: string
{
    case Savory = 'salgado';
    case Sweet = 'doce';
    case Drink = 'bebida';

    public function label(): string
    {
        return match ($this) {
            self::Savory => 'Salgado',
            self::Sweet => 'Doce',
            self::Drink => 'Bebida',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $case) => [$case->value => $case->label()])->all();
    }
}

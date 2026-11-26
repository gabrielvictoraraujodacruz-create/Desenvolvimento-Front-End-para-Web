<?php

namespace App\Models;

use Database\Factories\IngredientFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ingredient extends Model
{
    /** @use HasFactory<IngredientFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = ['group', 'name', 'quantity', 'unit', 'position'];

    protected function casts(): array
    {
        return ['position' => 'integer'];
    }

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }

    /** Texto completo, ex.: "200 g de chocolate meio amargo". */
    public function label(): string
    {
        if (blank($this->quantity)) {
            return trim($this->name.' '.$this->unit);
        }

        return trim(collect([$this->quantity, $this->unit])->filter()->implode(' ').' '.$this->name);
    }
}

<?php

namespace Database\Factories;

use App\Models\SetebanUnidade;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SetebanUnidade>
 */
class SetebanUnidadeFactory extends Factory
{
    protected $model = SetebanUnidade::class;

    /**
     * Extensão ativa em Goiânia, como no cadastro do painel.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => 'unidade-'.Str::lower(Str::random(8)),
            'nome' => 'Extensão '.fake()->lastName(),
            'tipo' => 'extensao',
            'logradouro' => fake()->streetAddress(),
            'cidade' => 'Goiânia',
            'uf' => 'GO',
            'ordem' => 0,
            'ativa' => true,
        ];
    }
}

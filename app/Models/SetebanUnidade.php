<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Unidade (sede ou extensão) do SETEBAN-GO, cadastrada no painel administrativo
 * (tabela `seteban_unidades` do banco compartilhado). O site só lê; veja App\Support\SetebanCities.
 *
 * @property int $id
 * @property string $slug
 * @property string $nome
 * @property string $tipo
 * @property string|null $vinculada_a
 * @property string|null $igreja
 * @property string $logradouro
 * @property string|null $bairro
 * @property string $cidade
 * @property string $uf
 * @property string|null $cep
 * @property int $ordem
 * @property bool $ativa
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class SetebanUnidade extends Model
{
    use HasFactory;

    protected $table = 'seteban_unidades';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ativa' => 'boolean',
            'ordem' => 'integer',
        ];
    }

    /**
     * Unidades ativas na ordem definida pelo SETEBAN no painel.
     *
     * @param  Builder<SetebanUnidade>  $query
     * @return Builder<SetebanUnidade>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('ativa', true)->orderBy('ordem')->orderBy('id');
    }
}

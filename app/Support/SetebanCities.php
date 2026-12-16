<?php

namespace App\Support;

use App\Models\SetebanUnidade;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use PDOException;

/**
 * Cidades dos núcleos do SETEBAN-GO para o card da home (Issue #51): cidades das unidades
 * ativas do painel, sem repetição e na ordem cadastrada, com fallback do config.
 */
class SetebanCities
{
    /**
     * @return list<string>
     */
    public static function load(): array
    {
        try {
            $version = SetebanUnidade::query()
                ->toBase()
                ->selectRaw('max(updated_at) as last_updated, count(*) as total')
                ->first();

            $key = 'seteban.cidades.'.md5($version?->last_updated.'|'.$version?->total);

            /** @var list<string> $cities */
            $cities = Cache::remember($key, (int) config('cbngo.seteban.cache_ttl'), fn (): array => SetebanUnidade::active()
                ->pluck('cidade')
                ->map(fn (string $city) => trim($city))
                ->filter()
                ->unique()
                ->values()
                ->all());
        } catch (QueryException|PDOException $exception) {
            Log::warning('Unidades do SETEBAN indisponíveis; usando o fallback do config.', ['error' => $exception->getMessage()]);
            $cities = [];
        }

        if ($cities === []) {
            /** @var list<string> $fallback */
            $fallback = array_values((array) config('cbngo.seteban.fallback_cities'));

            return $fallback;
        }

        return $cities;
    }
}

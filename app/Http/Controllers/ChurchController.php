<?php

namespace App\Http\Controllers;

use App\Models\Church;
use App\Models\News;
use App\Models\SocialProject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ChurchController extends Controller
{
    /**
     * Total de municípios do Estado de Goiás segundo a malha municipal do IBGE.
     */
    private const TOTAL_GOIAS_MUNICIPALITIES = 246;

    /**
     * Exibe o guia público e mapa coroplético municipal de congregações batistas nacionais filiadas à CBN Goiás.
     */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $cidade = trim((string) $request->query('cidade', ''));

        $query = Church::active();

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('neighborhood', 'like', "%{$q}%");
            });
        }

        if ($cidade !== '') {
            $query->where('city', $cidade);
        }

        $orderedQuery = (clone $query)->orderBy('city')->orderBy('name');

        $churches = (clone $orderedQuery)->paginate(9)->withQueryString();

        /** @var array<string, int> $presenceByCity */
        $presenceByCity = (clone $query)
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->get(['city'])
            ->map(fn (Church $church): string => trim((string) $church->city))
            ->filter(fn (string $cityName): bool => $cityName !== '')
            ->countBy()
            ->sortKeys()
            ->map(fn (int $count): int => $count)
            ->all();

        $availableCities = Church::active()
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        return view('igrejas.index', [
            'churches' => $churches,
            'cityPages' => Church::activeCities(),
            'presenceByCity' => $presenceByCity,
            'totalMunicipalities' => self::TOTAL_GOIAS_MUNICIPALITIES,
            'availableCities' => $availableCities,
            'q' => $q,
            'cidade' => $cidade,
        ]);
    }

    /**
     * Página "item + localidade" de uma cidade (/igrejas/{cidade}) com as igrejas ativas dela.
     *
     * O mesmo segmento também atende os endereços antigos das igrejas (/igrejas/{slug}), com 301
     * para a URL nova. A cidade tem prioridade para que a página dela nunca fique escondida.
     */
    public function city(string $cidade): View|RedirectResponse
    {
        $city = Church::activeCities()->firstWhere('slug', $cidade);

        if ($city === null) {
            $church = Church::active()->where('slug', $cidade)->firstOrFail();

            return redirect()->to($church->url(), 301);
        }

        $churches = Church::active()
            ->get()
            ->filter(fn (Church $church): bool => $church->citySlug() === $city['slug'])
            ->sortBy(fn (Church $church): string => Str::lower(Str::ascii(trim((string) $church->neighborhood).' '.$church->name)))
            ->values();

        $total = $churches->count();
        $title = ($total === 1 ? 'Igreja Batista Nacional' : 'Igrejas Batistas Nacionais').' em '.$city['name'].', GO';

        $neighborhoods = $churches
            ->map(fn (Church $church): string => trim((string) $church->neighborhood))
            ->filter()
            ->unique()
            ->sortBy(fn (string $name): string => Str::lower(Str::ascii($name)))
            ->values();

        $description = $total.' '.($total === 1 ? 'igreja' : 'igrejas').' da CBN-GO em '.$city['name'].': endereços, horários de culto e contatos.';
        if ($neighborhoods->isNotEmpty()) {
            $withNeighborhoods = $description.' Bairros: '.$neighborhoods->implode(', ').'.';
            $description = mb_strlen($withNeighborhoods) <= 160 ? $withNeighborhoods : $description;
        }

        return view('igrejas.cidade', [
            'city' => $city,
            'churches' => $churches,
            'title' => $title,
            'description' => $description,
        ]);
    }

    /**
     * Exibe a página da igreja ativa, com seus projetos sociais e notícias publicados.
     *
     * Se a cidade da URL não for a da igreja (cidade alterada no painel ou endereço digitado errado),
     * redireciona com 301 para a URL canônica.
     */
    public function show(string $cidade, string $slug): View|RedirectResponse
    {
        $church = Church::active()->where('slug', $slug)->firstOrFail();

        if ($church->citySlug() !== $cidade) {
            return redirect()->to($church->url(), 301);
        }

        return view('igrejas.show', [
            'church' => $church,
            'projects' => SocialProject::published()->where('church_id', $church->id)->ordered()->limit(3)->get(),
            'news' => News::published()->where('church_id', $church->id)->latest('published_at')->limit(3)->get(),
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Church;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChurchCityPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * A página da cidade lista só as igrejas ativas dela, por bairro, com título "item + localidade" no plural (L.3).
     */
    public function test_city_page_lists_active_churches_of_the_city(): void
    {
        Church::factory()->create(['name' => 'Igreja Batista da Paz', 'slug' => 'ib-paz', 'city' => 'Goiânia', 'neighborhood' => 'Setor Sul']);
        Church::factory()->create(['name' => 'Igreja Batista Nacional Central', 'slug' => 'ibn-central', 'city' => 'Goiânia', 'neighborhood' => 'Centro']);
        Church::factory()->create(['name' => 'Igreja Batista Nacional Fechada', 'slug' => 'ibn-fechada', 'city' => 'Goiânia', 'is_active' => false]);
        Church::factory()->create(['name' => 'Igreja Batista Nacional de Anápolis', 'slug' => 'ibn-anapolis', 'city' => 'Anápolis']);

        $response = $this->get('/igrejas/goiania');
        $html = (string) $response->getContent();

        $response->assertOk();
        $response->assertSee('<title>Igrejas Batistas Nacionais em Goiânia, GO — CBN Goiás</title>', false);
        $this->assertMatchesRegularExpression('#<h1[^>]*>\s*Igrejas Batistas Nacionais em Goiânia, GO\s*</h1>#', $html);
        $response->assertSee('<meta name="description" content="2 igrejas da CBN-GO em Goiânia: endereços, horários de culto e contatos. Bairros: Centro, Setor Sul.">', false);
        $response->assertSeeInOrder(['Igreja Batista Nacional Central', 'Igreja Batista da Paz']);
        $response->assertSee('href="'.url('/igrejas/goiania/ib-paz').'"', false);
        $response->assertDontSee('Igreja Batista Nacional Fechada');
        $response->assertDontSee('Igreja Batista Nacional de Anápolis');
        $response->assertSee('<link rel="canonical" href="'.url('/igrejas/goiania').'">', false);
    }

    /**
     * Com uma só igreja, o título fica no singular (L.3).
     */
    public function test_city_page_title_is_singular_with_one_church(): void
    {
        Church::factory()->create(['name' => 'Igreja Batista Nacional de Anápolis', 'slug' => 'ibn-anapolis', 'city' => 'Anápolis']);

        $this->get('/igrejas/anapolis')
            ->assertOk()
            ->assertSee('<title>Igreja Batista Nacional em Anápolis, GO — CBN Goiás</title>', false)
            ->assertSee('1 igreja da CBN-GO em Anápolis');
    }

    /**
     * JSON-LD ItemList com as igrejas e BreadcrumbList Início › Igrejas › Cidade (L.3).
     */
    public function test_city_page_renders_item_list_and_breadcrumb(): void
    {
        Church::factory()->create(['name' => 'Igreja Batista Nacional Central', 'slug' => 'ibn-central', 'city' => 'Goiânia', 'neighborhood' => 'Centro']);
        Church::factory()->create(['name' => 'Igreja Batista da Paz', 'slug' => 'ib-paz', 'city' => 'Goiânia', 'neighborhood' => 'Setor Sul']);

        $data = $this->structuredData((string) $this->get('/igrejas/goiania')->getContent());

        $list = collect($data)->firstWhere('@type', 'ItemList');
        $this->assertNotNull($list);
        $this->assertSame('Igrejas Batistas Nacionais em Goiânia, GO', $list['name']);
        $this->assertSame(2, $list['numberOfItems']);
        $this->assertSame([
            ['@type' => 'ListItem', 'position' => 1, 'url' => url('/igrejas/goiania/ibn-central'), 'name' => 'Igreja Batista Nacional Central'],
            ['@type' => 'ListItem', 'position' => 2, 'url' => url('/igrejas/goiania/ib-paz'), 'name' => 'Igreja Batista da Paz'],
        ], $list['itemListElement']);

        $breadcrumb = collect($data)->firstWhere('@type', 'BreadcrumbList');
        $this->assertSame(['Início', 'Igrejas', 'Goiânia'], array_column($breadcrumb['itemListElement'], 'name'));
    }

    /**
     * Cidade sem igreja ativa (ou inexistente) responde 404 (L.3).
     */
    public function test_city_without_active_church_returns_404(): void
    {
        Church::factory()->create(['slug' => 'ibn-fechada', 'city' => 'Morrinhos', 'is_active' => false]);

        $this->get('/igrejas/morrinhos')->assertNotFound();
        $this->get('/igrejas/cidade-que-nao-existe')->assertNotFound();
    }

    /**
     * /igrejas lista as cidades com link para a página de cada uma e o total de igrejas (L.6).
     */
    public function test_directory_links_to_city_pages(): void
    {
        Church::factory()->count(2)->create(['city' => 'Goiânia']);
        Church::factory()->create(['city' => 'Rio Verde']);

        $this->get('/igrejas')
            ->assertSee('Igrejas por cidade')
            ->assertSee('href="'.url('/igrejas/goiania').'"', false)
            ->assertSee('href="'.url('/igrejas/rio-verde').'"', false);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function structuredData(string $html): array
    {
        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);

        return array_map(fn (string $json) => json_decode($json, true, 512, JSON_THROW_ON_ERROR), $matches[1]);
    }
}

# Especificação Técnica (Spec) — SEO "item + localidade" nas igrejas

- **Base:** `specs/modulo-diretorio-igrejas.md` e `specs/seo-ajustes.md` (página de cada igreja, #43)
- **Metodologia:** Spec-Driven Development (SDD) com ciclo TDD Mandatório
- **Data:** 17 de Dezembro de 2026
- **Status:** Aprovada

---

## 1. Objetivo & Escopo

Sites de imóveis ranqueiam buscas do tipo "item + localidade" ("apartamentos em Goiânia – Setor Bueno") com três recursos: páginas por cidade, localidade na URL e bairro no título. Esta spec aplica o mesmo às igrejas, para aparecerem em buscas como "igreja batista nacional em Anápolis" ou "igreja batista Setor Sul Goiânia".

### 1.1 Goals
- **L.1 — Cidade na URL:**
  - a igreja passa a ficar em `/igrejas/{cidade}/{slug}`, por exemplo `/igrejas/anapolis/ibn-central-anapolis`;
  - `{cidade}` é o `Str::slug` da cidade, ou `goias` quando a cidade está vazia;
  - todos os links usam `Church::url()`.
- **L.2 — Redirects 301:**
  - o endereço antigo, `/igrejas/{slug}`, redireciona para a URL nova;
  - `/igrejas/{cidade-errada}/{slug}` redireciona para a cidade certa;
  - igreja inativa e slug inexistente dão 404.
- **L.3 — Página por cidade** (`/igrejas/{cidade}`, rota `igrejas.cidade`):
  - **título e H1:** "Igrejas Batistas Nacionais em {Cidade}, GO", ou "Igreja Batista Nacional em {Cidade}, GO" quando há uma só;
  - **conteúdo:** só as igrejas ativas da cidade, ordenadas por bairro e depois por nome;
  - **meta description:** o total de igrejas e, quando couber, os bairros;
  - **JSON-LD:** `ItemList` das igrejas e `BreadcrumbList` (Início › Igrejas › Cidade);
  - cidade sem igreja ativa dá 404.
- **L.4 — Bairro no título:**
  - `getSeoTitle()` acrescenta " – {bairro}" quando o bairro está preenchido, ainda não aparece no nome e o título (sem a marca) continua com até 60 caracteres;
  - exemplo: "Igreja Batista da Paz em Goiânia – Setor Sul".
- **L.5 — Sitemap:** traz as páginas de cidade e as URLs novas das igrejas.
- **L.6 — Ligações internas:**
  - a página da igreja aponta para a página da cidade ("Ver outras igrejas em {Cidade}");
  - `/igrejas` lista as cidades, com links e o total de igrejas.

### 1.2 Resolução de `/igrejas/{segmento}`
1. Se for o slug de uma cidade com igreja ativa, mostra a página da cidade. A cidade tem prioridade para nunca ficar escondida.
2. Se for o slug de uma igreja ativa, faz um 301 para `Church::url()` (endereço antigo).
3. Se não for nenhum dos dois, dá 404.

### 1.3 Non-Goals
- Breadcrumb com a cidade na página da igreja.
- Páginas por bairro.
- Mudanças no filtro `?cidade=` de `/igrejas`.

---

## 2. Plano de testes
- **`ChurchPageTest`:**
  - URL nova responde 200;
  - 301 do endereço antigo e da cidade errada;
  - 404 para igreja inativa ou inexistente;
  - título com e sem bairro, com bairro já presente no nome e com limite de 60 caracteres;
  - link para a página da cidade.
- **`ChurchCityPageTest`:**
  - título no plural e no singular;
  - só as igrejas ativas da cidade;
  - `ItemList` e breadcrumb;
  - 404 para cidade sem igreja.
- **`SeoTest`:** sitemap com as cidades e as URLs novas; canonical na URL nova.
- **`ChurchDirectoryTest`:** links dos cards na URL nova e lista de cidades em `/igrejas`.

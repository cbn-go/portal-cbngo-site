# Especificação Técnica (Spec) — Issue #51: Card do SETEBAN-GO na home

- **Issue:** [#51 — [Home] Card do SETEBAN-GO com história e números do seminário](https://github.com/cbn-go/portal-cbngo-site/issues/51)
- **Base:** seção "Destaques institucionais" de `resources/views/home.blade.php`
- **Painel:** tabela `seteban_unidades` (`App\Models\SetebanUnidade` em cbn-go/portal-cbngo-admin)
- **Metodologia:** Spec-Driven Development (SDD) com ciclo TDD Mandatório
- **Data:** 16 de Dezembro de 2026
- **Status:** Aprovada. Texto e núcleos ainda passam pela conferência da direção do SETEBAN antes do deploy.

---

## 1. Objetivo & Escopo

Hoje o card do SETEBAN-GO na home tem texto genérico e aponta para o domínio antigo (`setebango.com.br`). O seminário agora tem site próprio, em https://seteban.cbngo.org.br, e as unidades dele são cadastradas no painel.

### 1.1 Goals
- **S.1 — História:**
  - o selo "Desde 1982";
  - o texto informa que o seminário foi fundado em 21 de agosto de 1982, no mesmo dia da CBN-GO (fonte: SILVA, 2017; ver #50).
- **S.2 — Núcleos:**
  - a linha "Núcleos: Goiânia · Anápolis · Rio Verde" vem das cidades das unidades ativas de `seteban_unidades`;
  - cada cidade aparece uma vez, na ordem do campo `ordem`;
  - se o cadastro estiver vazio ou indisponível, a linha usa `config('cbngo.seteban.fallback_cities')`.
- **S.3 — Link:** o botão "Conheça o SETEBAN-GO" e os dois links do rodapé apontam para `config('cbngo.seteban.url')`.
- **S.4 — Layout:**
  - a linha de núcleos substitui as três pílulas genéricas;
  - no desktop, o card não pode ficar mais alto que o card vizinho de Eventos;
  - o selo "Matrículas abertas" continua.

### 1.2 Non-Goals
- **Números:** a decisão foi não mostrar números de formados ou de igrejas até o SETEBAN enviar dados atualizados.
- **Dados pessoais:** nenhum dado pessoal da tese é publicado.

---

## 2. Leitura das unidades

A leitura fica em `App\Support\SetebanCities::load()`, no padrão de `InstitutionalInfo::load()`:
- **Consulta:** `SetebanUnidade::active()` traz as unidades com `ativa = true`, ordenadas por `ordem` e depois por `id`. Das linhas, aproveita-se só a `cidade`, sem repetir.
- **Cache:** a chave é versionada por `max(updated_at)` e `count(*)`. O TTL é `cbngo.seteban.cache_ttl`.
- **Fallback:** se a lista vier vazia, usa o fallback. Em caso de `QueryException` ou `PDOException`, registra um `Log::warning` e também usa o fallback.

Em local e nos testes, a tabela vem da migração espelho em `database/migrations/testing`.

---

## 3. Plano de testes (`tests/Feature/HomeTest.php`)

- **Card sem cadastro:** mostra "Desde 1982", o link novo e os núcleos do fallback.
- **Card com cadastro:**
  - as unidades ativas aparecem como uma cidade cada, na ordem cadastrada;
  - a unidade inativa não aparece;
  - se a ordem cadastrada mudar, a linha segue a nova ordem.
- **Rodapé:** nenhum link para `setebango.com.br`.

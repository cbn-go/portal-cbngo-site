# Especificação Técnica (Spec) — Issue #50: História da CBN-GO e linha do tempo em Quem Somos

- **Issue:** [#50 — [Institucional] História da CBN-GO e linha do tempo em Quem Somos, a partir da tese do Pr. Eder](https://github.com/cbn-go/portal-cbngo-site/issues/50)
- **Base:** `specs/modulo-paginas-institucionais.md` (seção "Nossa história", Sub-issue 7.1)
- **Fonte:** SILVA, Eder José de Melo. *A formação de liderança urbana numa perspectiva missional e pastoral: estudo de caso do Seminário Teológico Batista Nacional, Goiânia, Goiás, Brasil.* Tese (PhD em Teologia), South African Theological Seminary, Johannesburgo, 2017.
- **Metodologia:** Spec-Driven Development (SDD) com ciclo TDD Mandatório
- **Data:** 16 de Dezembro de 2026
- **Status:** Aprovada. O texto ainda passa pela **revisão da secretaria** antes do merge e do deploy.

---

## 1. Objetivo & Escopo

Hoje a seção "Nossa história" de `/quem-somos` é o rascunho da #7, baseado no site antigo. Ela fala da CBN nacional e não traz nenhuma data da CBN-GO. Esta spec troca o rascunho por um texto baseado na tese, que usa as atas da convenção, e acrescenta uma linha do tempo.

### 1.1 Goals
- **H.1 — Texto:** a história da CBN-GO com os fatos abaixo:
  - a IV Igreja Batista de Goiânia, hoje Igreja Batista da Paz, foi a primeira igreja batista nacional de Goiás e já era filiada na fundação da CBN, em 16/09/1967;
  - até 1982, as igrejas de Goiás eram acompanhadas pela Convenção Batista Nacional do Planalto Central (DF, MT e MS);
  - a CBN-GO foi fundada em 21/08/1982, com quatro igrejas, e o SETEBAN-GO nasceu no mesmo dia;
  - a CBN-GO organizou a CBN-TO;
  - a Missão Integral foi adotada em 2002;
  - o trecho do Pacto Renovado (Luziânia) é mantido até a confirmação da secretaria.
- **H.2 — Linha do tempo:** o componente `<x-history-timeline>` usa um `<ol aria-label="Linha do tempo da CBN-GO">`. Cada item traz o ano em `<time datetime="AAAA">` e o texto do marco, e os itens saem sempre ordenados por ano.
- **H.3 — Dados:** os marcos ficam em `config('cbngo.history.timeline')`. A secretaria acrescenta os marcos posteriores a 2017 nesse arquivo.
- **H.4 — Fonte:** uma nota discreta ao fim da seção cita a tese, usando `config('cbngo.history.source')`. O link (`source_url`) só aparece quando o artigo da #52 for publicado.
- **H.5 — SEO:** o JSON-LD `Organization` de todas as páginas ganha `foundingDate: 1982-08-21` (`config('cbngo.organization.founding_date')`).

### 1.2 Regras de conteúdo
- **Números com data:** números tirados da tese sempre aparecem com o ano ("em 2015, a CBN-GO contava com 42 igrejas…"), nunca como situação atual. O número atual de igrejas virá do cadastro (cbn-go/portal-cbngo-admin#36).
- **Privacidade:** nenhum dado pessoal da tese é publicado, nem perfis dos pastores entrevistados nem nomes de formandos.

### 1.3 Non-Goals
- edição da linha do tempo pelo painel;
- o artigo sobre a tese (#52);
- a página do SETEBAN (#51).

---

## 2. Marcos iniciais

| Ano | Marco |
|---|---|
| 1967 | Fundação da CBN, com a IV Igreja Batista de Goiânia entre as filiadas |
| 1982 | Fundação da CBN-GO e do SETEBAN-GO (21/08) |
| 1985 | Primeira turma formada pelo SETEBAN-GO |
| 1997 | Núcleo do SETEBAN em Anápolis |
| 2002 | Adoção da Missão Integral como eixo eclesiológico |
| 2003 | Núcleo do SETEBAN em Rio Verde |
| 2007 | Sede própria do seminário, na Av. Contorno, 82 |
| 2012 | 30 anos da CBN-GO e do SETEBAN-GO |

---

## 3. Plano de testes

**`tests/Feature/InstitutionalPagesTest.php`:**
- `/quem-somos` exibe a linha do tempo com os anos em ordem, a data de fundação e a nota de fonte;
- com uma config fora de ordem, a lista sai ordenada por ano.

**`tests/Feature/SeoTest.php`:** o JSON-LD da organização tem `foundingDate` igual a `1982-08-21`.

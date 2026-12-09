# Especificação Técnica (Spec) — Issue #48: zoom com pinça do touchpad no mapa de /igrejas

- **Issue:** [#48 — [UI] Mapa de /igrejas: zoom com pinça do touchpad](https://github.com/cbn-go/portal-cbngo-site/issues/48)
- **Base:** `specs/modulo-diretorio-igrejas.md` (mapa municipal `<x-goias-map>`)
- **Metodologia:** Spec-Driven Development (SDD) com ciclo TDD Mandatório
- **Data:** 9 de Dezembro de 2026
- **Status:** Aprovada

---

## 1. Objetivo & Escopo

O mapa de Goiás é criado com `scrollWheelZoom: false`, para a rolagem da página não ficar presa nele. Isso também desligou a pinça do touchpad:
- **Chrome, Edge e Firefox:** a pinça chega como um evento `wheel` com `ctrlKey: true`;
- **Safari (macOS):** a pinça chega como `gesturestart`, `gesturechange` e `gestureend`, que o Leaflet 1.9.4 não trata, e o Safari amplia a página inteira.

### 1.1 Goals
- **M.1 — Pinça ou Ctrl/⌘ + roda dão zoom no mapa:**
  - o handler do Leaflet (`scrollWheelZoom: true`) continua fazendo o zoom no ponto do cursor;
  - um filtro em fase de captura no container barra a rolagem comum (sem `ctrlKey` nem `metaKey`), para a página rolar normalmente;
  - `zoomSnap` 0,25.
- **M.2 — Safari:** `enableSafariPinchZoom()` (`resources/js/map-gestures.js`) converte `event.scale` em zoom com `setZoomAround`, com `preventDefault` para a página não ampliar.
- **M.3 — Dica:**
  - a rolagem comum sobre o mapa mostra por cerca de 1,5 s "Use a pinça do touchpad ou Ctrl + rolagem para ampliar o mapa" (no Mac, ⌘);
  - o aviso usa `data-map-zoom-hint`, `role="status"` e `aria-live="polite"`.
- **M.4 — Verificação:** o container do mapa expõe `data-zoom`, atualizado a cada `zoomend`.

### 1.2 O que não muda
- botões + e −, duplo clique e teclado;
- `touchZoom` com dois dedos no celular;
- limites `minZoom` 5 e `maxZoom` 11;
- tooltips e clique nos municípios.

## 2. Plano de testes
1. `ChurchDirectoryTest::test_map_renders_zoom_hint()`: `/igrejas` tem o aviso `data-map-zoom-hint`, com `aria-live="polite"` e o texto da dica.
2. **No navegador (Chromium):**
   - `WheelEvent` com `ctrlKey` aumenta o `data-zoom` e é cancelado;
   - sem `ctrlKey`, o zoom não muda, o evento não é cancelado e a dica aparece.
3. **No Safari do macOS (manual):** a pinça amplia o mapa sem ampliar a página.

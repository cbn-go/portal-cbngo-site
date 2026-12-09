/**
 * Gestos de zoom do mapa de Goiás (Issue #48).
 *
 * A rolagem comum continua rolando a página. A pinça do touchpad (evento `wheel` com `ctrlKey`
 * no Chrome, Edge e Firefox) e Ctrl/⌘ + roda chegam ao handler `scrollWheelZoom` do Leaflet.
 * No Safari, a pinça chega como `gesture*` e é convertida em zoom aqui.
 */

const HINT_DURATION_MS = 1500;

/**
 * Indica se o sistema é macOS, para a dica mostrar ⌘ no lugar de Ctrl.
 *
 * @returns {boolean}
 */
function isMac() {
    const platform = navigator.userAgentData?.platform || navigator.platform || '';

    return /mac/i.test(platform);
}

/**
 * Deixa só a pinça e Ctrl/⌘ + roda chegarem ao zoom do Leaflet e mostra a dica na rolagem comum.
 *
 * O listener fica em fase de captura no container, antes do handler do Leaflet. Na rolagem comum ele
 * interrompe o evento sem cancelá-lo, então a página rola normalmente.
 *
 * @param {HTMLElement} container
 * @param {HTMLElement|null} hint
 * @param {() => boolean} isGestureActive
 */
export function filterWheelZoom(container, hint, isGestureActive) {
    let hideTimer = null;

    if (hint && isMac()) {
        const key = hint.querySelector('[data-map-zoom-key]');
        if (key) {
            key.textContent = '⌘';
        }
    }

    const showHint = () => {
        if (!hint) {
            return;
        }

        hint.classList.remove('opacity-0');
        window.clearTimeout(hideTimer);
        hideTimer = window.setTimeout(() => hint.classList.add('opacity-0'), HINT_DURATION_MS);
    };

    container.addEventListener(
        'wheel',
        (event) => {
            if (isGestureActive()) {
                // O Safari já está dando zoom pelos eventos gesture*: evita aplicar duas vezes.
                event.stopImmediatePropagation();
                return;
            }

            if (event.ctrlKey || event.metaKey) {
                return;
            }

            event.stopImmediatePropagation();
            showHint();
        },
        { capture: true, passive: true },
    );
}

/**
 * Converte a pinça do Safari (eventos `gesture*`) em zoom do mapa, sem ampliar a página.
 * Em navegadores sem `GestureEvent`, não faz nada.
 *
 * @param {import('leaflet').Map} map
 * @param {HTMLElement} container
 * @returns {() => boolean} indica se um gesto está em andamento
 */
export function enableSafariPinchZoom(map, container) {
    let active = false;

    if (typeof window.GestureEvent === 'undefined') {
        return () => active;
    }

    let startZoom = map.getZoom();
    let origin = null;
    let pendingScale = null;
    let frame = null;

    const applyZoom = () => {
        frame = null;
        if (pendingScale === null || origin === null) {
            return;
        }

        const zoom = Math.min(map.getMaxZoom(), Math.max(map.getMinZoom(), startZoom + Math.log2(pendingScale)));
        map.setZoomAround(origin, zoom, { animate: false });
    };

    container.addEventListener('gesturestart', (event) => {
        event.preventDefault();
        active = true;
        startZoom = map.getZoom();
        origin = map.mouseEventToContainerPoint(event);
        pendingScale = null;
    });

    container.addEventListener('gesturechange', (event) => {
        event.preventDefault();
        pendingScale = event.scale;
        if (frame === null) {
            frame = window.requestAnimationFrame(applyZoom);
        }
    });

    container.addEventListener('gestureend', (event) => {
        event.preventDefault();
        active = false;
    });

    return () => active;
}

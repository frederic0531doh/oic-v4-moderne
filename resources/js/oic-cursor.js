// OIC — curseur personnalisé (point + anneau) : bleu OIC sur fond clair, blanc sur fond sombre ou bleu.
// Actif seulement avec une souris (pointer: fine) ; le curseur natif revient sur les champs de saisie.
// La teinte se lit sur le premier fond opaque sous le pointeur ; une photo, une vidéo ou un fond
// en image/dégradé compte comme sombre. Forçage possible : data-cursor="light" | "dark" sur un bloc.

const INTERACTIVE = 'a, button, [role="tab"], [role="button"], label, summary, select';
const TEXT_ENTRY = 'input:not([type="checkbox"]):not([type="radio"]):not([type="submit"]):not([type="button"]), textarea, [contenteditable="true"]';

function parseColor(value) {
    const match = value.match(/rgba?\(([^)]+)\)/);
    if (!match) {
        return null;
    }
    const [r, g, b, a = 1] = match[1].split(/[\s,/]+/).filter(Boolean).map(Number);

    return { r, g, b, a };
}

function isDark({ r, g, b }) {
    // Luminance relative (WCAG) : en dessous de 0,4, le blanc lit mieux que le bleu.
    const channel = (c) => {
        const s = c / 255;

        return s <= 0.03928 ? s / 12.92 : ((s + 0.055) / 1.055) ** 2.4;
    };

    return 0.2126 * channel(r) + 0.7152 * channel(g) + 0.0722 * channel(b) < 0.4;
}

function backgroundIsDark(element) {
    for (let node = element; node && node !== document.documentElement; node = node.parentElement) {
        const forced = node.dataset?.cursor;
        if (forced) {
            return forced === 'dark';
        }
        if (node.matches('img, video, picture, iframe, canvas')) {
            return true;
        }
        const style = getComputedStyle(node);
        const color = parseColor(style.backgroundColor);
        if (color && color.a >= 0.5) {
            return isDark(color);
        }
        if (style.backgroundImage !== 'none') {
            return true;
        }
    }

    return false;
}

export default function oicCursor() {
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        return;
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const dot = document.createElement('div');
    const ring = document.createElement('div');
    dot.className = 'oic-cursor oic-cursor--dot';
    ring.className = 'oic-cursor oic-cursor--ring';
    dot.setAttribute('aria-hidden', 'true');
    ring.setAttribute('aria-hidden', 'true');
    document.body.append(ring, dot);
    document.documentElement.classList.add('has-oic-cursor');

    const pointer = { x: -100, y: -100 };
    const trail = { x: -100, y: -100 };
    let target = null;
    let frame = 0;

    const render = () => {
        // L'anneau suit le point avec un léger retard (immédiat si les animations sont réduites).
        const ease = reduceMotion ? 1 : 0.2;
        trail.x += (pointer.x - trail.x) * ease;
        trail.y += (pointer.y - trail.y) * ease;
        dot.style.transform = `translate3d(${pointer.x}px, ${pointer.y}px, 0)`;
        ring.style.transform = `translate3d(${trail.x}px, ${trail.y}px, 0)`;

        if (Math.abs(pointer.x - trail.x) > 0.1 || Math.abs(pointer.y - trail.y) > 0.1) {
            frame = requestAnimationFrame(render);
        } else {
            frame = 0;
        }
    };

    const update = () => {
        const element = target instanceof Element ? target : null;
        const typing = !!element?.closest(TEXT_ENTRY);
        document.documentElement.classList.toggle('oic-cursor-light', !!element && backgroundIsDark(element));
        document.documentElement.classList.toggle('oic-cursor-hover', !!element?.closest(INTERACTIVE));
        document.documentElement.classList.toggle('oic-cursor-hidden', typing);
    };

    window.addEventListener('pointermove', (event) => {
        if (event.pointerType !== 'mouse') {
            return;
        }
        pointer.x = event.clientX;
        pointer.y = event.clientY;
        if (event.target !== target) {
            target = event.target;
            update();
        }
        document.documentElement.classList.add('oic-cursor-visible');
        if (!frame) {
            frame = requestAnimationFrame(render);
        }
    }, { passive: true });

    // Le fond sous un pointeur immobile change quand la page défile.
    window.addEventListener('scroll', () => {
        target = document.elementFromPoint(pointer.x, pointer.y);
        update();
    }, { passive: true });

    document.addEventListener('mouseleave', () => document.documentElement.classList.remove('oic-cursor-visible'));
    document.addEventListener('mousedown', () => document.documentElement.classList.add('oic-cursor-down'));
    document.addEventListener('mouseup', () => document.documentElement.classList.remove('oic-cursor-down'));
}

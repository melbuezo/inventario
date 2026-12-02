<meta name="theme-color" media="(prefers-color-scheme: light)" content="#ffffff">
<meta name="theme-color" media="(prefers-color-scheme: dark)" content="#09090b">

<style>
    :root {
        --ease-out: cubic-bezier(0.23, 1, 0.32, 1);
    }

    /* Móvil: sin destello gris al tocar, sin zoom en campos, sin tirón de refresco */
    html {
        -webkit-tap-highlight-color: transparent;
        -webkit-text-size-adjust: 100%;
        overscroll-behavior-y: none;
    }
    input, textarea, select {
        font-size: 16px;
    }

    /* Toque inmediato (sin espera de doble toque) */
    button, a, [role="button"] {
        touch-action: manipulation;
    }

    /* Los textos que son controles no se seleccionan; el contenido sí */
    button, [role="button"], .fi-sidebar-item-btn {
        -webkit-user-select: none;
        user-select: none;
        -webkit-touch-callout: none;
    }

    /* Respuesta al presionar: rápida y con propiedades concretas (nunca "all") */
    .fi-btn {
        transition: transform 120ms var(--ease-out), background-color 150ms ease, box-shadow 150ms ease;
    }
    .fi-btn:active {
        transform: scale(0.97);
    }

    /* Menú lateral y filas de tablas: solo color, sin movimiento (se usan todo el día) */
    .fi-sidebar-item-btn,
    .fi-ta-row {
        transition: background-color 120ms ease;
    }

    /* Hover solo donde existe ratón; en celular se queda pegado tras tocar */
    @media (hover: hover) and (pointer: fine) {
        .fi-ta-row:hover {
            background-color: color-mix(in srgb, var(--primary-500) 6%, transparent);
        }
    }

    /* Esquinas y sombras más suaves */
    .fi-section,
    .fi-ta-ctn,
    .fi-wi-stats-overview-stat {
        border-radius: 0.875rem;
    }

    /* Respeta a quien pidió menos movimiento: se quita el escalado */
    @media (prefers-reduced-motion: reduce) {
        .fi-btn:active {
            transform: none;
        }
    }
</style>

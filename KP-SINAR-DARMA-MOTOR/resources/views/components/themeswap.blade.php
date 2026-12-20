<button
    type="button"
    onclick="window.toggleTheme()"
    class="btn btn-ghost btn-circle relative overflow-hidden"
    aria-label="Ganti tema"
    title="Ganti tema"
>
    <svg
        id="theme-sun-icon"
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
        class="theme-icon theme-sun"
    >
        <circle cx="12" cy="12" r="4"/>
        <path d="M12 2v2"/>
        <path d="M12 20v2"/>
        <path d="m4.93 4.93 1.42 1.42"/>
        <path d="m17.65 17.65 1.42 1.42"/>
        <path d="M2 12h2"/>
        <path d="M20 12h2"/>
        <path d="m6.35 17.65-1.42 1.42"/>
        <path d="m19.07 4.93-1.42 1.42"/>
    </svg>

    <svg
        id="theme-moon-icon"
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
        class="theme-icon theme-moon"
    >
        <path d="M20.985 12.486a9 9 0 1 1-9.473-9.472c.405-.022.617.46.402.803a6.5 6.5 0 0 0 8.268 8.268c.344-.215.825-.003.803.401"/>
    </svg>
</button>

<style>
    .theme-icon {
        position: absolute;
        width: 20px;
        height: 20px;
        transition: opacity 300ms ease, transform 300ms ease;
        pointer-events: none;
    }

    .theme-sun {
        opacity: 1;
        transform: rotate(0deg) scale(1);
    }

    .theme-moon {
        opacity: 0;
        transform: rotate(-90deg) scale(0.5);
    }

    html[data-theme="dark"] .theme-sun {
        opacity: 0;
        transform: rotate(90deg) scale(0.5);
    }

    html[data-theme="dark"] .theme-moon {
        opacity: 1;
        transform: rotate(0deg) scale(1);
    }

    @media (prefers-reduced-motion: reduce) {
        .theme-icon {
            transition: none;
        }
    }
</style>
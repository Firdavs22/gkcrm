@once
    @push('styles')
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&family=Noto+Sans:wght@300..800&display=swap"
            rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
            rel="stylesheet" />

        <style>
            :root {
                --kg-primary: #13ec5b;
                --kg-primary-dark: #0ea841;
                --kg-primary-soft: #dcfce7;
                --kg-surface-light: #ffffff;
                --kg-surface-dark: #1a2e22;
                --kg-bg-light: #f6f8f6;
                --kg-bg-dark: #102216;
                --kg-text-main: #0d1b12;
                --kg-text-secondary: #4c9a66;
                --kg-border-light: #e5e7eb;
                --kg-border-dark: #2f4238;
            }

            .kg-page {
                font-family: 'Lexend', 'Noto Sans', sans-serif;
                color: var(--kg-text-main);
                width: 100%;
                min-width: 0;
            }

            .dark .kg-page {
                color: #ecfdf3;
            }

            .kg-page .material-symbols-outlined {
                font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            }

            .kg-card {
                background: var(--kg-surface-light);
                border: 1px solid var(--kg-border-light);
                border-radius: 1rem;
                box-shadow: 0 6px 20px rgba(13, 27, 18, 0.04);
                min-width: 0;
                overflow: hidden;
            }

            .dark .kg-card {
                background: var(--kg-surface-dark);
                border-color: var(--kg-border-dark);
                box-shadow: none;
            }

            .kg-muted {
                color: #6b7280;
            }

            .dark .kg-muted {
                color: #9ca3af;
            }

            .kg-pill {
                border-radius: 9999px;
                padding: 0.3rem 0.7rem;
                font-size: 0.75rem;
                font-weight: 600;
                display: inline-flex;
                align-items: center;
                gap: 0.2rem;
            }

            .kg-pill-positive {
                background: #ecfdf3;
                color: #15803d;
            }

            .kg-pill-negative {
                background: #fef2f2;
                color: #dc2626;
            }

            .dark .kg-pill-positive {
                background: rgba(21, 128, 61, 0.18);
                color: #86efac;
            }

            .dark .kg-pill-negative {
                background: rgba(220, 38, 38, 0.2);
                color: #fca5a5;
            }

            .kg-stat-icon {
                width: 3rem;
                height: 3rem;
                border-radius: 0.85rem;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .kg-scroll::-webkit-scrollbar {
                width: 8px;
                height: 8px;
            }

            .kg-scroll::-webkit-scrollbar-track {
                background: transparent;
            }

            .kg-scroll::-webkit-scrollbar-thumb {
                background-color: #cbd5e1;
                border-radius: 999px;
            }

            .kg-overflow-safe {
                min-width: 0;
                overflow: hidden;
            }

            .kg-table-wrap {
                width: 100%;
                min-width: 0;
                overflow-x: auto;
            }

            .kg-break-words {
                overflow-wrap: anywhere;
                word-break: break-word;
            }

            .kg-table-head {
                color: #9ca3af;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                font-size: 0.75rem;
                font-weight: 600;
            }

            .kg-lead-view .fi-in-entry-label,
            .kg-lead-view .fi-in-text,
            .kg-lead-view .fi-in-section-header-heading,
            .kg-lead-view .fi-in-section-header-description {
                font-family: 'Lexend', 'Noto Sans', sans-serif;
            }

            .kg-lead-view .fi-in-grid,
            .kg-lead-view .fi-in-grid > div,
            .kg-lead-view .fi-in-section-content,
            .kg-lead-view .fi-in-entry {
                min-width: 0;
            }

            .kg-lead-view .fi-section,
            .kg-lead-view .fi-in-section {
                border-radius: 1rem;
                border: 1px solid var(--kg-border-light);
                background: var(--kg-surface-light);
                box-shadow: 0 6px 20px rgba(13, 27, 18, 0.04);
            }

            .dark .kg-lead-view .fi-section,
            .dark .kg-lead-view .fi-in-section {
                border-color: var(--kg-border-dark);
                background: var(--kg-surface-dark);
                box-shadow: none;
            }

            .kg-lead-view .fi-in-text-item {
                border-radius: 0.75rem;
                overflow-wrap: anywhere;
                word-break: break-word;
            }
        </style>
    @endpush
@endonce

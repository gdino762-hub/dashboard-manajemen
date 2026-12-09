            <style>
                .kw-workspace {
                    --kw-emerald: #10b981;
                    --kw-emerald-solid: #059669;
                    --kw-teal: #0d9488;
                    --kw-teal-soft: #f0fdfa;
                    --kw-amber: #d97706;
                    --kw-amber-soft: #fffbeb;
                    --kw-rose: #e11d48;
                    --kw-rose-soft: #ffe4e6;
                    --kw-ink: #0f172a;
                    --kw-muted: #64748b;
                    --kw-border: #e2e8f0;
                    font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                }

                /* Hero Sapaan & Meteran Progres */
                .kw-workspace .kw-hero {
                    position: relative;
                    overflow: hidden;
                    border-radius: 16px;
                    background-color: #0f766e;
                    color: #ffffff;
                    padding: 28px;
                    margin-bottom: 24px;
                    box-shadow: 0 12px 28px rgba(15, 118, 110, 0.18);
                }

                .kw-workspace .kw-hero::before,
                .kw-workspace .kw-hero::after {
                    content: "";
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.09);
                    pointer-events: none;
                }

                .kw-workspace .kw-hero::before {
                    width: 240px;
                    height: 240px;
                    top: -90px;
                    right: -50px;
                }

                .kw-workspace .kw-hero::after {
                    width: 150px;
                    height: 150px;
                    bottom: -55px;
                    right: 120px;
                    background: rgba(255, 255, 255, 0.06);
                }

                .kw-workspace .kw-hero-grid {
                    position: relative;
                    z-index: 1;
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    justify-content: space-between;
                    gap: 24px;
                }

                .kw-workspace .kw-hero-left {
                    flex: 1 1 320px;
                }

                .kw-workspace .kw-pill-label {
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                    padding: 6px 14px;
                    border-radius: 999px;
                    background: rgba(255, 255, 255, 0.18);
                    border: 1px solid rgba(255, 255, 255, 0.28);
                    color: #ffffff;
                    font-size: 0.72rem;
                    font-weight: 800;
                    letter-spacing: 0.08em;
                    text-transform: uppercase;
                    margin-bottom: 14px;
                }

                .kw-workspace .kw-hero-title {
                    font-size: 1.65rem;
                    font-weight: 800;
                    line-height: 1.25;
                    margin: 0 0 8px;
                    color: #ffffff;
                }

                .kw-workspace .kw-hero-subtitle {
                    font-size: 0.95rem;
                    line-height: 1.6;
                    color: rgba(255, 255, 255, 0.9);
                    margin: 0 0 20px;
                    max-width: 540px;
                }

                .kw-workspace .kw-hero-btn {
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                    padding: 10px 20px;
                    border-radius: 10px;
                    background: #ffffff;
                    color: var(--kw-teal);
                    font-size: 0.875rem;
                    font-weight: 700;
                    text-decoration: none;
                    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
                    transition: box-shadow 0.2s ease, background-color 0.2s ease;
                }

                .kw-workspace .kw-hero-btn:hover {
                    background: #f0fdfa;
                    color: #0d5c55;
                    box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
                    text-decoration: none;
                }

                .kw-workspace .kw-progress-glass {
                    flex: 0 1 320px;
                    width: 100%;
                    background: rgba(255, 255, 255, 0.14);
                    border: 1px solid rgba(255, 255, 255, 0.24);
                    backdrop-filter: blur(8px);
                    -webkit-backdrop-filter: blur(8px);
                    border-radius: 14px;
                    padding: 18px 20px;
                }

                .kw-workspace .kw-progress-top {
                    display: flex;
                    align-items: baseline;
                    justify-content: space-between;
                    gap: 12px;
                    margin-bottom: 12px;
                }

                .kw-workspace .kw-progress-label {
                    font-size: 0.85rem;
                    font-weight: 700;
                    color: rgba(255, 255, 255, 0.92);
                }

                .kw-workspace .kw-progress-percent {
                    font-size: 1.75rem;
                    font-weight: 800;
                    line-height: 1;
                    color: #ffffff;
                }

                .kw-workspace .kw-progress-track {
                    height: 10px;
                    width: 100%;
                    border-radius: 999px;
                    background: rgba(255, 255, 255, 0.24);
                    overflow: hidden;
                }

                .kw-workspace .kw-progress-fill {
                    height: 100%;
                    border-radius: 999px;
                    background: #ffffff;
                    box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
                    transition: width 0.45s ease;
                }

                .kw-workspace .kw-progress-meta {
                    margin-top: 10px;
                    font-size: 0.8rem;
                    color: rgba(255, 255, 255, 0.88);
                    display: flex;
                    justify-content: space-between;
                }

                /* 3 Kartu Statistik Berwarna Penuh */
                .kw-workspace .kw-stat-card {
                    height: 100%;
                    border-radius: 14px;
                    padding: 20px;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 16px;
                    transition: box-shadow 0.2s ease;
                }

                .kw-workspace .kw-stat-card:hover {
                    box-shadow: 0 10px 22px rgba(15, 118, 110, 0.14);
                }

                .kw-workspace .kw-stat-teal {
                    background-color: #f0fdfa;
                    border: 1px solid #ccfbf1;
                }

                .kw-workspace .kw-stat-amber {
                    background-color: #fffbeb;
                    border: 1px solid #fde68a;
                }

                .kw-workspace .kw-stat-emerald {
                    background-color: #ecfdf5;
                    border: 1px solid #a7f3d0;
                }

                body.dark-mode .kw-workspace .kw-stat-teal,
                body.dark-mode .kw-workspace .kw-stat-amber,
                body.dark-mode .kw-workspace .kw-stat-emerald {
                    background-color: #1e293b !important;
                    border-color: #334155 !important;
                }

                body.dark-mode .kw-workspace .kw-stat-teal .kw-stat-label,
                body.dark-mode .kw-workspace .kw-stat-amber .kw-stat-label,
                body.dark-mode .kw-workspace .kw-stat-emerald .kw-stat-label {
                    color: #94a3b8 !important;
                }

                body.dark-mode .kw-workspace .kw-stat-teal .kw-stat-value,
                body.dark-mode .kw-workspace .kw-stat-amber .kw-stat-value,
                body.dark-mode .kw-workspace .kw-stat-emerald .kw-stat-value {
                    color: #f8fafc !important;
                }

                .kw-workspace .kw-stat-label {
                    font-size: 0.78rem;
                    font-weight: 800;
                    letter-spacing: 0.05em;
                    text-transform: uppercase;
                    margin-bottom: 6px;
                    color: #475569;
                }

                .kw-workspace .kw-stat-teal .kw-stat-label {
                    color: #0f766e;
                }

                .kw-workspace .kw-stat-amber .kw-stat-label {
                    color: #b45309;
                }

                .kw-workspace .kw-stat-emerald .kw-stat-label {
                    color: #047857;
                }

                .kw-workspace .kw-stat-value {
                    font-size: 2rem;
                    font-weight: 800;
                    line-height: 1;
                }

                .kw-workspace .kw-stat-teal .kw-stat-value {
                    color: #0f766e;
                }

                .kw-workspace .kw-stat-amber .kw-stat-value {
                    color: #78350f;
                }

                .kw-workspace .kw-stat-emerald .kw-stat-value {
                    color: #064e3b;
                }

                .kw-workspace .kw-stat-icon {
                    width: 54px;
                    height: 54px;
                    border-radius: 12px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #ffffff;
                    font-size: 1.35rem;
                    flex-shrink: 0;
                    box-shadow: 0 6px 14px rgba(15, 23, 42, 0.12);
                }

                .kw-workspace .kw-stat-teal .kw-stat-icon {
                    background-color: #0d9488;
                }

                .kw-workspace .kw-stat-amber .kw-stat-icon {
                    background-color: #d97706;
                }

                .kw-workspace .kw-stat-emerald .kw-stat-icon {
                    background-color: #059669;
                }

                /* Wadah Daftar Tugas Interaktif */
                .kw-workspace .kw-tasks-panel {
                    background-color: #ffffff;
                    border: 1px solid var(--kw-border);
                    border-radius: 16px;
                    padding: 24px;
                    margin-bottom: 24px;
                    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
                }

                body.dark-mode .kw-workspace .kw-tasks-panel,
                body.dark-mode .kw-workspace .kw-task-card,
                body.dark-mode .kw-workspace .kw-filter-group,
                body.dark-mode .kw-workspace .kw-empty-state,
                body.dark-mode .kw-workspace .kw-filter-empty {
                    background-color: #1e293b !important;
                    border-color: #334155 !important;
                    color: #e2e8f0 !important;
                }

                body.dark-mode .kw-workspace .kw-tasks-title,
                body.dark-mode .kw-workspace .kw-task-title,
                body.dark-mode .kw-workspace .kw-empty-title {
                    color: #f8fafc !important;
                }

                body.dark-mode .kw-workspace .kw-tasks-subtitle,
                body.dark-mode .kw-workspace .kw-empty-text,
                body.dark-mode .kw-workspace .kw-filter-btn,
                body.dark-mode .kw-workspace .kw-filter-empty {
                    color: #94a3b8 !important;
                }

                body.dark-mode .kw-workspace .kw-filter-btn:hover {
                    background-color: #334155 !important;
                    color: #f8fafc !important;
                }

                body.dark-mode .kw-workspace .kw-filter-btn.is-active {
                    background-color: #0d9488 !important;
                    color: #ffffff !important;
                }

                body.dark-mode .kw-workspace .kw-task-card:hover {
                    background-color: #263349 !important;
                    border-color: #475569 !important;
                }

                body.dark-mode .kw-workspace .kw-chip-start {
                    background-color: rgba(13, 148, 136, 0.2) !important;
                    border-color: rgba(45, 212, 191, 0.28) !important;
                    color: #2dd4bf !important;
                }

                body.dark-mode .kw-workspace .kw-chip-deadline {
                    background-color: rgba(245, 158, 11, 0.2) !important;
                    border-color: rgba(251, 191, 36, 0.28) !important;
                    color: #fbbf24 !important;
                }

                body.dark-mode .kw-workspace .kw-chip-overdue {
                    background-color: rgba(255, 107, 74, 0.2) !important;
                    border-color: rgba(255, 138, 101, 0.28) !important;
                    color: #ff8a65 !important;
                }

                body.dark-mode .kw-workspace .kw-status-proses {
                    background-color: rgba(245, 158, 11, 0.2) !important;
                    border-color: rgba(251, 191, 36, 0.28) !important;
                    color: #fbbf24 !important;
                }

                body.dark-mode .kw-workspace .kw-status-selesai {
                    background-color: rgba(16, 185, 129, 0.2) !important;
                    border-color: rgba(52, 211, 153, 0.28) !important;
                    color: #34d399 !important;
                }

                body.dark-mode .kw-workspace .kw-empty-icon {
                    background-color: rgba(13, 148, 136, 0.2) !important;
                    border-color: rgba(45, 212, 191, 0.28) !important;
                    color: #2dd4bf !important;
                }

                .kw-workspace .kw-tasks-header {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    justify-content: space-between;
                    gap: 16px;
                    padding-bottom: 18px;
                    margin-bottom: 18px;
                    border-bottom: 1px solid #f1f5f9;
                }

                .kw-workspace .kw-tasks-title {
                    font-size: 1.15rem;
                    font-weight: 800;
                    color: var(--kw-ink);
                    margin: 0 0 4px;
                }

                .kw-workspace .kw-tasks-subtitle {
                    font-size: 0.875rem;
                    color: var(--kw-muted);
                    margin: 0;
                }

                .kw-workspace .kw-filter-group {
                    display: inline-flex;
                    flex-wrap: wrap;
                    gap: 8px;
                    background: #f8fafc;
                    padding: 5px;
                    border-radius: 999px;
                    border: 1px solid var(--kw-border);
                }

                .kw-workspace .kw-filter-btn {
                    border: none;
                    background: transparent;
                    color: #475569;
                    font-size: 0.82rem;
                    font-weight: 700;
                    padding: 7px 15px;
                    border-radius: 999px;
                    cursor: pointer;
                    transition: all 0.2s ease;
                }

                .kw-workspace .kw-filter-btn:hover {
                    color: var(--kw-teal);
                    background: #ecfeff;
                }

                .kw-workspace .kw-filter-btn.is-active {
                    background: var(--kw-teal);
                    color: #ffffff;
                    box-shadow: 0 4px 10px rgba(15, 118, 110, 0.25);
                }

                /* Empty State */
                .kw-workspace .kw-empty-state {
                    text-align: center;
                    padding: 44px 20px;
                    border-radius: 14px;
                    background: #f8fafc;
                    border: 1px dashed #cbd5e1;
                }

                .kw-workspace .kw-empty-icon {
                    width: 72px;
                    height: 72px;
                    margin: 0 auto 16px;
                    border-radius: 20px;
                    background: #f0fdfa;
                    color: #0f766e;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 1.9rem;
                }

                .kw-workspace .kw-empty-title {
                    font-size: 1.05rem;
                    font-weight: 800;
                    color: var(--kw-ink);
                    margin-bottom: 6px;
                }

                .kw-workspace .kw-empty-text {
                    font-size: 0.9rem;
                    color: var(--kw-muted);
                    margin: 0;
                }

                /* Task Cards */
                .kw-workspace .kw-task-list {
                    display: flex;
                    flex-direction: column;
                    gap: 12px;
                }

                .kw-workspace .kw-task-card {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    justify-content: space-between;
                    gap: 16px;
                    padding: 16px 18px;
                    border-radius: 12px;
                    border: 1px solid var(--kw-border);
                    border-left-width: 5px;
                    background: #ffffff;
                    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background-color 0.2s ease;
                }

                .kw-workspace .kw-task-card:hover {
                    transform: translateX(3px);
                    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
                    border-color: #cbd5e1;
                    background-color: #fcfdfe;
                }

                .kw-workspace .kw-task-card.is-proses {
                    border-left-color: #f59e0b;
                }

                .kw-workspace .kw-task-card.is-selesai {
                    border-left-color: #10b981;
                }

                .kw-workspace .kw-task-card.is-hidden {
                    display: none;
                }

                .kw-workspace .kw-task-main {
                    flex: 1 1 280px;
                    min-width: 0;
                }

                .kw-workspace .kw-task-title {
                    font-size: 1rem;
                    font-weight: 800;
                    color: var(--kw-ink);
                    margin: 0 0 10px;
                    line-height: 1.4;
                }

                .kw-workspace .kw-task-chips {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 8px;
                }

                .kw-workspace .kw-chip {
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                    padding: 5px 11px;
                    border-radius: 8px;
                    font-size: 0.78rem;
                    font-weight: 700;
                }

                .kw-workspace .kw-chip-start {
                    background: #eff6ff;
                    color: #1d4ed8;
                }

                .kw-workspace .kw-chip-deadline {
                    background: #f1f5f9;
                    color: #334155;
                }

                .kw-workspace .kw-chip-overdue {
                    background: var(--kw-rose-soft);
                    color: #be123c;
                }

                .kw-workspace .kw-task-actions {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    gap: 10px;
                }

                .kw-workspace .kw-status-pill {
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                    padding: 6px 13px;
                    border-radius: 999px;
                    font-size: 0.78rem;
                    font-weight: 800;
                }

                .kw-workspace .kw-status-proses {
                    background: #fef3c7;
                    color: #b45309;
                }

                .kw-workspace .kw-status-selesai {
                    background: #d1fae5;
                    color: #047857;
                }

                .kw-workspace .kw-btn-complete {
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                    border: none;
                    border-radius: 9px;
                    background: #059669;
                    color: #ffffff;
                    font-size: 0.82rem;
                    font-weight: 700;
                    padding: 8px 14px;
                    cursor: pointer;
                    box-shadow: 0 4px 10px rgba(5, 150, 105, 0.22);
                    transition: background-color 0.2s ease, box-shadow 0.2s ease;
                }

                .kw-workspace .kw-btn-complete:hover {
                    background: #047857;
                    box-shadow: 0 6px 16px rgba(15, 118, 110, 0.22);
                }

                .kw-workspace .kw-filter-empty {
                    display: none;
                    text-align: center;
                    padding: 28px 16px;
                    border-radius: 12px;
                    background: #f8fafc;
                    color: var(--kw-muted);
                    font-size: 0.9rem;
                    font-weight: 600;
                }

                .kw-workspace .kw-filter-empty.is-visible {
                    display: block;
                }

                @media (max-width: 767.98px) {
                    .kw-workspace .kw-hero {
                        padding: 22px 18px;
                    }

                    .kw-workspace .kw-hero-title {
                        font-size: 1.4rem;
                    }

                    .kw-workspace .kw-progress-glass {
                        flex: 1 1 100%;
                    }

                    .kw-workspace .kw-tasks-panel {
                        padding: 18px;
                    }

                    .kw-workspace .kw-filter-group {
                        width: 100%;
                        justify-content: space-between;
                    }

                    .kw-workspace .kw-filter-btn {
                        flex: 1 1 auto;
                        text-align: center;
                    }
                }
            </style>

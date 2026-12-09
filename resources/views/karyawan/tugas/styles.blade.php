    <style>
        .kt-page .kt-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .kt-page .kt-header-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background-color: #0d9488;
            color: #ffffff;
            font-size: 1rem;
        }

        .kt-page .kt-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 2px;
        }

        .kt-page .kt-subtitle {
            font-size: 0.875rem;
            color: #64748b;
            margin: 0;
        }

        .kt-page .kt-pdf-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #e11d48;
            color: #ffffff;
            border-radius: 8px;
            padding: 8px 15px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.2s ease;
        }

        .kt-page .kt-pdf-btn:hover {
            background-color: #be123c;
            color: #ffffff;
            text-decoration: none;
        }

        .kt-page .tugas-main-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-top: 4px solid #0d9488;
            border-radius: 14px;
            padding: 24px;
        }

        .kt-page .kt-top-meta { border-bottom-color: #e2e8f0; }

        .kt-page .kt-badge-active {
            background-color: #d1fae5;
            color: #065f46;
        }

        .kt-page .kt-badge-neutral {
            background-color: #e0f2fe;
            color: #075985;
        }

        .kt-page .kt-deadline-badge {
            background-color: #fef3c7;
            color: #92400e;
        }

        .kt-page .tugas-highlight-box {
            background-color: #f0fdfa;
            border: 1px solid #99f6e4;
            border-left: 4px solid #0d9488;
            border-radius: 10px;
            padding: 16px 18px;
        }

        .kt-page .kt-section-label {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #0f766e;
            margin-bottom: 6px;
        }

        .kt-page .kt-task-text {
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.6;
            margin: 0;
            word-break: break-word;
        }

        .kt-page .kt-info-item {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
        }

        .kt-page .kt-info-item--start { border-left: 3px solid #0284c7; }
        .kt-page .kt-info-item--deadline { border-left: 3px solid #ff6b4a; }
        .kt-page .kt-info-item--penerima { border-left: 3px solid #0d9488; }
        .kt-page .kt-info-item--email { border-left: 3px solid #10b981; }

        .kt-page .kt-info-head {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
        }

        .kt-page .kt-info-icon { font-size: 0.85rem; }
        .kt-page .kt-info-icon--start { color: #0284c7; }
        .kt-page .kt-info-icon--deadline { color: #ff6b4a; }
        .kt-page .kt-info-icon--penerima { color: #0d9488; }
        .kt-page .kt-info-icon--email { color: #10b981; }

        .kt-page .kt-info-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 0;
        }

        .kt-page .kt-info-value {
            font-size: 0.92rem;
            font-weight: 700;
            color: #0f172a;
            word-break: break-word;
        }

        .kt-page .kt-empty-icon {
            background-color: #ccfbf1;
            color: #0d9488;
        }

        .kt-page .tugas-empty-btn { margin-top: 2px; }

        body.dark-mode .kt-page .kt-header-icon {
            background-color: #134e4a !important;
            color: #99f6e4 !important;
        }

        body.dark-mode .kt-page .tugas-main-card {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            border-top-color: #0d9488 !important;
            color: #f1f5f9 !important;
        }

        body.dark-mode .kt-page .kt-top-meta { border-bottom-color: #334155 !important; }

        body.dark-mode .kt-page .tugas-highlight-box {
            background-color: #134e4a !important;
            border-color: #0f766e !important;
            border-left-color: #0d9488 !important;
            color: #f0fdfa !important;
        }

        body.dark-mode .kt-page .kt-task-text { color: #f0fdfa !important; }
        body.dark-mode .kt-page .kt-section-label { color: #99f6e4 !important; }

        body.dark-mode .kt-page .kt-info-item {
            background-color: #162032 !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
        }

        body.dark-mode .kt-page .kt-info-label { color: #cbd5e1 !important; }
        body.dark-mode .kt-page .kt-info-value { color: #f8fafc !important; }
        body.dark-mode .kt-page .kt-info-icon--start { color: #2dd4bf !important; }
        body.dark-mode .kt-page .kt-info-icon--deadline { color: #ff8a65 !important; }
        body.dark-mode .kt-page .kt-info-icon--penerima { color: #2dd4bf !important; }
        body.dark-mode .kt-page .kt-info-icon--email { color: #34d399 !important; }

        body.dark-mode .kt-page .kt-badge-active {
            background-color: rgba(16, 185, 129, 0.2) !important;
            border-color: rgba(52, 211, 153, 0.28) !important;
            color: #34d399 !important;
        }

        body.dark-mode .kt-page .kt-badge-neutral {
            background-color: rgba(13, 148, 136, 0.2) !important;
            border-color: rgba(45, 212, 191, 0.28) !important;
            color: #2dd4bf !important;
        }

        body.dark-mode .kt-page .kt-deadline-badge {
            background-color: rgba(245, 158, 11, 0.2) !important;
            border-color: rgba(251, 191, 36, 0.28) !important;
            color: #fbbf24 !important;
        }

        body.dark-mode .kt-page .kt-empty-icon {
            background-color: rgba(13, 148, 136, 0.2) !important;
            border-color: rgba(45, 212, 191, 0.28) !important;
            color: #2dd4bf !important;
        }

        body.dark-mode .kt-page .tugas-empty-btn {
            background-color: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
        }

        body.dark-mode .kt-page .tugas-empty-btn:hover,
        body.dark-mode .kt-page .tugas-empty-btn:focus {
            background-color: #0d9488 !important;
            border-color: #0d9488 !important;
            color: #ffffff !important;
        }

        body.dark-mode .kt-page .kt-pdf-btn {
            background-color: #e11d48 !important;
            color: #ffffff !important;
        }
    </style>
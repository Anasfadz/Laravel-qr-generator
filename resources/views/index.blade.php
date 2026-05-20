<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - QR Aura</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --bg-base: #0b0f19;
            --bg-surface: #131b2e;
            --bg-surface-hover: #1c2742;
            --bg-panel: rgba(19, 27, 46, 0.6);
            --border-color: #223152;
            --border-hover: #314675;
            --color-primary: #6366f1;
            --color-secondary: #a855f7;
            --color-danger: #ef4444;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --font-display: 'Outfit', 'Inter', sans-serif;
            --font-sans: 'Inter', sans-serif;
            --transition-speed: 0.25s;
        }

        [data-theme="light"] {
            --bg-base: #f8fafc;
            --bg-surface: #ffffff;
            --bg-surface-hover: #f1f5f9;
            --bg-panel: rgba(255, 255, 255, 0.8);
            --border-color: #e2e8f0;
            --border-hover: #cbd5e1;
            --color-primary: #4f46e5;
            --color-secondary: #9333ea;
            --color-danger: #dc2626;
            --text-main: #0f172a;
            --text-muted: #64748b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg-base);
            color: var(--text-main);
            font-family: var(--font-sans);
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color var(--transition-speed) ease, color var(--transition-speed) ease;
            overflow-x: hidden;
        }

        .ambient-glow-1 {
            position: absolute;
            top: -10%;
            left: -10%;
            width: 50%;
            height: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.06) 0%, rgba(0, 0, 0, 0) 70%);
            z-index: 0;
            pointer-events: none;
        }

        .ambient-glow-2 {
            position: absolute;
            bottom: -10%;
            right: -10%;
            width: 50%;
            height: 50%;
            background: radial-gradient(circle, rgba(168, 85, 247, 0.06) 0%, rgba(0, 0, 0, 0) 70%);
            z-index: 0;
            pointer-events: none;
        }

        header {
            position: relative;
            z-index: 10;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 2rem;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
            border-bottom: 1px solid var(--border-color);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: var(--text-main);
        }

        .logo-icon {
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.35);
        }

        .logo-text {
            font-family: var(--font-display);
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            background: linear-gradient(135deg, var(--text-main), var(--text-muted));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .theme-toggle {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            color: var(--text-muted);
            width: 40px;
            height: 40px;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all var(--transition-speed) ease;
        }

        .theme-toggle:hover {
            color: var(--text-main);
            border-color: var(--border-hover);
            transform: translateY(-1px);
        }

        .user-badge {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            padding: 0.5rem 1rem;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .btn-logout {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            color: var(--text-muted);
            padding: 0.5rem 1rem;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all var(--transition-speed) ease;
        }

        .btn-logout:hover {
            color: var(--color-danger);
            border-color: rgba(239, 68, 68, 0.3);
            background-color: rgba(239, 68, 68, 0.05);
            transform: translateY(-1px);
        }

        main {
            flex: 1;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 3rem 2rem;
            position: relative;
            z-index: 10;
        }

        .dashboard-hero {
            margin-bottom: 3rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .hero-title {
            font-family: var(--font-display);
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            margin-bottom: 0.5rem;
        }

        .hero-subtitle {
            color: var(--text-muted);
            font-size: 1.1rem;
            max-width: 600px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1.5rem;
            border-radius: 14px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            text-decoration: none;
            border: 1px solid transparent;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            color: white;
            box-shadow: 0 4px 20px rgba(99, 102, 241, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(99, 102, 241, 0.35);
        }

        .btn-secondary {
            background: var(--bg-surface);
            border-color: var(--border-color);
            color: var(--text-main);
        }

        .btn-secondary:hover {
            border-color: var(--border-hover);
            transform: translateY(-2px);
        }

        .search-bar {
            display: flex;
            align-items: center;
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 0 1rem;
            width: 100%;
            max-width: 400px;
            height: 48px;
            transition: border-color 0.2s;
        }

        .search-bar:focus-within {
            border-color: var(--color-primary);
        }

        .search-bar input {
            background: none;
            border: none;
            color: var(--text-main);
            padding: 0.5rem;
            width: 100%;
            outline: none;
            font-size: 0.95rem;
        }

        .search-bar i {
            color: var(--text-muted);
        }

        /* Table styles */
        .history-table-wrapper {
            background: var(--bg-panel);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 800px;
        }

        .history-table th {
            padding: 1.25rem 1.5rem;
            font-family: var(--font-sans);
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-main);
            border-bottom: 1px solid var(--border-color);
            background: rgba(255, 255, 255, 0.01);
        }

        .history-table td {
            padding: 1.25rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .history-table tr:last-child td {
            border-bottom: none;
        }

        .history-table tr {
            transition: background var(--transition-speed) ease;
        }

        .history-table tr:hover {
            background: rgba(255, 255, 255, 0.015);
        }

        .table-qr-thumb {
            width: 54px;
            height: 54px;
            border-radius: 10px;
            overflow: hidden;
            background: #ffffff;
            padding: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .table-qr-thumb svg {
            width: 100%;
            height: 100%;
        }

        .action-icon-btn {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--text-muted);
            transition: all var(--transition-speed) ease;
            margin-left: 0.35rem;
        }

        .action-icon-btn:hover {
            border-color: var(--color-primary);
            color: var(--color-primary);
            background: rgba(99, 102, 241, 0.1);
            transform: translateY(-1px);
        }

        .action-icon-btn.btn-delete:hover {
            border-color: var(--color-danger);
            color: var(--color-danger);
            background: rgba(239, 68, 68, 0.1);
        }

        .action-icon-btn.btn-view:hover {
            border-color: var(--color-secondary);
            color: var(--color-secondary);
            background: rgba(168, 85, 247, 0.1);
        }

        .btn-clear-history {
            background: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-muted);
            padding: 0.5rem 1rem;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all var(--transition-speed) ease;
            margin-top: 1.5rem;
            float: right;
        }

        .btn-clear-history:hover {
            color: var(--color-danger);
            border-color: rgba(239, 68, 68, 0.3);
            background-color: rgba(239, 68, 68, 0.05);
        }

        /* Modal Styles */
        .modal {
            display: flex;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }
        .modal.active {
            opacity: 1;
            pointer-events: auto;
        }

        /* Toast Styles */
        .toast {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            padding: 1rem 1.5rem;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 1000;
            transform: translateY(1.5rem);
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .toast.active {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }

        .toast-icon {
            color: var(--color-success);
        }

        footer {
            margin-top: auto;
            border-top: 1px solid var(--border-color);
            padding: 2rem;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        footer a {
            color: var(--color-primary);
            text-decoration: none;
        }

        @media (max-width: 640px) {
            .user-badge {
                display: none;
            }
            .btn-logout span {
                display: none;
            }
            .dashboard-hero {
                align-items: flex-start;
                flex-direction: column;
            }
            .btn {
                width: 100%;
                justify-content: center;
            }
            .search-bar {
                max-width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="ambient-glow-1"></div>
    <div class="ambient-glow-2"></div>

    <header>
        <a href="/" class="logo-container">
            <div class="logo-icon">
                <i data-lucide="qr-code"></i>
            </div>
            <span class="logo-text">QR Aura</span>
        </a>
        <div class="header-actions">
            <button class="theme-toggle" id="themeToggle" title="Toggle Theme">
                <i data-lucide="sun" id="themeIcon"></i>
            </button>
            <div class="user-badge" title="Logged in as Admin">
                <i data-lucide="user" size="14"></i>
                <span>{{ auth()->user()->email }}</span>
            </div>
            <form action="/logout" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout" title="Logout">
                    <i data-lucide="log-out" size="15"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </header>

    <main>
        <div class="dashboard-hero">
            <div>
                <h1 class="hero-title">My QR Codes</h1>
                <p class="hero-subtitle">Organize, view, download, or edit your premium custom QR codes.</p>
            </div>
            <a href="/create" class="btn btn-primary">
                <i data-lucide="plus"></i> Generate New QR
            </a>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; gap: 1rem; flex-wrap: wrap;">
            <div class="search-bar">
                <i data-lucide="search" size="18"></i>
                <input type="text" id="searchInput" placeholder="Search title, URL, or description..." oninput="filterHistory()">
            </div>
        </div>

        <div class="history-table-wrapper" style="overflow-x: auto;">
            <table class="history-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">QR</th>
                        <th>Title & Description</th>
                        <th>Short Link (Tracking)</th>
                        <th>Destination Link</th>
                        <th style="width: 100px; text-align: center;">Scans</th>
                        <th style="width: 140px;">Date</th>
                        <th style="width: 180px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody id="historyTableBody">
                    <!-- Dynamically populated -->
                </tbody>
            </table>
            <div id="historyTableEmpty" style="display: none; padding: 5rem 2rem; text-align: center; color: var(--text-muted);">
                <i data-lucide="history" size="44" style="margin-bottom: 0.75rem; opacity: 0.5;"></i>
                <p style="font-weight: 500; font-size: 1.1rem; margin-bottom: 0.25rem;">No QR codes found</p>
                <p style="font-size: 0.9rem;">Generate a QR code to see it listed here.</p>
            </div>
        </div>

        <button class="btn-clear-history" id="btnClearHistory" onclick="clearHistory()" style="display: none;">
            <i data-lucide="trash-2" size="15"></i>
            Clear History
        </button>
    </main>

    <!-- Modal for viewing QR Code -->
    <div id="qrModal" class="modal" style="display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.85); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(8px); transition: all 0.3s ease;">
        <div class="modal-content" style="background: var(--bg-panel); border: 1px solid var(--border-color); padding: 2rem; border-radius: 24px; max-width: 550px; width: 90%; text-align: center; position: relative; box-shadow: 0 20px 50px rgba(0,0,0,0.6);">
            <button onclick="closeQrModal()" style="position: absolute; top: 1.25rem; right: 1.25rem; background: none; border: none; color: var(--text-muted); cursor: pointer; transition: color 0.2s;" title="Close">
                <i data-lucide="x" size="24"></i>
            </button>
            <h3 id="modalTitle" style="font-size: 1.35rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.5rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding-right: 1.5rem;">QR Code Title</h3>
            <p id="modalDesc" style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem; overflow-wrap: break-word;">QR Code Description</p>

            <!-- Modal Tabs -->
            <div style="display: flex; border-bottom: 1px solid var(--border-color); margin-bottom: 1.5rem; justify-content: center; gap: 1.5rem;">
                <button onclick="switchModalTab('qr')" id="tabBtnQr" style="background: none; border: none; border-bottom: 2px solid var(--color-primary); color: var(--text-main); font-weight: 700; padding: 0.65rem 1.25rem; cursor: pointer; display: flex; align-items: center; gap: 0.35rem; font-size: 0.95rem; transition: all 0.2s; min-height: 48px; align-self: stretch;">
                    <i data-lucide="qr-code" style="width: 16px; height: 16px;"></i> QR Code
                </button>
                <button onclick="switchModalTab('scans')" id="tabBtnScans" style="background: none; border: none; border-bottom: 2px solid transparent; color: var(--text-muted); font-weight: 600; padding: 0.65rem 1.25rem; cursor: pointer; display: flex; align-items: center; gap: 0.35rem; font-size: 0.95rem; transition: all 0.2s; min-height: 48px; align-self: stretch;">
                    <i data-lucide="bar-chart-3" style="width: 16px; height: 16px;"></i> Scans Analytics
                </button>
            </div>

            <!-- QR Tab Panel -->
            <div id="tabContentQr">
                <div style="background: white; border-radius: 16px; padding: 1.25rem; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1.75rem; border: 1px solid var(--border-color); box-shadow: 0 8px 24px rgba(0,0,0,0.15);">
                    <div id="modalQrDisplay" style="width: 260px; height: 260px; display: flex; align-items: center; justify-content: center;">
                        <!-- SVG injected dynamically -->
                    </div>
                </div>
                <div style="display: flex; gap: 0.75rem;">
                    <button class="btn btn-primary" id="btnModalDownloadSvg" style="flex: 1; padding: 0.8rem 1rem; border-radius: 12px;">
                        <i data-lucide="download" size="16"></i> SVG
                    </button>
                    <button class="btn btn-secondary" id="btnModalDownloadPng" style="flex: 1; padding: 0.8rem 1rem; border-radius: 12px;">
                        <i data-lucide="image" size="16"></i> PNG
                    </button>
                </div>
            </div>

            <!-- Scans Tab Panel -->
            <div id="tabContentScans" style="display: none; text-align: left;">
                <div style="max-height: 300px; overflow-y: auto; border: 1px solid var(--border-color); border-radius: 14px; background: rgba(0, 0, 0, 0.2);">
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--border-color); background: rgba(255, 255, 255, 0.02);">
                                <th style="padding: 0.75rem; font-weight: 600; color: var(--text-main); text-align: left;">Device / OS</th>
                                <th style="padding: 0.75rem; font-weight: 600; color: var(--text-main); text-align: left;">IP Address</th>
                                <th style="padding: 0.75rem; font-weight: 600; color: var(--text-main); text-align: right;">Time</th>
                            </tr>
                        </thead>
                        <tbody id="modalScansTableBody">
                            <!-- Scans dynamic rows -->
                        </tbody>
                    </table>
                    <div id="modalScansEmpty" style="display: none; padding: 3rem 1rem; text-align: center; color: var(--text-muted);">
                        <i data-lucide="alert-circle" size="32" style="margin-bottom: 0.5rem; opacity: 0.5;"></i>
                        <p style="font-weight: 500;">No scans recorded yet</p>
                        <p style="font-size: 0.8rem;">When this QR is scanned, details will display here.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Alert Notification -->
    <div class="toast" id="toast">
        <i data-lucide="check-circle-2" class="toast-icon"></i>
        <span id="toastMessage">Success</span>
    </div>

    <footer>
        <p>&copy; 2026 QR Aura. Engineered beautifully with <a href="https://laravel.com" target="_blank">Laravel</a>.</p>
    </footer>

    <script>
        // Init Lucide
        lucide.createIcons();

        let qrHistory = [];

        // Load theme
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const currentTheme = localStorage.getItem('theme') || 'dark';
        document.documentElement.setAttribute('data-theme', currentTheme);
        updateThemeIcon(currentTheme);

        themeToggle.addEventListener('click', () => {
            let theme = document.documentElement.getAttribute('data-theme');
            let newTheme = theme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });

        function updateThemeIcon(theme) {
            if (theme === 'light') {
                themeIcon.setAttribute('data-lucide', 'moon');
            } else {
                themeIcon.setAttribute('data-lucide', 'sun');
            }
            lucide.createIcons();
        }

        // Fetch History
        async function loadHistory() {
            try {
                const response = await fetch('/history');
                const data = await response.json();
                if (data.success) {
                    qrHistory = data.history;
                    renderHistory();
                }
            } catch (err) {
                console.error(err);
            }
        }

        function renderHistory(filteredList = null) {
            const tbody = document.getElementById('historyTableBody');
            const emptyDiv = document.getElementById('historyTableEmpty');
            const clearBtn = document.getElementById('btnClearHistory');
            const list = filteredList !== null ? filteredList : qrHistory;

            if (list.length === 0) {
                tbody.innerHTML = '';
                emptyDiv.style.display = 'block';
                clearBtn.style.display = 'none';
                return;
            }

            emptyDiv.style.display = 'none';
            clearBtn.style.display = qrHistory.length > 0 ? 'block' : 'none';

            tbody.innerHTML = list.map((item) => {
                // Find index in main qrHistory array for modal binding
                const idx = qrHistory.findIndex(q => q.id === item.id);
                const shortUrl = `${window.location.origin}/s/${item.slug || ''}`;
                return `
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 1.25rem 1.5rem; vertical-align: middle;">
                            <div class="table-qr-thumb">
                                ${item.svg}
                            </div>
                        </td>
                        <td style="padding: 1.25rem 1.5rem; vertical-align: middle;">
                            <div style="font-weight: 700; color: var(--text-main); font-size: 1rem; margin-bottom: 0.15rem;" title="${escapeHtml(item.title || 'Untitled QR')}">
                                ${escapeHtml(item.title || 'Untitled QR')}
                            </div>
                            <div style="font-size: 0.8rem; color: var(--text-muted); max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="${escapeHtml(item.description || '')}">
                                ${escapeHtml(item.description || 'No description')}
                            </div>
                        </td>
                        <td style="padding: 1.25rem 1.5rem; vertical-align: middle;">
                            <a href="${escapeHtml(shortUrl)}" target="_blank" style="color: var(--color-primary); font-weight: 700; font-size: 0.9rem; text-decoration: none; max-width: 200px; overflow: hidden; text-overflow: ellipsis; display: inline-block; white-space: nowrap;" title="${escapeHtml(shortUrl)}">
                                /s/${escapeHtml(item.slug || '')}
                            </a>
                        </td>
                        <td style="padding: 1.25rem 1.5rem; vertical-align: middle;">
                            <a href="${escapeHtml(item.url)}" target="_blank" style="color: var(--text-muted); font-weight: 500; font-size: 0.85rem; text-decoration: none; max-width: 200px; overflow: hidden; text-overflow: ellipsis; display: inline-block; white-space: nowrap;" title="${escapeHtml(item.url)}">
                                ${escapeHtml(item.url)}
                            </a>
                        </td>
                        <td style="padding: 1.25rem 1.5rem; vertical-align: middle; text-align: center;">
                            <span style="background: rgba(99, 102, 241, 0.12); color: var(--color-primary); padding: 0.3rem 0.75rem; border-radius: 20px; font-weight: 700; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 0.3rem;">
                                <i data-lucide="bar-chart-2" style="width: 14px; height: 14px;"></i>
                                ${item.scans_count || 0}
                            </span>
                        </td>
                        <td style="padding: 1.25rem 1.5rem; vertical-align: middle;">
                            <div style="font-size: 0.85rem; color: var(--text-muted); white-space: nowrap;">
                                ${new Date(item.created_at).toLocaleString([], { dateStyle: 'short', timeStyle: 'short' })}
                            </div>
                        </td>
                        <td style="padding: 1.25rem 1.5rem; vertical-align: middle; text-align: right; white-space: nowrap;">
                            <button class="action-icon-btn btn-view" onclick="openQrModal(${idx})" title="View QR">
                                <i data-lucide="eye" size="16"></i>
                            </button>
                            <a href="/create?id=${item.id}" class="action-icon-btn" title="Edit QR Settings">
                                <i data-lucide="edit" size="16"></i>
                            </a>
                            <button class="action-icon-btn btn-delete" onclick="deleteHistoryItem(${item.id})" title="Delete">
                                <i data-lucide="trash-2" size="16"></i>
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');

            lucide.createIcons();
        }

        function filterHistory() {
            const query = document.getElementById('searchInput').value.toLowerCase().trim();
            if (!query) {
                renderHistory();
                return;
            }
            const filtered = qrHistory.filter(item => 
                (item.title && item.title.toLowerCase().includes(query)) ||
                (item.description && item.description.toLowerCase().includes(query)) ||
                (item.url && item.url.toLowerCase().includes(query)) ||
                (item.slug && item.slug.toLowerCase().includes(query))
            );
            renderHistory(filtered);
        }

        function switchModalTab(tab) {
            const tabBtnQr = document.getElementById('tabBtnQr');
            const tabBtnScans = document.getElementById('tabBtnScans');
            const tabContentQr = document.getElementById('tabContentQr');
            const tabContentScans = document.getElementById('tabContentScans');

            if (tab === 'qr') {
                tabBtnQr.style.borderBottom = '2px solid var(--color-primary)';
                tabBtnQr.style.color = 'var(--text-main)';
                tabBtnQr.style.fontWeight = '700';

                tabBtnScans.style.borderBottom = '2px solid transparent';
                tabBtnScans.style.color = 'var(--text-muted)';
                tabBtnScans.style.fontWeight = '600';

                tabContentQr.style.display = 'block';
                tabContentScans.style.display = 'none';
            } else {
                tabBtnScans.style.borderBottom = '2px solid var(--color-primary)';
                tabBtnScans.style.color = 'var(--text-main)';
                tabBtnScans.style.fontWeight = '700';

                tabBtnQr.style.borderBottom = '2px solid transparent';
                tabBtnQr.style.color = 'var(--text-muted)';
                tabBtnQr.style.fontWeight = '600';

                tabContentQr.style.display = 'none';
                tabContentScans.style.display = 'block';
            }
            lucide.createIcons();
        }

        async function loadModalScans(qrId) {
            const tbody = document.getElementById('modalScansTableBody');
            const emptyDiv = document.getElementById('modalScansEmpty');
            tbody.innerHTML = '<tr><td colspan="3" style="text-align: center; padding: 2rem; color: var(--text-muted);">Loading scans...</td></tr>';
            emptyDiv.style.display = 'none';

            try {
                const response = await fetch(`/history/${qrId}/scans`);
                const data = await response.json();
                if (data.success) {
                    const scans = data.scans;
                    if (scans.length === 0) {
                        tbody.innerHTML = '';
                        emptyDiv.style.display = 'block';
                        return;
                    }
                    emptyDiv.style.display = 'none';
                    tbody.innerHTML = scans.map(scan => `
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <td style="padding: 0.75rem; vertical-align: middle;">
                                <div style="font-weight: 600; color: var(--text-main);">${escapeHtml(scan.device_type)}</div>
                                <div style="color: var(--text-muted); font-size: 0.75rem;">${escapeHtml(scan.platform)} • ${escapeHtml(scan.browser)}</div>
                            </td>
                            <td style="padding: 0.75rem; vertical-align: middle; font-family: var(--font-mono); color: var(--text-muted);">
                                ${escapeHtml(scan.ip_address || 'Unknown')}
                            </td>
                            <td style="padding: 0.75rem; vertical-align: middle; text-align: right; color: var(--text-muted); font-size: 0.8rem; white-space: nowrap;">
                                ${new Date(scan.created_at).toLocaleString([], { dateStyle: 'short', timeStyle: 'short' })}
                            </td>
                        </tr>
                    `).join('');
                } else {
                    tbody.innerHTML = '<tr><td colspan="3" style="text-align: center; padding: 2rem; color: var(--color-danger);">Failed to load scans</td></tr>';
                }
            } catch (err) {
                console.error(err);
                tbody.innerHTML = '<tr><td colspan="3" style="text-align: center; padding: 2rem; color: var(--color-danger);">Error loading scans</td></tr>';
            }
            lucide.createIcons();
        }

        function openQrModal(idx) {
            const item = qrHistory[idx];
            if (!item) return;

            document.getElementById('modalTitle').textContent = item.title || 'Untitled QR';
            document.getElementById('modalDesc').textContent = item.description || 'No description provided';
            
            const displayDiv = document.getElementById('modalQrDisplay');
            displayDiv.innerHTML = item.svg;

            document.getElementById('btnModalDownloadSvg').onclick = () => {
                const blob = new Blob([item.svg], { type: 'image/svg+xml;charset=utf-8' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `${item.title || 'qr-code'}-${Date.now()}.svg`;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            };

            document.getElementById('btnModalDownloadPng').onclick = () => {
                const size = 400;
                const canvas = document.createElement('canvas');
                canvas.width = size;
                canvas.height = size;
                const ctx = canvas.getContext('2d');
                const img = new Image();
                const svgBlob = new Blob([item.svg], { type: 'image/svg+xml;charset=utf-8' });
                const reader = new FileReader();

                reader.onload = function(e) {
                    img.src = e.target.result;
                    img.onload = function() {
                        ctx.drawImage(img, 0, 0, size, size);
                        const pngUrl = canvas.toDataURL('image/png');
                        const a = document.createElement('a');
                        a.href = pngUrl;
                        a.download = `${item.title || 'qr-code'}-${Date.now()}.png`;
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                    };
                };
                reader.readAsDataURL(svgBlob);
            };

            // Switch to default QR Tab and trigger async fetch of scans
            switchModalTab('qr');
            loadModalScans(item.id);

            const modal = document.getElementById('qrModal');
            modal.style.display = 'flex';
            setTimeout(() => modal.classList.add('active'), 10);
            lucide.createIcons();
        }

        function closeQrModal() {
            const modal = document.getElementById('qrModal');
            modal.classList.remove('active');
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }

        async function clearHistory() {
            if (!confirm('Are you sure you want to clear your entire history?')) return;
            try {
                const response = await fetch('/history/clear', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                const data = await response.json();
                if (data.success) {
                    qrHistory = [];
                    renderHistory();
                    showToast('History cleared successfully!');
                }
            } catch (err) {
                console.error(err);
                showToast('Failed to clear history.', 'error');
            }
        }

        async function deleteHistoryItem(id) {
            if (!confirm('Are you sure you want to delete this QR code?')) return;
            try {
                const response = await fetch(`/history/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                const data = await response.json();
                if (data.success) {
                    qrHistory = qrHistory.filter(item => item.id !== id);
                    renderHistory();
                    showToast('QR Code deleted successfully!');
                }
            } catch (err) {
                console.error(err);
                showToast('Failed to delete QR code.', 'error');
            }
        }

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMsg = document.getElementById('toastMessage');
            toastMsg.textContent = message;
            toast.classList.add('active');
            setTimeout(() => {
                toast.classList.remove('active');
            }, 3000);
        }

        function escapeHtml(text) {
            if (!text) return '';
            return text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // On Load
        window.addEventListener('DOMContentLoaded', loadHistory);
    </script>
</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Aura - Premium QR Code Generator</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --bg-base: #0b0f19;
            --bg-surface: #131b2e;
            --bg-surface-hover: #1c2742;
            --border-color: #223152;
            --border-hover: #314675;
            --color-primary: #6366f1;
            --color-secondary: #a855f7;
            --color-success: #10b981;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --text-inverse: #0f172a;
            --font-display: 'Outfit', 'Inter', sans-serif;
            --font-sans: 'Inter', sans-serif;
            --glow-color: rgba(99, 102, 241, 0.15);
            --transition-speed: 0.25s;
        }

        [data-theme="light"] {
            --bg-base: #f8fafc;
            --bg-surface: #ffffff;
            --bg-surface-hover: #f1f5f9;
            --border-color: #e2e8f0;
            --border-hover: #cbd5e1;
            --color-primary: #4f46e5;
            --color-secondary: #9333ea;
            --color-success: #059669;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --text-inverse: #ffffff;
            --glow-color: rgba(79, 70, 229, 0.08);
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

        /* Ambient glows for premium feel */
        .ambient-glow-1 {
            position: absolute;
            top: -10%;
            left: -10%;
            width: 50%;
            height: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.08) 0%, rgba(0, 0, 0, 0) 70%);
            z-index: 0;
            pointer-events: none;
        }

        .ambient-glow-2 {
            position: absolute;
            bottom: -10%;
            right: -10%;
            width: 50%;
            height: 50%;
            background: radial-gradient(circle, rgba(168, 85, 247, 0.08) 0%, rgba(0, 0, 0, 0) 70%);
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
            padding: 0.5rem;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px var(--glow-color);
        }

        .logo-text {
            font-family: var(--font-display);
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(to right, var(--text-main), var(--text-muted));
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
            color: var(--text-main);
            padding: 0.6rem;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all var(--transition-speed) ease;
        }

        .theme-toggle:hover {
            border-color: var(--border-hover);
            transform: scale(1.05);
        }

        main {
            position: relative;
            z-index: 10;
            flex: 1;
            width: 100%;
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 2.5rem;
        }

        @media (max-width: 1024px) {
            main {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }

        .panel {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            transition: border-color var(--transition-speed) ease;
        }

        .panel:hover {
            border-color: var(--border-hover);
        }

        .panel-title {
            font-family: var(--font-display);
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .form-group {
            margin-bottom: 1.75rem;
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 0.6rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 1.25rem;
            color: var(--text-muted);
            pointer-events: none;
        }

        .text-input {
            width: 100%;
            background-color: var(--bg-base);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 1.1rem 1.25rem 1.1rem 3.25rem;
            color: var(--text-main);
            font-family: var(--font-sans);
            font-size: 1.05rem;
            transition: all var(--transition-speed) ease;
        }

        .text-input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px var(--glow-color);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        @media (max-width: 640px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .select-input {
            width: 100%;
            background-color: var(--bg-base);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 1rem 1.25rem;
            color: var(--text-main);
            font-family: var(--font-sans);
            font-size: 1rem;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3E%3C/svg%3E");
            background-position: right 1.25rem center;
            background-repeat: no-repeat;
            background-size: 1.25rem;
            transition: all var(--transition-speed) ease;
        }

        .select-input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px var(--glow-color);
        }

        .range-container {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .range-slider {
            flex: 1;
            height: 6px;
            -webkit-appearance: none;
            background: var(--border-color);
            border-radius: 3px;
            outline: none;
            transition: background var(--transition-speed) ease;
        }

        .range-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
            transition: transform 0.15s ease;
        }

        .range-slider::-webkit-slider-thumb:hover {
            transform: scale(1.15);
        }

        .range-value {
            min-width: 3rem;
            text-align: right;
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 1.05rem;
        }

        /* Option cards for block styling */
        .options-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }

        .option-card {
            background-color: var(--bg-base);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 1rem 0.5rem;
            text-align: center;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .option-card input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .option-card:hover {
            border-color: var(--border-hover);
            transform: translateY(-2px);
        }

        .option-card.selected {
            border-color: var(--color-primary);
            background-color: rgba(99, 102, 241, 0.05);
            box-shadow: 0 0 0 2px var(--color-primary);
        }

        .option-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            transition: color var(--transition-speed) ease;
        }

        .option-card.selected .option-icon {
            color: var(--color-primary);
        }

        .option-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
        }

        /* Dynamic Accordion panels for advanced settings */
        .accordion-section {
            border: 1px solid var(--border-color);
            border-radius: 16px;
            margin-bottom: 1.25rem;
            overflow: hidden;
            transition: all var(--transition-speed) ease;
        }

        .accordion-header {
            background-color: var(--bg-surface);
            padding: 1.25rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            user-select: none;
            font-weight: 600;
            transition: background-color var(--transition-speed) ease;
        }

        .accordion-header:hover {
            background-color: var(--bg-surface-hover);
        }

        .accordion-title-box {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .accordion-content {
            padding: 0;
            max-height: 0;
            overflow: hidden;
            background-color: var(--bg-base);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .accordion-section.active .accordion-content {
            padding: 1.5rem;
            max-height: 500px;
            border-top: 1px solid var(--border-color);
        }

        .accordion-arrow {
            transition: transform var(--transition-speed) ease;
            color: var(--text-muted);
        }

        .accordion-section.active .accordion-arrow {
            transform: rotate(180deg);
        }

        /* Color customizers */
        .color-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
        }

        .color-row:last-child {
            margin-bottom: 0;
        }

        .color-info {
            display: flex;
            flex-direction: column;
        }

        .color-title {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .color-desc {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .color-picker-wrapper {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            padding: 0.5rem 0.75rem;
            border-radius: 12px;
        }

        .color-picker-input {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            width: 32px;
            height: 32px;
            background-color: transparent;
            border: none;
            cursor: pointer;
        }

        .color-picker-input::-webkit-color-swatch {
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        .color-hex-text {
            font-family: monospace;
            font-size: 0.9rem;
            font-weight: 600;
            width: 5.5rem;
            border: none;
            background: transparent;
            color: var(--text-main);
            text-transform: uppercase;
        }

        .color-hex-text:focus {
            outline: none;
        }

        /* Switch toggles */
        .switch-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
        }

        .switch-label-box {
            display: flex;
            flex-direction: column;
        }

        .switch-title {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .switch-desc {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 46px;
            height: 24px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: var(--border-color);
            transition: .3s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: var(--color-primary);
        }

        input:focus+.slider {
            box-shadow: 0 0 1px var(--color-primary);
        }

        input:checked+.slider:before {
            transform: translateX(22px);
        }

        /* Sub-forms nested inside accordion that are shown only when switch is active */
        .switch-subform {
            display: none;
            margin-top: 1.25rem;
            padding-top: 1.25rem;
            border-top: 1px dashed var(--border-color);
        }

        .switch-subform.visible {
            display: block;
        }

        /* Preview Panel Styles */
        .preview-panel {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: sticky;
            top: 2rem;
            min-height: 480px;
        }

        .qr-card-container {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2rem;
        }

        .qr-frame {
            background-color: var(--bg-base);
            border: 1px solid var(--border-color);
            padding: 2rem;
            border-radius: 28px;
            position: relative;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 320px;
            height: 320px;
            transition: all var(--transition-speed) ease;
        }

        .qr-frame::after {
            content: '';
            position: absolute;
            inset: -2px;
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            border-radius: 30px;
            z-index: -1;
            opacity: 0.15;
            transition: opacity var(--transition-speed) ease;
        }

        .qr-frame:hover::after {
            opacity: 0.3;
        }

        .qr-display {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-display svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .loading-overlay {
            position: absolute;
            inset: 0;
            background-color: rgba(19, 27, 46, 0.85);
            backdrop-filter: blur(8px);
            border-radius: 28px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
            z-index: 5;
        }

        .loading-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        .spinner {
            width: 48px;
            height: 48px;
            border: 4px solid var(--border-color);
            border-top: 4px solid var(--color-primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .loading-text {
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--text-main);
        }

        .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            width: 100%;
            max-width: 320px;
        }

        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.9rem 1.25rem;
            border-radius: 14px;
            font-family: var(--font-sans);
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            border: none;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            color: white;
            box-shadow: 0 4px 15px var(--glow-color);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.3);
        }

        .btn-secondary {
            background-color: var(--bg-base);
            border: 1px solid var(--border-color);
            color: var(--text-main);
        }

        .btn-secondary:hover {
            border-color: var(--border-hover);
            background-color: var(--bg-surface-hover);
            transform: translateY(-2px);
        }

        .btn-full {
            grid-column: span 2;
        }

        /* Alert Toast */
        .toast {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background-color: var(--bg-surface);
            border: 1px solid var(--color-success);
            color: var(--text-main);
            padding: 1rem 1.5rem;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transform: translateY(150%);
            transition: transform 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            z-index: 100;
        }

        .toast.active {
            transform: translateY(0);
        }

        .toast-icon {
            color: var(--color-success);
        }

        /* History Section */
        .history-section {
            max-width: 1400px;
            width: 100%;
            margin: 2rem auto 4rem auto;
            padding: 0 2rem;
            position: relative;
            z-index: 10;
        }

        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .history-title {
            font-family: var(--font-display);
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-clear-history {
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            transition: all var(--transition-speed) ease;
        }

        .btn-clear-history:hover {
            color: #ef4444;
            background-color: rgba(239, 68, 68, 0.05);
        }

        .history-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .history-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 18px;
            padding: 1.25rem;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            transition: all var(--transition-speed) ease;
        }

        .history-card:hover {
            border-color: var(--border-hover);
            transform: translateY(-2px);
        }

        .history-qr-thumb {
            width: 64px;
            height: 64px;
            background-color: white;
            border-radius: 10px;
            padding: 0.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-color);
        }

        .history-qr-thumb svg {
            width: 100%;
            height: 100%;
        }

        .history-info {
            flex: 1;
            min-width: 0;
        }

        .history-url {
            font-weight: 600;
            font-size: 0.95rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 0.25rem;
        }

        .history-date {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .history-actions {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .history-btn {
            background-color: var(--bg-base);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 0.4rem;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all var(--transition-speed) ease;
        }

        .history-btn:hover {
            border-color: var(--color-primary);
            background-color: rgba(99, 102, 241, 0.05);
            color: var(--color-primary);
        }

        .history-empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 3rem;
            background-color: var(--bg-surface);
            border: 1px dashed var(--border-color);
            border-radius: 18px;
            color: var(--text-muted);
            font-weight: 500;
        }

        footer {
            margin-top: auto;
            text-align: center;
            padding: 2rem;
            border-top: 1px solid var(--border-color);
            font-size: 0.85rem;
            color: var(--text-muted);
            position: relative;
            z-index: 10;
        }

        footer a {
            color: var(--color-primary);
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        .user-badge {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.2);
            color: var(--color-primary);
            padding: 0.4rem 0.8rem;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        [data-theme="light"] .user-badge {
            background: rgba(79, 70, 229, 0.05);
            border-color: rgba(79, 70, 229, 0.15);
        }

        .btn-logout {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            color: var(--text-muted);
            padding: 0.4rem 0.8rem;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.35rem;
            font-family: var(--font-sans);
            font-size: 0.85rem;
            font-weight: 600;
            transition: all var(--transition-speed) ease;
        }

        .btn-logout:hover {
            color: #ef4444;
            border-color: rgba(239, 68, 68, 0.3);
            background-color: rgba(239, 68, 68, 0.05);
            transform: translateY(-1px);
        }

        @media (max-width: 640px) {
            .user-badge {
                display: none;
            }

            .btn-logout span {
                display: none;
            }
        }

        /* History Table Styles */
        .history-table th {
            padding: 1.25rem 1.5rem;
            font-family: var(--font-sans);
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-main);
            border-bottom: 1px solid var(--border-color);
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
            background: rgba(255, 255, 255, 0.01);
        }
        .table-qr-thumb {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            overflow: hidden;
            background: #ffffff;
            padding: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-color);
        }
        .table-qr-thumb svg {
            width: 100%;
            height: 100%;
        }
        .action-icon-btn {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--text-muted);
            transition: all var(--transition-speed) ease;
            margin-left: 0.25rem;
        }
        .action-icon-btn:hover {
            border-color: var(--color-primary);
            color: var(--color-primary);
            background: rgba(99, 102, 241, 0.1);
            transform: translateY(-1px);
        }
        .action-icon-btn.btn-delete:hover {
            border-color: #ef4444;
            color: #ef4444;
            background: rgba(239, 68, 68, 0.1);
        }
        .action-icon-btn.btn-view:hover {
            border-color: var(--color-secondary);
            color: var(--color-secondary);
            background: rgba(168, 85, 247, 0.1);
        }

        /* Modal Transitions */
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
                <span class="user-email">{{ auth()->user()->email }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout" title="Log Out">
                    <i data-lucide="log-out" size="14"></i>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </header>

    <div style="max-width: 1400px; width: 100%; margin: 1.5rem auto 0 auto; padding: 0 2rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; position: relative; z-index: 10;">
        <a href="/" class="btn btn-secondary" style="padding: 0.6rem 1.2rem; border-radius: 12px; font-size: 0.9rem; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; background: var(--bg-surface); border: 1px solid var(--border-color); color: var(--text-main);">
            <i data-lucide="arrow-left" size="16"></i> Back to Dashboard
        </a>
        <h1 style="font-family: var(--font-display); font-size: 2rem; font-weight: 800; letter-spacing: -0.025em; margin: 0; background: linear-gradient(135deg, var(--text-main), var(--text-muted)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            @if(isset($qrCode)) Edit QR Code @else Design QR Code @endif
        </h1>
    </div>

    <main>
        <!-- Customization Form Panel -->
        <section class="panel">
            <h2 class="panel-title">
                <i data-lucide="sliders-horizontal" style="color: var(--color-primary);"></i>
                Configure QR Code
            </h2>

            <form id="qrForm" onsubmit="event.preventDefault();">
                <!-- Title & Description Group -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="qr_title">
                            <i data-lucide="type" size="16"></i> Title
                        </label>
                        <div class="input-wrapper">
                            <i data-lucide="heading" class="input-icon"></i>
                            <input type="text" id="qr_title" name="qr_title" class="text-input" placeholder="My QR Code Title" autocomplete="off">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="qr_description">
                            <i data-lucide="align-left" size="16"></i> Description
                        </label>
                        <div class="input-wrapper">
                            <i data-lucide="file-text" class="input-icon"></i>
                            <input type="text" id="qr_description" name="qr_description" class="text-input" placeholder="Enter description details" autocomplete="off">
                        </div>
                    </div>
                </div>

                <!-- URL & Slug Input -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="url">
                            <i data-lucide="link" size="16"></i> Destination Link (URL)
                        </label>
                        <div class="input-wrapper">
                            <i data-lucide="globe" class="input-icon"></i>
                            <input type="text" id="url" name="url" class="text-input" placeholder="https://example.com"
                                value="https://laravel.com" autocomplete="off">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="slug">
                            <i data-lucide="hash" size="16"></i> Custom Short Path (Slug)
                        </label>
                        <div class="input-wrapper">
                            <span class="input-icon" style="font-weight: 700; color: var(--color-primary); font-size: 1rem; pointer-events: none; user-select: none;">/s/</span>
                            <input type="text" id="slug" name="slug" class="text-input" placeholder="e.g. something" autocomplete="off" style="padding-left: 2.75rem;">
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <!-- Size Selector -->
                    <div class="form-group">
                        <label for="size">
                            <i data-lucide="maximize" size="16"></i> Resolution
                        </label>
                        <div class="range-container">
                            <input type="range" id="size" name="size" class="range-slider" min="200" max="800" step="50"
                                value="400">
                            <span class="range-value" id="sizeVal">400px</span>
                        </div>
                    </div>

                    <!-- Margin Selector -->
                    <div class="form-group">
                        <label for="margin">
                            <i data-lucide="square" size="16"></i> Padding (Margin)
                        </label>
                        <div class="range-container">
                            <input type="range" id="margin" name="margin" class="range-slider" min="0" max="8" step="1"
                                value="1">
                            <span class="range-value" id="marginVal">1</span>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <!-- Error Correction -->
                    <div class="form-group">
                        <label for="error_correction">
                            <i data-lucide="shield-check" size="16"></i> Precision Level
                        </label>
                        <select id="error_correction" name="error_correction" class="select-input">
                            <option value="L">Low (7% recovery)</option>
                            <option value="M" selected>Medium (15% recovery)</option>
                            <option value="Q">Quartile (25% recovery)</option>
                            <option value="H">High (30% recovery)</option>
                        </select>
                    </div>

                    <!-- Block Style -->
                    <div class="form-group">
                        <label>
                            <i data-lucide="shapes" size="16"></i> Block Pattern
                        </label>
                        <div class="options-grid">
                            <label class="option-card selected" id="styleSquare">
                                <input type="radio" name="style" value="square" checked>
                                <span class="option-icon"><i data-lucide="layout-grid" size="18"></i></span>
                                <span class="option-label">Square</span>
                            </label>
                            <label class="option-card" id="styleDot">
                                <input type="radio" name="style" value="dot">
                                <span class="option-icon"><i data-lucide="dot-circle" size="18"></i></span>
                                <span class="option-label">Dot</span>
                            </label>
                            <label class="option-card" id="styleRound">
                                <input type="radio" name="style" value="round">
                                <span class="option-icon"><i data-lucide="circle-dot" size="18"></i></span>
                                <span class="option-label">Round</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Eye Style (Square or Circle) -->
                <div class="form-group">
                    <label>
                        <i data-lucide="eye" size="16"></i> Corner Eye Design
                    </label>
                    <div class="options-grid">
                        <label class="option-card selected" id="eyeDefault">
                            <input type="radio" name="eye_style" value="default" checked>
                            <span class="option-icon"><i data-lucide="box" size="18"></i></span>
                            <span class="option-label">Default</span>
                        </label>
                        <label class="option-card" id="eyeSquare">
                            <input type="radio" name="eye_style" value="square">
                            <span class="option-icon"><i data-lucide="square" size="18"></i></span>
                            <span class="option-label">Square</span>
                        </label>
                        <label class="option-card" id="eyeCircle">
                            <input type="radio" name="eye_style" value="circle">
                            <span class="option-icon"><i data-lucide="circle" size="18"></i></span>
                            <span class="option-label">Circle</span>
                        </label>
                    </div>
                </div>

                <!-- Theme Colors & Background Accordion -->
                <div class="accordion-section" id="accordionColors">
                    <div class="accordion-header" onclick="toggleAccordion('accordionColors')">
                        <div class="accordion-title-box">
                            <i data-lucide="palette" style="color: var(--color-primary);" size="18"></i>
                            <span>Colors & Palette</span>
                        </div>
                        <i data-lucide="chevron-down" class="accordion-arrow"></i>
                    </div>
                    <div class="accordion-content">
                        <!-- Foreground Color -->
                        <div class="color-row" id="solidColorRow">
                            <div class="color-info">
                                <span class="color-title">Foreground Color</span>
                                <span class="color-desc">Main QR code pixel color</span>
                            </div>
                            <div class="color-picker-wrapper">
                                <input type="color" id="color" name="color" class="color-picker-input" value="#000000">
                                <input type="text" id="colorHex" class="color-hex-text" value="#000000">
                            </div>
                        </div>

                        <!-- Gradient Switch -->
                        <div class="switch-container">
                            <div class="switch-label-box">
                                <span class="switch-title">Color Gradient</span>
                                <span class="switch-desc">Apply color transition to pixels</span>
                            </div>
                            <label class="switch">
                                <input type="checkbox" id="gradient" name="gradient" onchange="toggleGradientFields()">
                                <span class="slider"></span>
                            </label>
                        </div>

                        <!-- Gradient Fields (Subform) -->
                        <div class="switch-subform" id="gradientSubform">
                            <div class="color-row">
                                <div class="color-info">
                                    <span class="color-title">Gradient Start</span>
                                </div>
                                <div class="color-picker-wrapper">
                                    <input type="color" id="gradient_start" name="gradient_start"
                                        class="color-picker-input" value="#6366f1">
                                    <input type="text" id="gradientStartHex" class="color-hex-text" value="#6366F1">
                                </div>
                            </div>
                            <div class="color-row">
                                <div class="color-info">
                                    <span class="color-title">Gradient End</span>
                                </div>
                                <div class="color-picker-wrapper">
                                    <input type="color" id="gradient_end" name="gradient_end" class="color-picker-input"
                                        value="#a855f7">
                                    <input type="text" id="gradientEndHex" class="color-hex-text" value="#A855F7">
                                </div>
                            </div>
                            <div class="form-group" style="margin-top: 1rem; margin-bottom: 0;">
                                <label for="gradient_type">Transition Direction</label>
                                <select id="gradient_type" name="gradient_type" class="select-input">
                                    <option value="vertical">Vertical</option>
                                    <option value="horizontal">Horizontal</option>
                                    <option value="diagonal">Diagonal</option>
                                    <option value="inverse_diagonal">Inverse Diagonal</option>
                                    <option value="radial">Radial</option>
                                </select>
                            </div>
                        </div>

                        <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 1.25rem 0;">

                        <!-- Background Color -->
                        <div class="color-row" id="bgColorRow">
                            <div class="color-info">
                                <span class="color-title">Background Color</span>
                                <span class="color-desc">Color of backing canvas</span>
                            </div>
                            <div class="color-picker-wrapper">
                                <input type="color" id="bg_color" name="bg_color" class="color-picker-input"
                                    value="#ffffff">
                                <input type="text" id="bgColorHex" class="color-hex-text" value="#FFFFFF">
                            </div>
                        </div>

                        <!-- Transparent Background Switch -->
                        <div class="switch-container" style="margin-bottom: 0;">
                            <div class="switch-label-box">
                                <span class="switch-title">Transparent Canvas</span>
                                <span class="switch-desc">Export without background color</span>
                            </div>
                            <label class="switch">
                                <input type="checkbox" id="bg_transparent" name="bg_transparent"
                                    onchange="toggleBgTransparent()">
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Custom Eye Color Accordion -->
                <div class="accordion-section" id="accordionEyes">
                    <div class="accordion-header" onclick="toggleAccordion('accordionEyes')">
                        <div class="accordion-title-box">
                            <i data-lucide="eye" style="color: var(--color-secondary);" size="18"></i>
                            <span>Corner Eyes Color</span>
                        </div>
                        <i data-lucide="chevron-down" class="accordion-arrow"></i>
                    </div>
                    <div class="accordion-content">
                        <!-- Custom Eye Colors Switch -->
                        <div class="switch-container" style="margin-bottom: 0;">
                            <div class="switch-label-box">
                                <span class="switch-title">Custom Eye Colors</span>
                                <span class="switch-desc">Define unique colors for corner eyes</span>
                            </div>
                            <label class="switch">
                                <input type="checkbox" id="custom_eye" name="custom_eye" onchange="toggleEyeFields()">
                                <span class="slider"></span>
                            </label>
                        </div>

                        <!-- Eye Color Fields (Subform) -->
                        <div class="switch-subform" id="eyeSubform">
                            <div class="color-row">
                                <div class="color-info">
                                    <span class="color-title">Outer Frame Color</span>
                                    <span class="color-desc">The corner square frame</span>
                                </div>
                                <div class="color-picker-wrapper">
                                    <input type="color" id="eye_outer" name="eye_outer" class="color-picker-input"
                                        value="#4f46e5">
                                    <input type="text" id="eyeOuterHex" class="color-hex-text" value="#4F46E5">
                                </div>
                            </div>
                            <div class="color-row" style="margin-bottom: 0;">
                                <div class="color-info">
                                    <span class="color-title">Inner Dot Color</span>
                                    <span class="color-desc">The center block of the eye</span>
                                </div>
                                <div class="color-picker-wrapper">
                                    <input type="color" id="eye_inner" name="eye_inner" class="color-picker-input"
                                        value="#06b6d4">
                                    <input type="text" id="eyeInnerHex" class="color-hex-text" value="#06B6D4">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <!-- Live Preview Panel -->
        <section class="panel preview-panel">
            <div class="qr-card-container">
                <div class="qr-frame">
                    <div class="loading-overlay" id="loadingOverlay">
                        <div class="spinner"></div>
                        <span class="loading-text">Generating...</span>
                    </div>
                    <div class="qr-display" id="qrDisplay">
                        <!-- SVG dynamically rendered here -->
                        <div style="color: var(--text-muted); text-align: center; padding: 1.5rem;">
                            <i data-lucide="qr-code" size="48"
                                style="margin-bottom: 0.75rem; color: var(--border-hover);"></i>
                            <p style="font-weight: 500;">Enter a link to generate</p>
                        </div>
                    </div>
                </div>

                <div class="action-buttons">
                    <button class="btn btn-primary" id="btnDownloadSvg" onclick="downloadSVG()">
                        <i data-lucide="download"></i> Download SVG
                    </button>
                    <button class="btn btn-secondary" id="btnDownloadPng" onclick="downloadPNG()">
                        <i data-lucide="image"></i> Download PNG
                    </button>
                    <button class="btn btn-secondary btn-full" id="btnCopy" onclick="copyImage()">
                        <i data-lucide="copy"></i> Copy QR Image
                    </button>
                </div>
            </div>
        </section>
    </main>



    <!-- Toast Alert Notification -->
    <div class="toast" id="toast">
        <i data-lucide="check-circle-2" class="toast-icon"></i>
        <span id="toastMessage">Success</span>
    </div>

    <footer>
        <p>&copy; 2026 QR Aura. Engineered beautifully with <a href="https://laravel.com" target="_blank">Laravel</a>.
        </p>
    </footer>

    <!-- Main Logic Script -->
    <script>
        // Init Lucide Icons
        lucide.createIcons();

        // UI State
        const activeQrCode = @json($qrCode ?? null);
        let activeId = activeQrCode ? activeQrCode.id : null;
        let currentSvgContent = '';

        // DOM elements
        const qrForm = document.getElementById('qrForm');
        const urlInput = document.getElementById('url');
        const sizeInput = document.getElementById('size');
        const sizeVal = document.getElementById('sizeVal');
        const marginInput = document.getElementById('margin');
        const marginVal = document.getElementById('marginVal');
        const qrDisplay = document.getElementById('qrDisplay');
        const loadingOverlay = document.getElementById('loadingOverlay');
        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toastMessage');

        // Color Picker Dual Input Binding
        setupColorBinding('color', 'colorHex');
        setupColorBinding('gradient_start', 'gradientStartHex');
        setupColorBinding('gradient_end', 'gradientEndHex');
        setupColorBinding('bg_color', 'bgColorHex');
        setupColorBinding('eye_outer', 'eyeOuterHex');
        setupColorBinding('eye_inner', 'eyeInnerHex');

        function setupColorBinding(pickerId, textId) {
            const picker = document.getElementById(pickerId);
            const text = document.getElementById(textId);
            if (!picker || !text) return;

            picker.addEventListener('input', (e) => {
                text.value = e.target.value.toUpperCase();
                debounceGenerate();
            });

            text.addEventListener('input', (e) => {
                let val = e.target.value;
                if (!val.startsWith('#')) {
                    val = '#' + val;
                }
                if (/^#[0-9A-Fa-f]{6}$/.test(val)) {
                    picker.value = val;
                    debounceGenerate();
                }
            });
        }

        // Accordion functionality
        function toggleAccordion(id) {
            const section = document.getElementById(id);
            if (section.classList.contains('active')) {
                section.classList.remove('active');
            } else {
                section.classList.add('active');
            }
        }

        // Subform visibility toggles
        function toggleGradientFields() {
            const isGradient = document.getElementById('gradient').checked;
            const subform = document.getElementById('gradientSubform');
            const solidColorRow = document.getElementById('solidColorRow');

            if (isGradient) {
                subform.classList.add('visible');
                solidColorRow.style.opacity = '0.5';
                solidColorRow.style.pointerEvents = 'none';
            } else {
                subform.classList.remove('visible');
                solidColorRow.style.opacity = '1';
                solidColorRow.style.pointerEvents = 'auto';
            }
            debounceGenerate();
        }

        function toggleBgTransparent() {
            const isTransparent = document.getElementById('bg_transparent').checked;
            const bgColorRow = document.getElementById('bgColorRow');
            if (isTransparent) {
                bgColorRow.style.opacity = '0.5';
                bgColorRow.style.pointerEvents = 'none';
            } else {
                bgColorRow.style.opacity = '1';
                bgColorRow.style.pointerEvents = 'auto';
            }
            debounceGenerate();
        }

        function toggleEyeFields() {
            const isCustomEye = document.getElementById('custom_eye').checked;
            const subform = document.getElementById('eyeSubform');
            if (isCustomEye) {
                subform.classList.add('visible');
            } else {
                subform.classList.remove('visible');
            }
            debounceGenerate();
        }

        // Radio Card Selections
        setupRadioCards('style');
        setupRadioCards('eye_style');

        function setupRadioCards(name) {
            const radios = document.getElementsByName(name);
            radios.forEach(radio => {
                radio.addEventListener('change', (e) => {
                    // Remove selected class from all siblings
                    radios.forEach(r => {
                        r.closest('.option-card').classList.remove('selected');
                    });
                    // Add to current
                    e.target.closest('.option-card').classList.add('selected');
                    debounceGenerate();
                });
            });
        }

        // Slider values updating
        sizeInput.addEventListener('input', (e) => {
            sizeVal.textContent = e.target.value + 'px';
            debounceGenerate();
        });

        marginInput.addEventListener('input', (e) => {
            marginVal.textContent = e.target.value;
            debounceGenerate();
        });

        urlInput.addEventListener('input', debounceGenerate);
        document.getElementById('error_correction').addEventListener('change', debounceGenerate);
        document.getElementById('gradient_type').addEventListener('change', debounceGenerate);

        // Debounce helper
        let generateTimeout;
        function debounceGenerate() {
            clearTimeout(generateTimeout);
            generateTimeout = setTimeout(generateQRCode, 400);
        }

        // Generate QR code
        async function generateQRCode(saveToHistory = false) {
            if (!urlInput.value.trim()) {
                return;
            }

            loadingOverlay.classList.add('active');

            // Gather form data
            const formData = new FormData(qrForm);

            // Append explicit toggle states because checkboxes are omitted from FormData if unchecked
            formData.append('gradient', document.getElementById('gradient').checked ? '1' : '0');
            formData.append('bg_transparent', document.getElementById('bg_transparent').checked ? '1' : '0');
            formData.append('custom_eye', document.getElementById('custom_eye').checked ? '1' : '0');
            formData.append('save_history', saveToHistory ? '1' : '0');
            if (activeId) {
                formData.append('id', activeId);
            }

            try {
                const response = await fetch('/generate', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success && data.svg) {
                    currentSvgContent = data.svg;
                    qrDisplay.innerHTML = data.svg;

                    // Trigger Lucide icons just in case
                    lucide.createIcons();

                    if (data.id) {
                        activeId = data.id;
                    }

                    if (data.slug) {
                        document.getElementById('slug').value = data.slug;
                    }

                    if (saveToHistory) {
                        showToast('QR Code saved successfully!');
                    }
                } else {
                    showToast(data.message || 'Failed to generate QR code', 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('An error occurred during QR generation', 'error');
            } finally {
                loadingOverlay.classList.remove('active');
            }
        }

        function restoreActiveQrCode() {
            if (!activeQrCode) return;

            // Restoring inputs
            urlInput.value = activeQrCode.url || '';
            document.getElementById('slug').value = activeQrCode.slug || '';
            document.getElementById('qr_title').value = activeQrCode.title || '';
            document.getElementById('qr_description').value = activeQrCode.description || '';

            // Restore settings if present
            if (activeQrCode.settings) {
                const settings = typeof activeQrCode.settings === 'string' ? JSON.parse(activeQrCode.settings) : activeQrCode.settings;

                // Bind standard fields
                if (settings.size) {
                    sizeInput.value = settings.size;
                    sizeVal.textContent = settings.size + 'px';
                }
                if (settings.margin) {
                    marginInput.value = settings.margin;
                    marginVal.textContent = settings.margin;
                }
                if (settings.error_correction) {
                    document.getElementById('error_correction').value = settings.error_correction;
                }
                
                // Color settings
                if (settings.color) {
                    document.getElementById('color').value = settings.color;
                    document.getElementById('colorHex').value = settings.color.toUpperCase();
                }
                if (settings.bg_color) {
                    document.getElementById('bg_color').value = settings.bg_color;
                    document.getElementById('bgColorHex').value = settings.bg_color.toUpperCase();
                }

                // Checkboxes/Toggles
                const bgTransparentCheckbox = document.getElementById('bg_transparent');
                bgTransparentCheckbox.checked = settings.bg_transparent === '1' || settings.bg_transparent === 1 || settings.bg_transparent === true;
                toggleBgTransparent();

                const gradientCheckbox = document.getElementById('gradient');
                gradientCheckbox.checked = settings.gradient === '1' || settings.gradient === 1 || settings.gradient === true;
                toggleGradientFields();

                if (settings.gradient_start) {
                    document.getElementById('gradient_start').value = settings.gradient_start;
                    document.getElementById('gradientStartHex').value = settings.gradient_start.toUpperCase();
                }
                if (settings.gradient_end) {
                    document.getElementById('gradient_end').value = settings.gradient_end;
                    document.getElementById('gradientEndHex').value = settings.gradient_end.toUpperCase();
                }
                if (settings.gradient_type) {
                    document.getElementById('gradient_type').value = settings.gradient_type;
                }

                // Style patterns (radio cards)
                const styleVal = settings.style || 'square';
                document.querySelectorAll('input[name="style"]').forEach(radio => {
                    radio.checked = radio.value === styleVal;
                    if (radio.checked) {
                        radio.closest('.option-card').classList.add('selected');
                    } else {
                        radio.closest('.option-card').classList.remove('selected');
                    }
                });

                // Eye styles (radio cards)
                const eyeStyleVal = settings.eye_style || 'default';
                document.querySelectorAll('input[name="eye_style"]').forEach(radio => {
                    radio.checked = radio.value === eyeStyleVal;
                    if (radio.checked) {
                        radio.closest('.option-card').classList.add('selected');
                    } else {
                        radio.closest('.option-card').classList.remove('selected');
                    }
                });

                // Custom eye color settings
                const customEyeCheckbox = document.getElementById('custom_eye');
                customEyeCheckbox.checked = settings.custom_eye === '1' || settings.custom_eye === 1 || settings.custom_eye === true;
                toggleEyeFields();

                if (settings.eye_outer) {
                    document.getElementById('eye_outer').value = settings.eye_outer;
                    document.getElementById('eyeOuterHex').value = settings.eye_outer.toUpperCase();
                }
                if (settings.eye_inner) {
                    document.getElementById('eye_inner').value = settings.eye_inner;
                    document.getElementById('eyeInnerHex').value = settings.eye_inner.toUpperCase();
                }
            }
        }

        // Generate the initial QR code on load
        window.addEventListener('DOMContentLoaded', () => {
            if (activeQrCode) {
                restoreActiveQrCode();
            }
            generateQRCode(false);

            // Trigger history save on blur of URL, Title, Description, or Slug if changed
            let prevUrl = urlInput.value.trim();
            let prevTitle = document.getElementById('qr_title').value.trim();
            let prevDesc = document.getElementById('qr_description').value.trim();
            let prevSlug = document.getElementById('slug').value.trim();

            const checkAndSaveHistory = () => {
                const currentUrl = urlInput.value.trim();
                const currentTitle = document.getElementById('qr_title').value.trim();
                const currentDesc = document.getElementById('qr_description').value.trim();
                const currentSlug = document.getElementById('slug').value.trim();

                if (currentUrl && (currentUrl !== prevUrl || currentTitle !== prevTitle || currentDesc !== prevDesc || currentSlug !== prevSlug)) {
                    generateQRCode(true);
                    prevUrl = currentUrl;
                    prevTitle = currentTitle;
                    prevDesc = currentDesc;
                    prevSlug = currentSlug;
                }
            };

            urlInput.addEventListener('blur', checkAndSaveHistory);
            document.getElementById('qr_title').addEventListener('blur', checkAndSaveHistory);
            document.getElementById('qr_description').addEventListener('blur', checkAndSaveHistory);
            document.getElementById('slug').addEventListener('blur', checkAndSaveHistory);
        });

        // Theme management
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');

        // Load saved theme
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
            if (theme === 'dark') {
                themeIcon.setAttribute('data-lucide', 'sun');
            } else {
                themeIcon.setAttribute('data-lucide', 'moon');
            }
            lucide.createIcons();
        }

        // Toast notifications
        function showToast(message, type = 'success') {
            toastMessage.textContent = message;
            if (type === 'error') {
                toast.style.borderColor = '#ef4444';
                toast.querySelector('.toast-icon').setAttribute('data-lucide', 'alert-circle');
                toast.querySelector('.toast-icon').style.color = '#ef4444';
            } else {
                toast.style.borderColor = 'var(--color-success)';
                toast.querySelector('.toast-icon').setAttribute('data-lucide', 'check-circle-2');
                toast.querySelector('.toast-icon').style.color = 'var(--color-success)';
            }
            lucide.createIcons();

            toast.classList.add('active');
            setTimeout(() => {
                toast.classList.remove('active');
            }, 3000);
        }

        // SVG download logic
        function downloadSVG() {
            if (!currentSvgContent) return;
            const blob = new Blob([currentSvgContent], { type: 'image/svg+xml;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `qr-code-${Date.now()}.svg`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            showToast('SVG Downloaded successfully!');
        }

        // PNG conversion & download via HTML5 Canvas
        function downloadPNG() {
            if (!currentSvgContent) return;

            const size = parseInt(sizeInput.value);
            const canvas = document.createElement('canvas');
            canvas.width = size;
            canvas.height = size;
            const ctx = canvas.getContext('2d');

            const img = new Image();
            const svgBlob = new Blob([currentSvgContent], { type: 'image/svg+xml;charset=utf-8' });
            const reader = new FileReader();

            reader.onload = function (e) {
                img.src = e.target.result;
                img.onload = function () {
                    ctx.drawImage(img, 0, 0, size, size);
                    const pngUrl = canvas.toDataURL('image/png');

                    const a = document.createElement('a');
                    a.href = pngUrl;
                    a.download = `qr-code-${Date.now()}.png`;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    showToast('PNG Downloaded successfully!');
                };
            };

            reader.readAsDataURL(svgBlob);
        }

        // Copy Image to Clipboard
        async function copyImage() {
            if (!currentSvgContent) return;

            try {
                const size = parseInt(sizeInput.value);
                const canvas = document.createElement('canvas');
                canvas.width = size;
                canvas.height = size;
                const ctx = canvas.getContext('2d');

                const img = new Image();
                const svgBlob = new Blob([currentSvgContent], { type: 'image/svg+xml;charset=utf-8' });

                const getBlob = () => new Promise((resolve) => {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        img.src = e.target.result;
                        img.onload = function () {
                            ctx.drawImage(img, 0, 0, size, size);
                            canvas.toBlob(resolve, 'image/png');
                        };
                    };
                    reader.readAsDataURL(svgBlob);
                });

                const blob = await getBlob();
                await navigator.clipboard.write([
                    new ClipboardItem({
                        'image/png': blob
                    })
                ]);
                showToast('QR Code copied to clipboard!');
            } catch (err) {
                console.error(err);
                showToast('Failed to copy. Try downloading the image.', 'error');
            }
        }



        function escapeHtml(text) {
            return text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }
    </script>
</body>

</html>
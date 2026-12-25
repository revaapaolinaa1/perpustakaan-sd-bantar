<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan SD Negeri 1 Bantar - Temukan Buku, Buka Dunia</title>
    <meta name="description" content="Portal Sistem Informasi Perpustakaan SD Negeri 1 Bantar, Kecamatan Jatilawang. Cari koleksi buku pelajaran, cerita rakyat, ensiklopedia, dan cek ketersediaan rak secara langsung.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ── RESET & DESIGN TOKENS ────────────────────────── */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg-cream: #FAF8F5;
            --bg-warm: #F3EFE7;
            --surface: #FFFDF9;
            --surface-soft: #F8F5EE;
            --navy: #1E3A5F;
            --navy-deep: #142843;
            --forest: #2D6A4F;
            --forest-hover: #245740;
            --forest-soft: #E9F5EE;
            --forest-border: #B7DFC7;
            --ochre: #D97706;
            --ochre-soft: #FEF3C7;
            --ochre-border: #FDE68A;
            --terracotta: #C25E3E;
            --terracotta-soft: #FDF0EB;
            --ink: #1F2937;
            --muted: #5C6672;
            --muted-light: #8A939E;
            --border: #E6DFD3;
            --border-soft: #EFEAE0;
            --radius-sm: 10px;
            --radius: 16px;
            --radius-lg: 22px;
            --radius-full: 9999px;
            --shadow-xs: 0 2px 6px rgba(30, 58, 95, 0.04);
            --shadow-sm: 0 6px 16px -4px rgba(30, 58, 95, 0.07);
            --shadow: 0 14px 32px -10px rgba(30, 58, 95, 0.11);
            --shadow-lg: 0 22px 46px -14px rgba(30, 58, 95, 0.16);
            --transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--bg-cream);
            color: var(--ink);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        h1, h2, h3, h4, .font-display {
            font-family: 'Nunito', 'Plus Jakarta Sans', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, select {
            font-family: inherit;
        }

        .container {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ── HEADER / NAVBAR ──────────────────────────────── */
        .site-header {
            background: rgba(250, 248, 245, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-bar {
            height: 74px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .brand-icon-box {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            background: linear-gradient(135deg, var(--navy) 0%, var(--forest) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(30, 58, 95, 0.18);
        }

        .brand-icon-box svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .brand-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--navy);
            line-height: 1.15;
            letter-spacing: -0.01em;
        }

        .brand-subtitle {
            font-size: 12px;
            color: var(--muted);
            font-weight: 600;
            margin-top: 1px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-link {
            font-size: 14px;
            font-weight: 600;
            color: var(--muted);
            transition: var(--transition);
            position: relative;
            padding: 6px 0;
        }

        .nav-link:hover {
            color: var(--navy);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2.5px;
            border-radius: 2px;
            background: var(--forest);
            transition: width 0.22s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-login {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--navy);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 700;
            padding: 10px 18px;
            border-radius: var(--radius-sm);
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(30, 58, 95, 0.16);
        }

        .btn-login svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2.1;
        }

        .btn-login:hover {
            background: var(--navy-deep);
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(30, 58, 95, 0.22);
        }

        .mobile-toggle {
            display: none;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 8px;
            color: var(--navy);
            cursor: pointer;
        }

        .mobile-toggle svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
        }

        .mobile-menu-drawer {
            display: none;
            flex-direction: column;
            gap: 12px;
            padding: 16px 24px 22px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }

        .mobile-menu-drawer.open {
            display: flex;
        }

        .mobile-menu-drawer .nav-link {
            padding: 8px 0;
            border-bottom: 1px solid var(--border-soft);
        }

        /* ── HERO SECTION ─────────────────────────────────── */
        .hero-section {
            padding: 46px 0 54px;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 8% 12%, rgba(45, 106, 79, 0.08) 0%, transparent 42%),
                radial-gradient(circle at 92% 18%, rgba(217, 119, 6, 0.09) 0%, transparent 40%),
                var(--bg-cream);
            border-bottom: 1px solid var(--border);
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.18fr 0.82fr;
            gap: 38px;
            align-items: start;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--forest-soft);
            color: var(--forest);
            border: 1px solid var(--forest-border);
            padding: 6px 14px;
            border-radius: var(--radius-full);
            font-size: 12.5px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .hero-badge svg {
            width: 14px;
            height: 14px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2.2;
        }

        .hero-title {
            font-size: clamp(32px, 4vw, 44px);
            font-weight: 900;
            line-height: 1.12;
            color: var(--navy);
            letter-spacing: -0.02em;
            margin-bottom: 14px;
        }

        .hero-title .accent-word {
            color: var(--forest);
            position: relative;
            display: inline-block;
        }

        .hero-title .accent-word::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 3px;
            height: 8px;
            background: rgba(217, 119, 6, 0.22);
            border-radius: 99px;
            z-index: -1;
        }

        .hero-desc {
            font-size: 15.5px;
            color: var(--muted);
            line-height: 1.68;
            margin-bottom: 24px;
            max-width: 590px;
        }

        .hero-cta-wrap {
            margin-bottom: 30px;
        }

        .btn-hero-explore {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--forest);
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            padding: 14px 26px;
            border-radius: var(--radius-sm);
            box-shadow: 0 10px 24px -8px rgba(45, 106, 79, 0.42);
            transition: var(--transition);
        }

        .btn-hero-explore:hover {
            background: var(--forest-hover);
            transform: translateY(-2px);
            box-shadow: 0 14px 28px -8px rgba(45, 106, 79, 0.48);
        }

        /* 4 Dynamic Hero Stats */
        .hero-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .stat-pill-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 14px 14px 13px;
            box-shadow: var(--shadow-xs);
            transition: var(--transition);
        }

        .stat-pill-card:hover {
            transform: translateY(-2px);
            border-color: var(--forest-border);
        }

        .stat-pill-value {
            font-family: 'Nunito', sans-serif;
            font-size: 24px;
            font-weight: 900;
            color: var(--navy);
            line-height: 1.15;
        }

        .stat-pill-card.is-live .stat-pill-value {
            color: var(--forest);
        }

        .stat-pill-label {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--muted);
            margin-top: 3px;
            line-height: 1.3;
        }

        /* Hero Right Panel: Live Status + Featured Book */
        .hero-side-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .status-widget-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 20px 22px;
            box-shadow: var(--shadow-sm);
        }

        .status-widget-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }

        .status-eyebrow {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
        }

        .live-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 12px;
            border-radius: var(--radius-full);
            font-size: 12px;
            font-weight: 700;
        }

        .live-status-pill.is-open {
            background: var(--forest-soft);
            color: var(--forest);
            border: 1px solid var(--forest-border);
        }

        .live-status-pill.is-closed {
            background: var(--ochre-soft);
            color: #92400E;
            border: 1px solid var(--ochre-border);
        }

        .live-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: currentColor;
        }

        .live-status-pill.is-open .live-dot {
            box-shadow: 0 0 0 4px rgba(45, 106, 79, 0.22);
        }

        .status-today-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 12px;
        }

        .status-mini-box {
            background: var(--surface-soft);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-sm);
            padding: 10px 12px;
        }

        .status-mini-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--muted);
        }

        .status-mini-val {
            font-size: 13px;
            font-weight: 700;
            color: var(--navy);
            margin-top: 2px;
        }

        .status-piket-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #FDF7EC;
            border: 1px dashed #E8C78B;
            border-radius: var(--radius-sm);
            padding: 10px 12px;
            font-size: 12.5px;
            color: #78350F;
            font-weight: 600;
        }

        .status-piket-bar svg {
            width: 17px;
            height: 17px;
            stroke: var(--ochre);
            fill: none;
            stroke-width: 2;
            flex-shrink: 0;
        }

        /* Featured Book of the Week */
        .featured-book-card {
            background: linear-gradient(145deg, var(--navy) 0%, #244975 100%);
            color: #ffffff;
            border-radius: var(--radius-lg);
            padding: 20px 22px;
            box-shadow: var(--shadow);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            text-align: left;
            border: none;
            width: 100%;
        }

        .featured-book-card::after {
            content: '';
            position: absolute;
            right: -32px;
            bottom: -32px;
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            pointer-events: none;
        }

        .featured-book-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .featured-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 12px;
        }

        .featured-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.16);
            padding: 4px 10px;
            border-radius: var(--radius-full);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .featured-tag svg {
            width: 13px;
            height: 13px;
            fill: #FBBF24;
            stroke: #FBBF24;
        }

        .featured-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11.5px;
            color: rgba(255, 255, 255, 0.78);
        }

        .featured-title {
            font-family: 'Nunito', sans-serif;
            font-size: 18px;
            font-weight: 800;
            line-height: 1.28;
            margin-bottom: 5px;
            color: #ffffff;
        }

        .featured-meta {
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.82);
            margin-bottom: 14px;
        }

        .featured-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-top: 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.16);
            font-size: 12px;
            font-weight: 700;
        }

        .featured-cta {
            color: #FDE68A;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .section-header {
            margin-bottom: 28px;
        }

        .section-header.center {
            text-align: center;
            max-width: 660px;
            margin-left: auto;
            margin-right: auto;
        }

        .section-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--forest);
            margin-bottom: 6px;
        }

        .section-badge svg {
            width: 14px;
            height: 14px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2.2;
        }

        .section-title {
            font-size: 27px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.02em;
            line-height: 1.22;
        }

        .section-desc {
            font-size: 14.5px;
            color: var(--muted);
            margin-top: 6px;
        }

        /* ── KOLEKSI BUKU (AJAX REAL-TIME CATALOG) ────────── */
        .collection-section {
            padding: 54px 0 60px;
            background: var(--bg-cream);
        }

        .collection-header-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .collection-summary {
            font-size: 13.5px;
            color: var(--muted);
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 8px 14px;
            border-radius: var(--radius-full);
        }

        .collection-summary strong {
            color: var(--navy);
        }

        /* Real-time filter bar inside Catalog */
        .catalog-filter-bar {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 16px 18px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-xs);
        }

        .catalog-controls-grid {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .catalog-input-wrap {
            position: relative;
            flex: 1 1 280px;
            min-width: 0;
        }

        .catalog-input-wrap svg {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            width: 17px;
            height: 17px;
            stroke: var(--muted-light);
            fill: none;
            stroke-width: 2;
            pointer-events: none;
        }

        .catalog-input {
            width: 100%;
            height: 44px;
            padding: 0 14px 0 40px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--bg-cream);
            color: var(--ink);
            font-size: 13.5px;
            outline: none;
            transition: var(--transition);
        }

        .catalog-input:focus {
            border-color: var(--forest);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(45, 106, 79, 0.12);
        }

        .available-toggle {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 44px;
            padding: 0 14px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--bg-cream);
            font-size: 13px;
            font-weight: 600;
            color: var(--navy);
            cursor: pointer;
            user-select: none;
            white-space: nowrap;
        }

        .available-toggle input {
            accent-color: var(--forest);
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .btn-reset-filter {
            height: 44px;
            padding: 0 14px;
            border: 1px solid #F5C2B8;
            background: #FFF5F3;
            color: #B43C25;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: var(--transition);
            white-space: nowrap;
        }

        .btn-reset-filter:hover {
            background: #FDE8E4;
        }

        .btn-reset-filter.hidden {
            display: none;
        }

        .catalog-pills-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--border-soft);
        }

        .catalog-pill {
            border: 1px solid var(--border);
            background: var(--bg-cream);
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: var(--radius-full);
            cursor: pointer;
            transition: var(--transition);
        }

        .catalog-pill:hover {
            border-color: var(--forest);
            color: var(--forest);
        }

        .catalog-pill.active {
            background: var(--navy);
            border-color: var(--navy);
            color: #ffffff;
        }

        .active-filter-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            background: var(--forest-soft);
            border: 1px solid var(--forest-border);
            color: var(--navy);
            border-radius: var(--radius-sm);
            padding: 10px 14px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .active-filter-banner.hidden {
            display: none;
        }

        /* Book Grid */
        .book-catalog-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            transition: opacity 0.2s ease;
        }

        .book-catalog-grid.is-loading {
            opacity: 0.55;
            pointer-events: none;
        }

        .book-item-card {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: var(--transition);
            box-shadow: var(--shadow-xs);
            cursor: pointer;
            outline: none;
        }

        .book-item-card:hover,
        .book-item-card:focus-visible {
            transform: translateY(-4px);
            box-shadow: var(--shadow);
            border-color: var(--forest);
        }

        /* Minimalist Pastel Paper Book Covers */
        .book-cover-frame {
            --cover-bg-start: #EFF4FA;
            --cover-bg-end: #E1EAF6;
            --cover-ink: #1E3A5F;
            --cover-spine: #C7D6EA;
            --cover-pill-bg: rgba(255, 255, 255, 0.85);
            --cover-icon-bg: rgba(30, 58, 95, 0.09);

            height: 118px;
            padding: 12px 14px 12px 18px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: var(--cover-ink);
            overflow: hidden;
            border-bottom: 1px solid var(--border-soft);
            background-color: var(--cover-bg-start);
            background-image:
                radial-gradient(rgba(30, 58, 95, 0.045) 1px, transparent 1px),
                linear-gradient(135deg, var(--cover-bg-start) 0%, var(--cover-bg-end) 100%);
            background-size: 12px 12px, 100% 100%;
        }

        .book-cover-frame.tone-forest {
            --cover-bg-start: #ECF7F0;
            --cover-bg-end: #DCF0E4;
            --cover-ink: #21523B;
            --cover-spine: #B8DFC7;
            --cover-icon-bg: rgba(33, 82, 59, 0.10);
        }

        .book-cover-frame.tone-terracotta {
            --cover-bg-start: #FDF1EC;
            --cover-bg-end: #F8E2D9;
            --cover-ink: #9A4126;
            --cover-spine: #ECC0B0;
            --cover-icon-bg: rgba(154, 65, 38, 0.10);
        }

        .book-cover-frame.tone-ochre {
            --cover-bg-start: #FEF7E7;
            --cover-bg-end: #FDECCA;
            --cover-ink: #8C4A0A;
            --cover-spine: #F3D192;
            --cover-icon-bg: rgba(140, 74, 10, 0.10);
        }

        .book-cover-frame.tone-sage {
            --cover-bg-start: #ECF6F4;
            --cover-bg-end: #DCECE9;
            --cover-ink: #27534F;
            --cover-spine: #B7D8D2;
            --cover-icon-bg: rgba(39, 83, 79, 0.10);
        }

        .book-cover-frame::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 8px;
            background: var(--cover-spine);
            border-right: 1px solid rgba(0, 0, 0, 0.06);
            z-index: 2;
        }

        .book-cover-frame.has-photo {
            padding: 10px 12px 10px 16px;
            background: var(--bg-warm);
        }

        .book-cover-photo {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 1;
        }

        .book-cover-frame.has-photo::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(20, 40, 67, 0.36) 0%, rgba(20, 40, 67, 0.05) 65%);
            z-index: 1;
            pointer-events: none;
        }

        .cover-top-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            position: relative;
            z-index: 3;
        }

        .cover-badge-category {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            background: var(--cover-pill-bg);
            color: var(--cover-ink);
            border: 1px solid rgba(30, 58, 95, 0.08);
            padding: 3px 8px;
            border-radius: 6px;
            max-width: 145px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        }

        .cover-book-code {
            display: inline-block;
            font-size: 10.5px;
            font-weight: 700;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            color: var(--cover-ink);
            background: var(--cover-pill-bg);
            border: 1px solid rgba(30, 58, 95, 0.08);
            padding: 2px 7px;
            border-radius: 6px;
            letter-spacing: 0.04em;
            flex-shrink: 0;
        }

        .cover-center-emblem {
            position: relative;
            z-index: 2;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-top: 4px;
        }

        .cover-emblem-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: var(--cover-icon-bg);
            border: 1px solid rgba(255, 255, 255, 0.65);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--cover-ink);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7);
            transition: transform 0.22s ease;
        }

        .book-item-card:hover .cover-emblem-icon {
            transform: scale(1.06);
        }

        .cover-emblem-icon svg {
            width: 23px;
            height: 23px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .book-item-body {
            padding: 15px 16px 16px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .book-main-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--navy);
            line-height: 1.5rem;
            margin-bottom: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 3rem;
        }

        .book-meta-line {
            font-size: 12.5px;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .book-meta-line svg {
            width: 13.5px;
            height: 13.5px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            flex-shrink: 0;
        }

        .book-publisher-row {
            font-size: 11.5px;
            color: var(--muted-light);
            margin-top: 2px;
            margin-bottom: 12px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .book-item-footer {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .status-pill {
            font-size: 11px;
            font-weight: 700;
            padding: 4px 9px;
            border-radius: var(--radius-full);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .status-pill.available {
            background: var(--forest-soft);
            color: var(--forest);
            border: 1px solid var(--forest-border);
        }

        .status-pill.unavailable {
            background: var(--ochre-soft);
            color: #B45309;
            border: 1px solid var(--ochre-border);
        }

        .status-pill svg {
            width: 11px;
            height: 11px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2.5;
        }

        .card-detail-cue {
            font-size: 12px;
            font-weight: 700;
            color: var(--navy);
            display: inline-flex;
            align-items: center;
            gap: 3px;
            transition: transform 0.2s ease, color 0.2s ease;
        }

        .book-item-card:hover .card-detail-cue {
            color: var(--forest);
            transform: translateX(2px);
        }

        /* Empty Catalog */
        .empty-catalog-box {
            grid-column: 1 / -1;
            padding: 52px 20px;
            text-align: center;
            background: var(--surface);
            border: 1.5px dashed var(--border);
            border-radius: var(--radius);
        }

        .empty-icon-wrap {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: var(--ochre-soft);
            color: var(--ochre);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
        }

        .empty-icon-wrap svg {
            width: 24px;
            height: 24px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
        }

        .empty-catalog-box h4 {
            font-size: 18px;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 6px;
        }

        .empty-catalog-box p {
            font-size: 13.5px;
            color: var(--muted);
            margin: 0 auto 18px;
            max-width: 440px;
        }

        .btn-empty-reset {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--forest);
            color: #ffffff;
            border: none;
            border-radius: var(--radius-sm);
            padding: 10px 20px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
        }

        /* ── INFORMASI PERPUSTAKAAN ───────────────────────── */
        .info-section {
            padding: 56px 0;
            background: var(--bg-warm);
            border-top: 1px solid var(--border);
        }

        .info-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .info-panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow-xs);
            display: flex;
            flex-direction: column;
        }

        .info-panel-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .info-icon-badge {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--forest-soft);
            color: var(--forest);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .info-icon-badge svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
        }

        .info-panel-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--navy);
        }

        .info-schedule-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 0;
            border-bottom: 1px dashed var(--border);
            font-size: 13.5px;
        }

        .schedule-day {
            font-weight: 700;
            color: var(--navy);
        }

        .schedule-hours {
            color: var(--muted);
            font-weight: 500;
        }

        .info-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
            font-size: 13.5px;
            color: var(--ink);
        }

        .info-list-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
        }

        .info-list-item .check-icon {
            width: 16px;
            height: 16px;
            stroke: var(--forest);
            stroke-width: 2.5;
            fill: none;
            flex-shrink: 0;
            margin-top: 3px;
        }

        /* ── FOOTER ───────────────────────────────────────── */
        .site-footer {
            background: var(--navy);
            color: rgba(255, 255, 255, 0.85);
            padding: 26px 0;
            text-align: center;
        }

        .footer-copy {
            font-size: 13px;
            line-height: 1.6;
        }

        /* ── MODAL DETAIL BUKU ────────────────────────────── */
        .book-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(20, 40, 67, 0.62);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .book-modal-backdrop.active {
            display: flex;
        }

        .book-modal-card {
            background: var(--surface);
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 610px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border);
            animation: modalFadeIn 0.24s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.96) translateY(8px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .modal-header-bar {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--bg-warm);
            position: sticky;
            top: 0;
            z-index: 5;
        }

        .modal-header-title {
            font-family: 'Nunito', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: var(--navy);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal-header-title svg {
            width: 18px;
            height: 18px;
            stroke: var(--forest);
            stroke-width: 2.2;
            fill: none;
        }

        .modal-close-btn {
            background: var(--surface);
            border: 1px solid var(--border);
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
            color: var(--muted);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: var(--radius-sm);
            transition: var(--transition);
        }

        .modal-close-btn:hover {
            background: #FDE8E4;
            color: #B43C25;
            border-color: #F5C2B8;
        }

        .modal-body-content {
            padding: 24px;
        }

        .modal-top-split {
            display: grid;
            grid-template-columns: 142px 1fr;
            gap: 20px;
            align-items: start;
            margin-bottom: 18px;
        }

        .modal-cover-box {
            width: 142px;
            height: 192px;
            border-radius: 14px;
            border: 1px solid var(--border);
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 22px -12px rgba(30, 58, 95, 0.25);
        }

        .modal-cover-box::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 10px;
            background: rgba(30, 58, 95, 0.1);
            z-index: 1;
        }

        .modal-cover-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .modal-cover-box.tone-forest { background: linear-gradient(135deg, #E8F6EF 0%, #D1EDE0 100%); color: #2D6A4F; }
        .modal-cover-box.tone-terracotta { background: linear-gradient(135deg, #FDF0ED 0%, #F9D9D1 100%); color: #B43C25; }
        .modal-cover-box.tone-ochre { background: linear-gradient(135deg, #FEF5E7 0%, #FDE4BD 100%); color: #B45309; }
        .modal-cover-box.tone-sage { background: linear-gradient(135deg, #EEF6F2 0%, #D8EAE0 100%); color: #2D6A4F; }
        .modal-cover-box.tone-navy { background: linear-gradient(135deg, #EEF4FF 0%, #DCE8FB 100%); color: #1E3A5F; }

        .modal-cover-emblem {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.85);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 14px rgba(30, 58, 95, 0.1);
        }

        .modal-cover-emblem svg {
            width: 28px;
            height: 28px;
            stroke: currentColor;
            stroke-width: 1.9;
            fill: none;
        }

        .modal-badge-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .modal-category-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--forest-soft);
            color: var(--forest);
            border: 1px solid var(--forest-border);
            border-radius: var(--radius-full);
            padding: 4px 11px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .modal-status-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border-radius: var(--radius-full);
            padding: 4px 11px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .modal-status-chip.available {
            background: #E6F4EC;
            color: #1B5E3F;
        }

        .modal-status-chip.unavailable {
            background: #FEE2E2;
            color: #B91C1C;
        }

        .modal-book-title {
            font-size: 20px;
            font-weight: 900;
            color: var(--navy);
            line-height: 1.28;
            margin-bottom: 6px;
        }

        .modal-book-author {
            font-size: 13.5px;
            color: var(--muted);
            font-weight: 600;
            margin-bottom: 12px;
        }

        .modal-quick-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .modal-quick-tag {
            font-size: 12px;
            font-weight: 600;
            color: var(--navy);
            background: var(--bg-cream);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 4px 9px;
        }

        .modal-synopsis-box {
            background: var(--surface-soft);
            border-left: 4px solid var(--forest);
            border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
            padding: 14px 16px;
        }

        .modal-synopsis-label {
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--forest);
            margin-bottom: 6px;
        }

        .modal-synopsis-text {
            font-size: 13.5px;
            color: var(--ink);
            line-height: 1.65;
            white-space: pre-line;
        }

        @media (max-width: 560px) {
            .modal-top-split {
                grid-template-columns: 1fr;
                justify-items: center;
                text-align: center;
            }
            .modal-badge-row, .modal-quick-meta {
                justify-content: center;
            }
        }

        /* ── RESPONSIVE ───────────────────────────────────── */
        @media (max-width: 1040px) {
            .hero-grid {
                grid-template-columns: 1fr;
                gap: 28px;
            }
            .book-catalog-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
            .info-cards-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 820px) {
            .catalog-controls-grid {
                gap: 10px;
            }
        }

        @media (max-width: 768px) {
            .nav-menu, .nav-actions .btn-login {
                display: none;
            }
            .mobile-toggle {
                display: block;
            }
            .hero-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .book-catalog-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .modal-meta-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 540px) {
            .container {
                padding: 0 16px;
            }
            .status-today-grid {
                grid-template-columns: 1fr;
            }
            .catalog-controls-grid {
                flex-direction: column;
                align-items: stretch;
            }
            .catalog-input-wrap {
                flex: none;
                width: 100%;
            }
            .available-toggle,
            .btn-reset-filter {
                justify-content: center;
            }
            .book-catalog-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    {{-- 1. HEADER & NAVBAR (SINGLE LOGIN BUTTON) --}}
    <header class="site-header">
        <div class="container nav-bar">
            <a class="brand" href="{{ route('home') }}" aria-label="Beranda Perpustakaan SD Negeri 1 Bantar">
                <div class="brand-icon-box" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                </div>
                <div>
                    <div class="brand-title">Perpustakaan</div>
                    <p class="brand-subtitle">SD Negeri 1 Bantar</p>
                </div>
            </a>

            <nav class="nav-menu" aria-label="Navigasi Utama">
                <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                <a class="nav-link" href="#koleksi">Koleksi Buku</a>
                <a class="nav-link" href="#informasi">Jam &amp; Tata Tertib</a>
            </nav>

            <div class="nav-actions">
                <a class="btn-login" href="{{ route('login') }}" id="btn-login-nav">
                    <svg viewBox="0 0 24 24">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                        <polyline points="10 17 15 12 10 7"></polyline>
                        <line x1="15" y1="12" x2="3" y2="12"></line>
                    </svg>
                    <span>Login Petugas</span>
                </a>

                <button class="mobile-toggle" id="nav-toggle" type="button" aria-label="Buka Menu Navigasi" aria-expanded="false">
                    <svg viewBox="0 0 24 24">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>

        <div class="mobile-menu-drawer" id="mobile-drawer">
            <a class="nav-link" href="{{ route('home') }}">Beranda</a>
            <a class="nav-link" href="#koleksi">Koleksi Buku</a>
            <a class="nav-link" href="#informasi">Jam &amp; Tata Tertib</a>
            <a class="btn-login" href="{{ route('login') }}" style="justify-content: center; margin-top: 6px;">
                <svg viewBox="0 0 24 24">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                    <polyline points="10 17 15 12 10 7"></polyline>
                    <line x1="15" y1="12" x2="3" y2="12"></line>
                </svg>
                <span>Login Petugas</span>
            </a>
        </div>
    </header>

    <main>
        {{-- 2. HERO SECTION (FUNCTIONAL SEARCH + DYNAMIC STATS + LIVE STATUS & FEATURED BOOK) --}}
        <section class="hero-section">
            <div class="container hero-grid">
                <div>
                    <div class="hero-badge">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 2l2.4 7.4h7.6l-6.2 4.5 2.4 7.4-6.2-4.5-6.2 4.5 2.4-7.4L2 9.4h7.6z"></path>
                        </svg>
                        <span>Pojok Literasi &amp; Katalog Online SDN 1 Bantar</span>
                    </div>

                    <h1 class="hero-title">
                        Temukan Buku,<br>
                        <span class="accent-word">Buka Dunia.</span>
                    </h1>

                    <p class="hero-desc">
                        Selamat datang di perpustakaan ramah anak SD Negeri 1 Bantar, Kecamatan Jatilawang. Cari buku pelajaran, cerita rakyat, ensiklopedia, hingga lokasi rak sebelum berkunjung ke ruang baca.
                    </p>

                    <div class="hero-cta-wrap">
                        <a href="#koleksi" class="btn-hero-explore" id="btn-explore-catalog">
                            <span>Jelajahi Koleksi Buku &darr;</span>
                        </a>
                    </div>

                    {{-- 4 Dynamic Library Statistics --}}
                    <div class="hero-stats-grid" aria-label="Statistik Perpustakaan">
                        <div class="stat-pill-card">
                            <div class="stat-pill-value">{{ number_format($totalJudulBuku) }}</div>
                            <div class="stat-pill-label">Judul Buku Terdata</div>
                        </div>
                        <div class="stat-pill-card">
                            <div class="stat-pill-value">{{ number_format($totalEksemplar) }}</div>
                            <div class="stat-pill-label">Total Eksemplar Fisik</div>
                        </div>
                        <div class="stat-pill-card">
                            <div class="stat-pill-value">{{ number_format($totalKategori) }}</div>
                            <div class="stat-pill-label">Kategori Koleksi</div>
                        </div>
                        <div class="stat-pill-card is-live">
                            <div class="stat-pill-value">{{ number_format($bukuSedangDipinjam) }}</div>
                            <div class="stat-pill-label">Buku Sedang Dipinjam</div>
                        </div>
                    </div>
                </div>

                {{-- Hero Right Panel: Live Operational Status + Featured Book of the Week --}}
                <aside class="hero-side-stack" aria-label="Informasi Layanan dan Buku Pilihan">
                    <div class="status-widget-card" id="live-status-widget">
                        <div class="status-widget-top">
                            <span class="status-eyebrow">Status Perpustakaan</span>
                            <span
                                class="live-status-pill {{ $libraryStatus['is_open'] ? 'is-open' : 'is-closed' }}"
                                id="live-status-badge"
                            >
                                <span class="live-dot" aria-hidden="true"></span>
                                <span id="live-status-text">{{ $libraryStatus['status_text'] }}</span>
                            </span>
                        </div>

                        <div class="status-today-grid">
                            <div class="status-mini-box">
                                <div class="status-mini-label">Hari &amp; Jam (WIB)</div>
                                <div class="status-mini-val" id="live-clock-text">
                                    {{ $libraryStatus['hari'] }}, {{ $libraryStatus['jam_sekarang'] }}
                                </div>
                            </div>
                            <div class="status-mini-box">
                                <div class="status-mini-label">Jam Layanan</div>
                                <div class="status-mini-val" id="live-hours-text">
                                    {{ $libraryStatus['jam_hari_ini'] }}
                                </div>
                            </div>
                        </div>

                        <div class="status-piket-bar">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <span id="live-piket-text">Agenda Hari Ini: {{ $libraryStatus['piket_hari_ini'] }}</span>
                        </div>
                    </div>

                    @if($featuredBook)
                        <button
                            type="button"
                            class="featured-book-card js-featured-book-btn"
                            data-book-id="{{ $featuredBook['id_buku'] }}"
                            aria-label="Lihat detail buku pilihan minggu ini: {{ $featuredBook['judul'] }}"
                        >
                            <div class="featured-header">
                                <span class="featured-tag">
                                    <svg viewBox="0 0 24 24">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                    </svg>
                                    <span>Buku Pilihan Minggu Ini</span>
                                </span>
                                <span class="featured-code">{{ $featuredBook['kode_buku'] }}</span>
                            </div>

                            <div class="featured-title">{{ $featuredBook['judul'] }}</div>
                            <div class="featured-meta">
                                {{ $featuredBook['penulis'] }} &middot; {{ $featuredBook['lokasi_rak'] }}
                            </div>

                            <div class="featured-footer">
                                <span>{{ $featuredBook['status_badge'] }}</span>
                                <span class="featured-cta">Lihat Sinopsis &rarr;</span>
                            </div>
                        </button>
                    @endif
                </aside>
            </div>
        </section>

        {{-- 3. KOLEKSI BUKU (DYNAMIC AJAX CATALOG) --}}
        <section class="collection-section" id="koleksi">
            <div class="container">
                <div class="collection-header-row">
                    <div>
                        <span class="section-badge">
                            <svg viewBox="0 0 24 24">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                            </svg>
                            <span>Katalog Interaktif</span>
                        </span>
                        <h2 class="section-title">Koleksi Buku Perpustakaan</h2>
                    </div>

                    <div class="collection-summary" id="catalog-summary">
                        Menampilkan <strong id="catalog-shown-count">{{ $books->count() }}</strong> dari <strong id="catalog-total-count">{{ $totalJudulBuku }}</strong> judul buku
                    </div>
                </div>

                {{-- Filter Controls --}}
                <div class="catalog-filter-bar">
                    <div class="catalog-controls-grid">
                        <div class="catalog-input-wrap">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input
                                type="search"
                                id="catalog-search-input"
                                class="catalog-input"
                                value="{{ $search }}"
                                placeholder="Cari buku favoritmu (judul, penulis, penerbit, atau kode buku)..."
                                maxlength="100"
                                aria-label="Cari buku favoritmu"
                            >
                        </div>

                        <label class="available-toggle">
                            <input type="checkbox" id="catalog-available-only" {{ $onlyAvailable ? 'checked' : '' }}>
                            <span>Hanya Tersedia</span>
                        </label>

                        <button
                            type="button"
                            id="btn-reset-filter"
                            class="btn-reset-filter {{ ($search === '' && $selectedCategory === '' && !$onlyAvailable) ? 'hidden' : '' }}"
                        >
                            <span>Reset</span>
                        </button>
                    </div>

                    <div class="catalog-pills-row" id="catalog-pills-row">
                        <button
                            type="button"
                            class="catalog-pill {{ $selectedCategory === '' ? 'active' : '' }}"
                            data-category-id=""
                        >
                            Semua Kategori
                        </button>
                        @foreach($activeCategories as $catItem)
                            <button
                                type="button"
                                class="catalog-pill {{ $selectedCategory == $catItem->id_kategori ? 'active' : '' }}"
                                data-category-id="{{ $catItem->id_kategori }}"
                            >
                                {{ $catItem->nama_kategori }} ({{ $catItem->buku_count }})
                            </button>
                        @endforeach
                    </div>
                </div>

                <div
                    id="active-filter-banner"
                    class="active-filter-banner {{ ($search === '' && $selectedCategory === '' && !$onlyAvailable) ? 'hidden' : '' }}"
                >
                    <div id="active-filter-text">
                        @if($search !== '' || $selectedCategory !== '' || $onlyAvailable)
                            @php
                                $activeCatName = $allCategories->firstWhere('id_kategori', $selectedCategory)?->nama_kategori ?? $selectedCategory;
                            @endphp
                            Menampilkan hasil
                            @if($search !== '') untuk <strong>&ldquo;{{ $search }}&rdquo;</strong> @endif
                            @if($selectedCategory !== '') pada kategori <strong>{{ $activeCatName }}</strong> @endif
                            @if($onlyAvailable) (hanya buku tersedia) @endif
                            &mdash; <strong>{{ $books->count() }}</strong> judul ditemukan.
                        @endif
                    </div>
                </div>

                {{-- Books Grid --}}
                <div class="book-catalog-grid" id="book-catalog-grid" aria-live="polite">
                    @forelse($books as $book)
                        <article
                            class="book-item-card"
                            role="button"
                            tabindex="0"
                            data-book-id="{{ $book['id_buku'] }}"
                            aria-label="Buka detail buku {{ $book['judul'] }}"
                        >
                            <div class="book-cover-frame tone-{{ $book['cover_tone'] }} {{ !empty($book['cover_url']) ? 'has-photo' : '' }}">
                                @if(!empty($book['cover_url']))
                                    <img
                                        src="{{ $book['cover_url'] }}"
                                        alt="Sampul {{ $book['judul'] }}"
                                        class="book-cover-photo"
                                        loading="lazy"
                                    >
                                @endif

                                <div class="cover-top-meta">
                                    <span class="cover-badge-category">{{ $book['kategori'] }}</span>
                                    <span class="cover-book-code">{{ $book['kode_buku'] }}</span>
                                </div>

                                @if(empty($book['cover_url']))
                                    <div class="cover-center-emblem">
                                        <span class="cover-emblem-icon" aria-hidden="true">
                                            @switch($book['cover_icon'] ?? 'book')
                                                @case('religion')
                                                    <svg viewBox="0 0 24 24">
                                                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                                        <line x1="12" y1="6" x2="12" y2="12"></line>
                                                        <line x1="9" y1="9" x2="15" y2="9"></line>
                                                    </svg>
                                                    @break
                                                @case('language')
                                                    <svg viewBox="0 0 24 24">
                                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                                    </svg>
                                                    @break
                                                @case('story')
                                                    <svg viewBox="0 0 24 24">
                                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                                    </svg>
                                                    @break
                                                @case('globe')
                                                    <svg viewBox="0 0 24 24">
                                                        <circle cx="12" cy="12" r="10"></circle>
                                                        <line x1="2" y1="12" x2="22" y2="12"></line>
                                                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                                                    </svg>
                                                    @break
                                                @case('science')
                                                    <svg viewBox="0 0 24 24">
                                                        <path d="M10 2v7.31L4.2 19.34A2 2 0 0 0 5.92 22h12.16a2 2 0 0 0 1.72-2.66L14 9.31V2"></path>
                                                        <line x1="8.5" y1="2" x2="15.5" y2="2"></line>
                                                        <line x1="7" y1="16" x2="17" y2="16"></line>
                                                    </svg>
                                                    @break
                                                @case('math')
                                                    <svg viewBox="0 0 24 24">
                                                        <rect x="4" y="2" width="16" height="20" rx="2"></rect>
                                                        <line x1="8" y1="6" x2="16" y2="6"></line>
                                                        <line x1="8" y1="12" x2="16" y2="12"></line>
                                                        <line x1="8" y1="16" x2="13" y2="16"></line>
                                                    </svg>
                                                    @break
                                                @case('art')
                                                    <svg viewBox="0 0 24 24">
                                                        <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.9 0 1.6-.7 1.6-1.7 0-.4-.2-.8-.4-1.1-.3-.3-.4-.6-.4-1.1a1.6 1.6 0 0 1 1.7-1.7h2c3 0 5.5-2.5 5.5-5.5C22 6 17.5 2 12 2z"></path>
                                                    </svg>
                                                    @break
                                                @case('sport')
                                                    <svg viewBox="0 0 24 24">
                                                        <circle cx="12" cy="12" r="10"></circle>
                                                        <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path>
                                                        <path d="M2 12h20"></path>
                                                    </svg>
                                                    @break
                                                @default
                                                    <svg viewBox="0 0 24 24">
                                                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                                    </svg>
                                            @endswitch
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <div class="book-item-body">
                                <h3 class="book-main-title" title="{{ $book['judul'] }}">
                                    {{ $book['judul'] }}
                                </h3>

                                <div class="book-meta-line" title="Penulis: {{ $book['penulis'] }}">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    <span>{{ $book['penulis'] }}</span>
                                </div>

                                <div class="book-meta-line" title="{{ $book['lokasi_rak'] }}">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                        <circle cx="12" cy="10" r="3"></circle>
                                    </svg>
                                    <span>{{ $book['lokasi_rak'] }}</span>
                                </div>

                                <div class="book-publisher-row">
                                    {{ $book['penerbit'] }} &middot; {{ $book['tahun_terbit'] }}
                                </div>

                                <div class="book-item-footer">
                                    @if($book['tersedia'])
                                        <span class="status-pill available">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                            <span>{{ $book['status_badge'] }}</span>
                                        </span>
                                    @else
                                        <span class="status-pill unavailable">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                            </svg>
                                            <span>{{ $book['status_badge'] }}</span>
                                        </span>
                                    @endif

                                    <span class="card-detail-cue">Detail &rarr;</span>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="empty-catalog-box">
                            <div class="empty-icon-wrap" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </div>
                            <h4>Buku Tidak Ditemukan</h4>
                            <p>Tidak ada koleksi yang cocok dengan kata kunci atau kategori yang dipilih. Coba kata kunci lain atau tampilkan semua koleksi.</p>
                            <button type="button" class="btn-empty-reset js-reset-trigger">
                                Tampilkan Semua Buku
                            </button>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- 5. INFORMASI PERPUSTAKAAN --}}
        <section class="info-section" id="informasi">
            <div class="container">
                <div class="section-header center">
                    <span class="section-badge">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                        <span>Pusat Literasi Sekolah</span>
                    </span>
                    <h2 class="section-title">Jam Operasional &amp; Tata Tertib</h2>
                    <p class="section-desc">Panduan kunjungan ruang baca, jadwal piket kelas, dan aturan peminjaman buku di SD Negeri 1 Bantar.</p>
                </div>

                <div class="info-cards-grid">
                    <div class="info-panel">
                        <div class="info-panel-header">
                            <div class="info-icon-badge" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                            </div>
                            <h3 class="info-panel-title">Jadwal Layanan &amp; Kunjungan</h3>
                        </div>

                        <div class="info-schedule-row">
                            <span class="schedule-day">Senin &ndash; Kamis</span>
                            <span class="schedule-hours">07.30 &ndash; 13.30 WIB</span>
                        </div>
                        <div class="info-schedule-row">
                            <span class="schedule-day">Jumat (Literasi)</span>
                            <span class="schedule-hours">07.30 &ndash; 11.00 WIB</span>
                        </div>
                        <div class="info-schedule-row" style="border-bottom: none;">
                            <span class="schedule-day">Sabtu &ndash; Minggu</span>
                            <span class="schedule-hours" style="color: #B43C25; font-weight: 700;">Libur Sekolah</span>
                        </div>

                        <p style="font-size: 12.5px; color: var(--muted); margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--border-soft); line-height: 1.55;">
                            Peminjaman dan pengembalian buku dilayani petugas perpustakaan pada jam istirahat maupun sesuai jadwal kunjungan kelas.
                        </p>
                    </div>

                    <div class="info-panel">
                        <div class="info-panel-header">
                            <div class="info-icon-badge" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                </svg>
                            </div>
                            <h3 class="info-panel-title">Tata Tertib Peminjaman</h3>
                        </div>

                        <ul class="info-list">
                            <li class="info-list-item">
                                <svg class="check-icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Menyebutkan Nomor Induk Siswa (NIS) kepada petugas saat meminjam buku.</span>
                            </li>
                            <li class="info-list-item">
                                <svg class="check-icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Menjaga kebersihan buku, tidak melipat sudut halaman atau mencoret isi buku.</span>
                            </li>
                            <li class="info-list-item">
                                <svg class="check-icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Mengembalikan buku tepat waktu agar teman lain dapat ikut membacanya.</span>
                            </li>
                            <li class="info-list-item">
                                <svg class="check-icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Menjaga ketenangan dan merapikan kembali kursi setelah selesai membaca.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="info-panel">
                        <div class="info-panel-header">
                            <div class="info-icon-badge" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                </svg>
                            </div>
                            <h3 class="info-panel-title">Fasilitas Ruang Baca</h3>
                        </div>

                        <ul class="info-list">
                            <li class="info-list-item">
                                <svg class="check-icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Sudut baca karpet hangat dan meja belajar yang nyaman untuk siswa kelas 1&ndash;6.</span>
                            </li>
                            <li class="info-list-item">
                                <svg class="check-icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Penataan rak terkelompok berdasarkan mata pelajaran dan minat baca anak.</span>
                            </li>
                            <li class="info-list-item">
                                <svg class="check-icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Program wajib baca 15 menit sebelum jam pelajaran pertama dimulai.</span>
                            </li>
                            <li class="info-list-item">
                                <svg class="check-icon" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Pendampingan pencarian referensi tugas oleh petugas perpustakaan sekolah.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- 6. FOOTER --}}
    <footer class="site-footer">
        <div class="container">
            <p class="footer-copy">&copy; {{ date('Y') }} Perpustakaan SD Negeri 1 Bantar, Kecamatan Jatilawang. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    {{-- 7. MODAL DETAIL BUKU --}}
    <div class="book-modal-backdrop" id="bookModal" role="dialog" aria-modal="true" aria-labelledby="modalBookTitle">
        <div class="book-modal-card">
            <div class="modal-header-bar">
                <div class="modal-header-title">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    <span>Detail Koleksi Buku</span>
                </div>
                <button class="modal-close-btn" type="button" id="modal-close-btn" aria-label="Tutup Dialog">
                    &times;
                </button>
            </div>

            <div class="modal-body-content">
                <div class="modal-top-split">
                    <div class="modal-cover-box tone-navy" id="modalBookCover"></div>
                    <div>
                        <div class="modal-badge-row">
                            <span class="modal-category-chip" id="modalBookCategory">Kategori</span>
                            <span class="modal-status-chip available" id="modalBookStatusBadge">Tersedia</span>
                        </div>
                        <h3 class="modal-book-title" id="modalBookTitle">Judul Buku</h3>
                        <div class="modal-book-author" id="modalBookAuthor">Penulis</div>
                        <div class="modal-quick-meta">
                            <span class="modal-quick-tag" id="modalBookCode">-</span>
                            <span class="modal-quick-tag" id="modalBookShelf">-</span>
                            <span class="modal-quick-tag" id="modalBookPublisherYear">-</span>
                        </div>
                    </div>
                </div>

                <div class="modal-synopsis-box">
                    <div class="modal-synopsis-label">Isi / Abstrak</div>
                    <p class="modal-synopsis-text" id="modalBookSynopsis">Abstrak belum tersedia.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        (() => {
            // Seed book map from server-rendered initial dataset + featured book
            const bookStore = new Map();
            const initialBooks = @json($books->values());
            initialBooks.forEach(book => bookStore.set(Number(book.id_buku), book));

            @if($featuredBook)
                const featuredBook = @json($featuredBook);
                bookStore.set(Number(featuredBook.id_buku), featuredBook);
            @endif

            const catalogEndpoint = @json(route('catalog.search'));
            const homeUrl = @json(route('home'));

            // DOM references
            const navToggle = document.getElementById('nav-toggle');
            const mobileDrawer = document.getElementById('mobile-drawer');
            const btnExploreCatalog = document.getElementById('btn-explore-catalog');
            const catalogSearchInput = document.getElementById('catalog-search-input');
            const catalogAvailableOnly = document.getElementById('catalog-available-only');
            const btnResetFilter = document.getElementById('btn-reset-filter');
            const catalogGrid = document.getElementById('book-catalog-grid');
            const catalogSection = document.getElementById('koleksi');
            const catalogShownCount = document.getElementById('catalog-shown-count');
            const catalogTotalCount = document.getElementById('catalog-total-count');
            const activeFilterBanner = document.getElementById('active-filter-banner');
            const activeFilterText = document.getElementById('active-filter-text');
            const catalogPills = document.querySelectorAll('.catalog-pill');
            const bookModal = document.getElementById('bookModal');
            const modalCloseBtn = document.getElementById('modal-close-btn');

            let activeCategoryId = @json((string) $selectedCategory);
            let activeController = null;
            let debounceTimer = null;

            // Hamburger Menu
            if (navToggle && mobileDrawer) {
                navToggle.addEventListener('click', () => {
                    const isOpen = mobileDrawer.classList.toggle('open');
                    navToggle.setAttribute('aria-expanded', String(isOpen));
                });

                mobileDrawer.querySelectorAll('a').forEach(link => {
                    link.addEventListener('click', () => {
                        mobileDrawer.classList.remove('open');
                        navToggle.setAttribute('aria-expanded', 'false');
                    });
                });
            }

            // Live WIB operational clock sync (keeps Buka/Tutup accurate even while page stays open)
            function refreshLiveLibraryStatus() {
                const badge = document.getElementById('live-status-badge');
                const statusText = document.getElementById('live-status-text');
                const clockText = document.getElementById('live-clock-text');
                const hoursText = document.getElementById('live-hours-text');
                const piketText = document.getElementById('live-piket-text');
                if (!badge || !statusText || !clockText || !hoursText || !piketText) return;

                const nowWib = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
                const day = nowWib.getDay(); // 0 = Sun, 1 = Mon .. 5 = Fri, 6 = Sat
                const hh = String(nowWib.getHours()).padStart(2, '0');
                const mm = String(nowWib.getMinutes()).padStart(2, '0');
                const minutesNow = nowWib.getHours() * 60 + nowWib.getMinutes();

                const schedules = {
                    1: { hari: 'Senin', open: 7 * 60 + 30, close: 13 * 60 + 30, label: '07.30 – 13.30 WIB', piket: 'Kunjungan Kelas 1 & 2' },
                    2: { hari: 'Selasa', open: 7 * 60 + 30, close: 13 * 60 + 30, label: '07.30 – 13.30 WIB', piket: 'Kunjungan Kelas 3 & 4' },
                    3: { hari: 'Rabu', open: 7 * 60 + 30, close: 13 * 60 + 30, label: '07.30 – 13.30 WIB', piket: 'Kunjungan Kelas 5 & 6' },
                    4: { hari: 'Kamis', open: 7 * 60 + 30, close: 13 * 60 + 30, label: '07.30 – 13.30 WIB', piket: 'Pojok Baca & Kliping Siswa' },
                    5: { hari: 'Jumat', open: 7 * 60 + 30, close: 11 * 60, label: '07.30 – 11.00 WIB', piket: 'Jumat Literasi Bersama' },
                    6: { hari: 'Sabtu', open: null, close: null, label: 'Libur Sekolah', piket: 'Layanan kembali buka hari Senin pukul 07.30 WIB' },
                    0: { hari: 'Minggu', open: null, close: null, label: 'Libur Sekolah', piket: 'Layanan kembali buka hari Senin pukul 07.30 WIB' }
                };

                const info = schedules[day];
                let isOpen = false;
                let label = 'Tutup (Akhir Pekan)';

                if (info.open !== null) {
                    if (minutesNow >= info.open && minutesNow <= info.close) {
                        isOpen = true;
                        label = 'Buka Sekarang';
                    } else if (minutesNow < info.open) {
                        label = 'Belum Buka';
                    } else {
                        label = 'Sudah Tutup';
                    }
                }

                badge.classList.toggle('is-open', isOpen);
                badge.classList.toggle('is-closed', !isOpen);
                statusText.textContent = label;
                clockText.textContent = `${info.hari}, ${hh}.${mm} WIB`;
                hoursText.textContent = info.label;
                piketText.textContent = `Agenda Hari Ini: ${info.piket}`;
            }

            refreshLiveLibraryStatus();
            setInterval(refreshLiveLibraryStatus, 30000);

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function syncCategoryActiveStates(selectedId) {
                const selectedStr = String(selectedId || '');
                activeCategoryId = selectedStr;
                catalogPills.forEach(el => {
                    el.classList.toggle('active', String(el.dataset.categoryId || '') === selectedStr);
                });
            }

            const coverIconMap = {
                religion: '<svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path><line x1="12" y1="6" x2="12" y2="12"></line><line x1="9" y1="9" x2="15" y2="9"></line></svg>',
                language: '<svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>',
                story: '<svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>',
                globe: '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>',
                science: '<svg viewBox="0 0 24 24"><path d="M10 2v7.31L4.2 19.34A2 2 0 0 0 5.92 22h12.16a2 2 0 0 0 1.72-2.66L14 9.31V2"></path><line x1="8.5" y1="2" x2="15.5" y2="2"></line><line x1="7" y1="16" x2="17" y2="16"></line></svg>',
                math: '<svg viewBox="0 0 24 24"><rect x="4" y="2" width="16" height="20" rx="2"></rect><line x1="8" y1="6" x2="16" y2="6"></line><line x1="8" y1="12" x2="16" y2="12"></line><line x1="8" y1="16" x2="13" y2="16"></line></svg>',
                art: '<svg viewBox="0 0 24 24"><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.9 0 1.6-.7 1.6-1.7 0-.4-.2-.8-.4-1.1-.3-.3-.4-.6-.4-1.1a1.6 1.6 0 0 1 1.7-1.7h2c3 0 5.5-2.5 5.5-5.5C22 6 17.5 2 12 2z"></path></svg>',
                sport: '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path><path d="M2 12h20"></path></svg>',
                book: '<svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>'
            };

            function renderCatalogCards(books) {
                if (!catalogGrid) return;

                if (!books.length) {
                    catalogGrid.innerHTML = `
                        <div class="empty-catalog-box">
                            <div class="empty-icon-wrap" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </div>
                            <h4>Buku Tidak Ditemukan</h4>
                            <p>Tidak ada koleksi yang cocok dengan kata kunci atau kategori yang dipilih. Coba kata kunci lain atau tampilkan semua koleksi.</p>
                            <button type="button" class="btn-empty-reset js-reset-trigger">
                                Tampilkan Semua Buku
                            </button>
                        </div>
                    `;
                    return;
                }

                catalogGrid.innerHTML = books.map(book => {
                    bookStore.set(Number(book.id_buku), book);
                    const statusIcon = book.tersedia
                        ? '<svg viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>'
                        : '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>';
                    const statusClass = book.tersedia ? 'available' : 'unavailable';

                    const hasPhoto = Boolean(book.cover_url);
                    const iconSvg = coverIconMap[book.cover_icon] || coverIconMap.book;
                    const coverMarkup = hasPhoto
                        ? `<img src="${escapeHtml(book.cover_url)}" alt="Sampul ${escapeHtml(book.judul)}" class="book-cover-photo" loading="lazy">`
                        : `<div class="cover-center-emblem"><span class="cover-emblem-icon" aria-hidden="true">${iconSvg}</span></div>`;

                    return `
                        <article
                            class="book-item-card"
                            role="button"
                            tabindex="0"
                            data-book-id="${Number(book.id_buku)}"
                            aria-label="Buka detail buku ${escapeHtml(book.judul)}"
                        >
                            <div class="book-cover-frame tone-${escapeHtml(book.cover_tone)} ${hasPhoto ? 'has-photo' : ''}">
                                ${hasPhoto ? coverMarkup : ''}
                                <div class="cover-top-meta">
                                    <span class="cover-badge-category">${escapeHtml(book.kategori)}</span>
                                    <span class="cover-book-code">${escapeHtml(book.kode_buku)}</span>
                                </div>
                                ${hasPhoto ? '' : coverMarkup}
                            </div>

                            <div class="book-item-body">
                                <h3 class="book-main-title" title="${escapeHtml(book.judul)}">
                                    ${escapeHtml(book.judul)}
                                </h3>

                                <div class="book-meta-line" title="Penulis: ${escapeHtml(book.penulis)}">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    <span>${escapeHtml(book.penulis)}</span>
                                </div>

                                <div class="book-meta-line" title="${escapeHtml(book.lokasi_rak)}">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                        <circle cx="12" cy="10" r="3"></circle>
                                    </svg>
                                    <span>${escapeHtml(book.lokasi_rak)}</span>
                                </div>

                                <div class="book-publisher-row">
                                    ${escapeHtml(book.penerbit)} &middot; ${escapeHtml(book.tahun_terbit)}
                                </div>

                                <div class="book-item-footer">
                                    <span class="status-pill ${statusClass}">
                                        ${statusIcon}
                                        <span>${escapeHtml(book.status_badge)}</span>
                                    </span>
                                    <span class="card-detail-cue">Detail &rarr;</span>
                                </div>
                            </div>
                        </article>
                    `;
                }).join('');
            }

            function updateFilterBanner(meta) {
                const hasFilter = Boolean(meta.search || meta.kategori || meta.tersedia_saja);

                if (btnResetFilter) {
                    btnResetFilter.classList.toggle('hidden', !hasFilter);
                }

                if (!activeFilterBanner || !activeFilterText) return;

                if (!hasFilter) {
                    activeFilterBanner.classList.add('hidden');
                    activeFilterText.innerHTML = '';
                    return;
                }

                const parts = ['Menampilkan hasil'];
                if (meta.search) {
                    parts.push(`untuk <strong>&ldquo;${escapeHtml(meta.search)}&rdquo;</strong>`);
                }
                if (meta.kategori) {
                    parts.push(`pada kategori <strong>${escapeHtml(meta.kategori_nama || meta.kategori)}</strong>`);
                }
                if (meta.tersedia_saja) {
                    parts.push('(hanya buku tersedia)');
                }
                parts.push(`&mdash; <strong>${Number(meta.total_filtered)}</strong> judul ditemukan.`);

                activeFilterText.innerHTML = parts.join(' ');
                activeFilterBanner.classList.remove('hidden');
            }

            function updateBrowserUrl(q, kategori, tersedia) {
                const params = new URLSearchParams();
                if (q) params.set('q', q);
                if (kategori) params.set('kategori', kategori);
                if (tersedia) params.set('tersedia', '1');

                const queryStr = params.toString();
                const targetUrl = queryStr ? `${homeUrl}?${queryStr}` : homeUrl;
                window.history.replaceState({}, '', targetUrl);
            }

            async function fetchCatalog() {
                const q = (catalogSearchInput?.value ?? '').trim();
                const kategori = activeCategoryId;
                const tersedia = Boolean(catalogAvailableOnly?.checked);

                syncCategoryActiveStates(kategori);

                if (activeController) {
                    activeController.abort();
                }
                activeController = new AbortController();

                const params = new URLSearchParams();
                if (q) params.set('q', q);
                if (kategori) params.set('kategori', kategori);
                if (tersedia) params.set('tersedia', '1');

                catalogGrid?.classList.add('is-loading');

                try {
                    const url = params.toString() ? `${catalogEndpoint}?${params.toString()}` : catalogEndpoint;
                    const response = await fetch(url, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        signal: activeController.signal,
                    });

                    if (!response.ok) {
                        throw new Error('Gagal memuat katalog buku');
                    }

                    const payload = await response.json();
                    renderCatalogCards(payload.books || []);

                    if (catalogShownCount) {
                        catalogShownCount.textContent = String(payload.meta?.total_filtered ?? 0);
                    }
                    if (catalogTotalCount && payload.meta?.total_all !== undefined) {
                        catalogTotalCount.textContent = String(payload.meta.total_all);
                    }

                    updateFilterBanner(payload.meta || {});
                    updateBrowserUrl(q, kategori, tersedia);
                } catch (err) {
                    if (err.name !== 'AbortError') {
                        console.error(err);
                    }
                } finally {
                    catalogGrid?.classList.remove('is-loading');
                }
            }

            function scheduleCatalogFetch(delayMs = 260) {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => fetchCatalog(), delayMs);
            }

            function resetAllFilters() {
                if (catalogSearchInput) {
                    catalogSearchInput.value = '';
                }
                syncCategoryActiveStates('');
                if (catalogAvailableOnly) {
                    catalogAvailableOnly.checked = false;
                }
                fetchCatalog();
            }

            btnExploreCatalog?.addEventListener('click', e => {
                e.preventDefault();
                catalogSection?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });

            catalogSearchInput?.addEventListener('input', () => {
                scheduleCatalogFetch(260);
            });

            catalogAvailableOnly?.addEventListener('change', () => {
                fetchCatalog();
            });

            btnResetFilter?.addEventListener('click', resetAllFilters);

            // Category pills inside #koleksi
            catalogPills.forEach(pill => {
                pill.addEventListener('click', () => {
                    const catId = String(pill.dataset.categoryId || '');
                    syncCategoryActiveStates(catId);
                    fetchCatalog();
                });
            });

            // Event delegation for clicking any book card, featured book, or empty-state reset
            document.addEventListener('click', e => {
                const resetTrigger = e.target.closest('.js-reset-trigger');
                if (resetTrigger) {
                    resetAllFilters();
                    return;
                }

                const cardTrigger = e.target.closest('.book-item-card, .js-featured-book-btn');
                if (cardTrigger) {
                    const bookId = Number(cardTrigger.dataset.bookId);
                    const book = bookStore.get(bookId);
                    if (book) {
                        openBookDetailModal(book);
                    }
                }
            });

            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') {
                    closeBookDetailModal();
                    return;
                }

                if ((e.key === 'Enter' || e.key === ' ') && e.target.classList?.contains('book-item-card')) {
                    e.preventDefault();
                    const bookId = Number(e.target.dataset.bookId);
                    const book = bookStore.get(bookId);
                    if (book) {
                        openBookDetailModal(book);
                    }
                }
            });

            // Modal Detail Buku
            function openBookDetailModal(book) {
                if (!bookModal) return;

                const coverEl = document.getElementById('modalBookCover');
                if (coverEl) {
                    const tone = book.cover_tone || 'navy';
                    coverEl.className = `modal-cover-box tone-${tone}`;
                    if (book.cover_url) {
                        coverEl.innerHTML = `<img src="${escapeHtml(book.cover_url)}" alt="Sampul ${escapeHtml(book.judul || '')}">`;
                    } else {
                        const iconSvg = coverIconMap[book.cover_icon] || coverIconMap.book;
                        coverEl.innerHTML = `<div class="modal-cover-emblem" aria-hidden="true">${iconSvg}</div>`;
                    }
                }

                document.getElementById('modalBookCategory').textContent = book.kategori || 'Umum';

                const statusEl = document.getElementById('modalBookStatusBadge');
                if (statusEl) {
                    statusEl.textContent = book.status_badge || (book.tersedia ? 'Tersedia' : 'Sedang Dipinjam');
                    statusEl.className = `modal-status-chip ${book.tersedia ? 'available' : 'unavailable'}`;
                }

                document.getElementById('modalBookTitle').textContent = book.judul || '-';
                document.getElementById('modalBookAuthor').textContent = `Penulis: ${book.penulis || '-'}`;
                document.getElementById('modalBookCode').textContent = book.kode_buku || '-';
                document.getElementById('modalBookShelf').textContent = book.lokasi_rak || '-';

                const pubYear = [book.penerbit, book.tahun_terbit]
                    .filter(val => val && val !== '—')
                    .join(' · ');
                document.getElementById('modalBookPublisherYear').textContent = pubYear || 'Koleksi Perpustakaan';

                document.getElementById('modalBookSynopsis').textContent =
                    book.abstrak || book.sinopsis || 'Abstrak belum tersedia.';

                bookModal.classList.add('active');
                document.body.style.overflow = 'hidden';
                modalCloseBtn?.focus();
            }

            function closeBookDetailModal() {
                if (!bookModal) return;
                bookModal.classList.remove('active');
                document.body.style.overflow = '';
            }

            modalCloseBtn?.addEventListener('click', closeBookDetailModal);
            bookModal?.addEventListener('click', e => {
                if (e.target === bookModal) {
                    closeBookDetailModal();
                }
            });
        })();
    </script>
</body>
</html>

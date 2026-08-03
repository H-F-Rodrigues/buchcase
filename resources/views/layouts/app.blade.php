<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BuchCase') &mdash; BuchCase</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,500;0,700;1,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ===== Banner Theme (claro) ===== */
        :root {
            --color-bg: #f8f9fb;
            --color-bg-alt: #eef2f6;
            --color-text: #0a172f;
            --color-text-muted: #4b5c73;
            --color-primary: #0a172f;
            --color-primary-light: #1c3360;
            --color-gold: #b8972a;
            --color-gold-light: #d4af37;
            --color-border: #dce4ed;
            --color-card-bg: #ffffff;
            --color-danger: #c0392b;
            --color-danger-light: #e74c3c;
            --color-header-bg: #0a172f;
            --color-header-bg-alt: #12244a;
            --color-on-primary: #f5c842;
            --color-on-gold: #0a172f;
            --shadow: 0 2px 12px rgba(10, 23, 47, 0.08);
            --shadow-lg: 0 12px 34px rgba(10, 23, 47, 0.18);
        }

        /* ===== Banner Theme (escuro / quase preto-azulado) ===== */
        body.dark-mode {
            --color-bg: #0a172f;
            --color-bg-alt: #06101f;
            --color-text: #eef2f6;
            --color-text-muted: #a0b3cc;
            --color-primary: #e2b735;
            --color-primary-light: #f5c842;
            --color-gold: #f5c842;
            --color-gold-light: #ffe08a;
            --color-border: #2a4673;
            --color-card-bg: #102240;
            --color-danger: #ff6b6b;
            --color-danger-light: #ff8787;
            --color-header-bg: #050d1a;
            --color-header-bg-alt: #0a172f;
            --color-on-primary: #0a172f;
            --color-on-gold: #0a172f;
            --shadow: 0 2px 12px rgba(0, 0, 0, 0.35);
            --shadow-lg: 0 14px 38px rgba(0, 0, 0, 0.55);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial, sans-serif;
            background: var(--color-bg-alt);
            color: var(--color-text);
            transition: background 0.25s ease, color 0.25s ease;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a { color: var(--color-primary); text-decoration: none; transition: color 0.15s ease; }
        a:hover { color: var(--color-gold); }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }
        .main-content { animation: fadeInUp 0.45s ease both; }
        .fade-in { animation: fadeIn 0.35s ease both; }
        .book-grid .book-card, .simple-list li {
            animation: fadeInUp 0.4s ease both;
        }
        @media (prefers-reduced-motion: reduce) {
            .main-content, .fade-in, .book-grid .book-card, .simple-list li { animation: none; }
        }

        /* Header */
        .site-header {
            background: linear-gradient(135deg, var(--color-header-bg) 0%, var(--color-header-bg-alt) 100%);
            color: #fff;
            border-bottom: 1px solid rgba(245, 200, 66, 0.28);
            overflow: hidden;
            padding: 0.9rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 500;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        /* detalhe decorativo: arcos dourados minimalistas, como no banner */
        .site-header::after {
            content: '';
            position: absolute;
            right: -60px;
            bottom: -140px;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            border: 1.5px solid rgba(245, 200, 66, 0.30);
            box-shadow: 0 0 0 26px rgba(245, 200, 66, 0.05);
            pointer-events: none;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-family: 'Fraunces', Georgia, serif;
            font-size: 1.5rem;
            font-weight: 700;
            font-style: italic;
            color: #fff;
            letter-spacing: 0.3px;
        }
        .brand i { color: var(--color-gold-light); }
        .brand-logo {
            height: 36px;
            width: auto;
            display: block;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
            flex-shrink: 0;
        }
        .brand:hover { color: var(--color-gold-light); }
        .brand:hover .brand-logo { box-shadow: 0 2px 12px rgba(245, 200, 66, 0.35); }
        .brand-wrap { display: flex; flex-direction: column; }
        .brand-slogan {
            font-size: 0.68rem;
            color: rgba(245, 200, 66, 0.85);
            font-weight: 400;
            letter-spacing: 0.4px;
            margin-top: -2px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            flex-wrap: wrap;
        }

        .nav-links a, .nav-links button.link-btn {
            color: #eef3fb;
            font-weight: 500;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            background: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            padding: 0;
        }
        .nav-links a:hover, .nav-links button.link-btn:hover { color: var(--color-gold-light); }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.3rem 0.7rem 0.3rem 0.3rem;
            background: rgba(255,255,255,0.12);
            border-radius: 999px;
        }
        .nav-user img, .nav-user .avatar-placeholder {
            width: 30px; height: 30px; border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--color-gold-light);
            background: var(--color-header-bg-alt);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 0.8rem;
        }

        .theme-toggle {
            background: rgba(255,255,255,0.15);
            border: none;
            color: #fff;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            transition: background 0.2s;
        }
        .theme-toggle:hover { background: var(--color-gold-light); color: #0a172f; border-color: var(--color-gold-light); }

        /* Main */
        .main-content {
            flex: 1;
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 2rem 1.5rem 3rem;
        }

        .page-title {
            font-family: 'Fraunces', Georgia, serif;
            color: var(--color-primary);
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        body.dark-mode .page-title { color: var(--color-gold); }
        h1, h2, h3 { font-family: 'Fraunces', Georgia, serif; color: var(--color-primary); }
        body.dark-mode h1, body.dark-mode h2, body.dark-mode h3 { color: var(--color-gold); }

        /* Cards / panels */
        .panel {
            background: var(--color-card-bg);
            border: 1px solid var(--color-border);
            border-radius: 14px;
            box-shadow: var(--shadow);
            padding: 2rem;
        }
        body.dark-mode .panel {
            background: linear-gradient(160deg, rgba(22, 40, 74, 0.95) 0%, rgba(16, 34, 64, 0.95) 100%);
            border-color: rgba(245, 200, 66, 0.14);
            box-shadow: var(--shadow-lg);
        }

        .auth-panel {
            max-width: 440px;
            margin: 2rem auto;
        }

        /* Forms */
        label { display: block; margin-bottom: 0.35rem; font-weight: 600; font-size: 0.9rem; color: var(--color-text-muted); }
        .form-group { margin-bottom: 1.15rem; }

        input[type="text"], input[type="email"], input[type="password"], textarea, select {
            width: 100%;
            padding: 0.65rem 0.85rem;
            border: 1.5px solid var(--color-border);
            border-radius: 8px;
            background: var(--color-bg);
            color: var(--color-text);
            font-size: 0.95rem;
            font-family: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: var(--color-primary-light);
            box-shadow: 0 0 0 3px rgba(43, 90, 155, 0.15);
        }
        textarea { resize: vertical; min-height: 90px; }

        .password-wrap { position: relative; }
        .password-wrap input { padding-right: 2.6rem; }
        .toggle-eye {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--color-text-muted);
            font-size: 1rem;
        }
        .toggle-eye:hover { color: var(--color-primary); }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.7rem 1.4rem;
            border-radius: 8px;
            border: none;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            transition: transform 0.15s, box-shadow 0.15s, background 0.2s;
        }
        .btn:active { transform: scale(0.97); }
        .btn-primary {
            background: linear-gradient(135deg, #0a172f 0%, #1c3360 100%);
            color: var(--color-gold-light);
        }
        .btn-primary:hover { box-shadow: var(--shadow-lg); color: #ffe08a; }
        body.dark-mode .btn-primary {
            background: linear-gradient(135deg, var(--color-gold) 0%, var(--color-gold-light) 100%);
            color: #0a172f;
        }
        body.dark-mode .btn-primary:hover { color: #0a172f; }
        .btn-gold {
            background: linear-gradient(135deg, #d4af37 0%, #f5c842 100%);
            color: #0a172f;
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, #f5c842 0%, #d4af37 100%);
            color: #0a172f;
            box-shadow: var(--shadow-lg);
        }
        .btn-outline {
            background: transparent;
            border: 1.5px solid var(--color-primary);
            color: var(--color-primary);
        }
        body.dark-mode .btn-outline { border-color: var(--color-gold); color: var(--color-gold); }
        .btn-outline:hover { background: var(--color-primary); color: #fff; }
        body.dark-mode .btn-outline:hover { background: var(--color-gold); color: #0a172f; }
        .btn-danger { background: var(--color-danger); color: #fff; }
        .btn-danger:hover { background: var(--color-danger-light); }
        .btn-block { width: 100%; justify-content: center; }
        .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.85rem; }

        .form-footer-link { text-align: center; margin-top: 1.25rem; font-size: 0.9rem; color: var(--color-text-muted); }

        .error-list {
            position: relative;
            list-style: none;
            margin: 0 0 1.1rem;
            padding: 0.85rem 1rem 0.85rem 2.5rem;
            background: rgba(192, 57, 43, 0.07);
            border: 1px solid rgba(192, 57, 43, 0.35);
            border-left: 4px solid var(--color-danger);
            border-radius: 8px;
            color: var(--color-danger);
            font-size: 0.85rem;
            animation: fadeInUp 0.3s ease both;
        }
        .error-list::before {
            content: "\f071";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            left: 1rem;
            top: 0.9rem;
        }
        .error-list li { margin: 0.15rem 0; }
        .error-list.js-error-list:empty { display: none; }
        .field-error {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            color: var(--color-danger);
            font-size: 0.8rem;
            margin-top: 0.4rem;
            animation: fadeInUp 0.2s ease both;
        }
        .field-error:empty { display: none; margin-top: 0; }
        .field-error::before {
            content: "\f06a";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            font-size: 0.75rem;
        }
        input.is-invalid, textarea.is-invalid, select.is-invalid {
            border-color: var(--color-danger) !important;
            box-shadow: 0 0 0 3px rgba(192, 57, 43, 0.12) !important;
        }

        .alert-success {
            background: rgba(45, 156, 91, 0.08);
            border: 1px solid rgba(45, 156, 91, 0.35);
            border-left: 4px solid #2d9c5b;
            color: #218249;
            padding: 0.85rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.25rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            animation: fadeInUp 0.3s ease both;
        }
        body.dark-mode .alert-success { color: #6fe0a0; }

        /* Image preview */
        .image-preview-row { display: flex; gap: 1.25rem; align-items: center; margin-bottom: 0.75rem; flex-wrap: wrap; }
        .image-preview-box { text-align: center; }
        .image-preview-box span { display: block; font-size: 0.75rem; color: var(--color-text-muted); margin-bottom: 0.35rem; }
        .image-preview-box img, .image-preview-box .no-image {
            width: 110px; height: 110px; object-fit: cover;
            border-radius: 10px; border: 2px solid var(--color-border);
            display: block;
        }
        .image-preview-box .no-image {
            display: flex; align-items: center; justify-content: center;
            color: var(--color-text-muted); background: var(--color-bg-alt); font-size: 1.5rem;
        }
        .file-input-label {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.55rem 1rem; border-radius: 8px;
            border: 1.5px dashed var(--color-primary-light);
            color: var(--color-primary);
            cursor: pointer; font-size: 0.85rem; font-weight: 600;
        }
        body.dark-mode .file-input-label { color: var(--color-gold); border-color: var(--color-gold); }
        .file-input-label:hover { background: var(--color-bg-alt); }
        input[type="file"] { display: none; }

        /* Tables / lists */
        .list-panel { padding: 0; overflow: hidden; }
        .simple-list { list-style: none; margin: 0; padding: 0; }
        .simple-list li {
            display: flex; justify-content: space-between; align-items: center;
            gap: 0.85rem; flex-wrap: wrap;
            padding: 1rem 1.5rem; border-bottom: 1px solid var(--color-border);
        }
        /* Bloco do avatar + nome/e-mail: pode encolher e quebrar linha */
        .simple-list li > div:first-child { flex: 1 1 220px; min-width: 0; }
        .simple-list li > div:first-child > div { min-width: 0; }
        .simple-list li img,
        .simple-list li .avatar-placeholder { flex: 0 0 auto; }
        .simple-list li .btn { flex: 0 0 auto; white-space: nowrap; }
        .simple-list li:last-child { border-bottom: none; }
        .simple-list li:hover { background: var(--color-bg-alt); }
        .list-user-name { font-weight: 600; overflow-wrap: anywhere; }
        .list-user-email { font-size: 0.85rem; color: var(--color-text-muted); overflow-wrap: anywhere; }

        .empty-state {
            text-align: center; padding: 3rem 1rem; color: var(--color-text-muted);
        }
        .empty-state i { font-size: 2.5rem; margin-bottom: 0.75rem; display: block; color: var(--color-gold); }
        .empty-state.big-illustration i { font-size: 3.5rem; }
        .empty-state h3 { color: var(--color-text); margin: 0 0 0.35rem; font-family: 'Fraunces', Georgia, serif; }
        .empty-state p { margin: 0 0 0.25rem; }

        /* Search bar */
        .search-bar-wrap { position: relative; flex: 1; min-width: 200px; max-width: 360px; }
        .search-bar-wrap i.search-icon {
            position: absolute; left: 0.9rem; top: 50%; transform: translateY(-50%);
            color: var(--color-text-muted); font-size: 0.85rem;
        }
        .search-bar-wrap input {
            padding-left: 2.4rem;
        }
        .search-bar-wrap .clear-search {
            position: absolute; right: 0.6rem; top: 50%; transform: translateY(-50%);
            background: none; border: none; color: var(--color-text-muted);
            cursor: pointer; font-size: 0.85rem; display: none;
        }
        .search-bar-wrap.has-value .clear-search { display: block; }

        .count-badge {
            display: inline-flex; align-items: center; gap: 0.4rem;
            background: var(--color-bg-alt); border: 1px solid var(--color-border);
            color: var(--color-text-muted); font-size: 0.8rem; font-weight: 600;
            padding: 0.35rem 0.8rem; border-radius: 999px; white-space: nowrap;
        }
        .count-badge i { color: var(--color-gold); }

        /* Contextual meta icons on book cards */
        .book-meta-icons { display: flex; gap: 0.4rem; margin-top: 0.4rem; }
        .book-meta-icons i {
            font-size: 0.7rem; color: var(--color-text-muted);
            background: var(--color-bg-alt); border: 1px solid var(--color-border);
            width: 20px; height: 20px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
        .book-meta-icons i.meta-active { color: var(--color-primary); border-color: var(--color-primary-light); }
        body.dark-mode .book-meta-icons i.meta-active { color: var(--color-gold-light); border-color: var(--color-gold); }
        .book-meta-icons i.meta-rating { color: var(--color-gold); border-color: var(--color-gold); }

        /* No-results state for filters */
        .no-results { display: none; }
        .no-results.show { display: block; }

        .btn:disabled { opacity: 0.75; cursor: wait; }
        .fa-spin-fast { animation: spin 0.6s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Book grid (dashboard/books) */
        .grid-toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem; }
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(165px, 1fr));
            gap: 1.5rem;
        }
        .book-card {
            background: var(--color-card-bg);
            border: 1px solid var(--color-border);
            border-radius: 12px;
            overflow: visible;
            box-shadow: var(--shadow);
            position: relative;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .book-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }
        body.dark-mode .book-card {
            background: linear-gradient(160deg, rgba(22, 40, 74, 0.92) 0%, rgba(16, 34, 64, 0.92) 100%);
            border-color: rgba(245, 200, 66, 0.14);
        }
        body.dark-mode .book-card:hover { border-color: rgba(245, 200, 66, 0.4); }
        .book-cover-link { display: block; border-radius: 12px 12px 0 0; overflow: hidden; }
        .book-cover {
            width: 100%; aspect-ratio: 2/3; object-fit: cover; display: block;
            background: var(--color-bg-alt);
        }
        .book-cover-placeholder {
            width: 100%; aspect-ratio: 2/3;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, var(--color-header-bg) 0%, var(--color-header-bg-alt) 100%);
            color: var(--color-gold-light); font-size: 2rem;
            border-radius: 12px 12px 0 0;
        }
        .book-info { padding: 0.75rem 0.9rem 0.9rem; }
        .book-title { font-weight: 700; font-size: 0.9rem; margin: 0 0 0.2rem; color: var(--color-text); line-height: 1.25; }
        .book-author { font-size: 0.78rem; color: var(--color-text-muted); margin: 0; }

        .card-menu-wrap { position: absolute; top: 0.5rem; right: 0.5rem; }
        .card-menu-btn {
            width: 30px; height: 30px; border-radius: 50%;
            background: rgba(0,0,0,0.45); color: #fff; border: none;
            cursor: pointer; font-size: 1rem; display: flex; align-items: center; justify-content: center;
        }
        .card-menu-btn:hover { background: var(--color-gold); color: var(--color-primary); }
        .card-dropdown {
            display: none;
            position: absolute; top: 36px; right: 0;
            background: var(--color-card-bg); border: 1px solid var(--color-border);
            border-radius: 8px; box-shadow: var(--shadow-lg);
            min-width: 130px; overflow: hidden; z-index: 50;
        }
        .card-dropdown.open { display: block; }
        .card-dropdown a, .card-dropdown button {
            display: flex; align-items: center; gap: 0.5rem;
            width: 100%; text-align: left; padding: 0.6rem 0.9rem;
            background: none; border: none; font-size: 0.85rem;
            color: var(--color-text); cursor: pointer; font-family: inherit;
        }
        .card-dropdown a:hover { background: var(--color-bg-alt); color: var(--color-primary); }
        .card-dropdown button.danger { color: var(--color-danger); }
        .card-dropdown button.danger:hover { background: rgba(192,57,43,0.08); }

        .add-book-fab {
            display: inline-flex; align-items: center; gap: 0.5rem;
        }

        /* Book detail */
        .book-detail { display: flex; gap: 2rem; flex-wrap: wrap; }
        .book-detail-cover { flex: 0 0 240px; }
        .book-detail-cover img, .book-detail-cover .book-cover-placeholder {
            width: 240px; aspect-ratio: 2/3; border-radius: 12px; object-fit: cover;
            box-shadow: var(--shadow-lg);
        }
        .book-detail-body { flex: 1; min-width: 260px; }
        .book-detail-body h1 { font-family: 'Fraunces', Georgia, serif; color: var(--color-primary); margin: 0 0 0.3rem; font-size: 2rem; }
        body.dark-mode .book-detail-body h1 { color: var(--color-gold-light); }
        .book-detail-author { color: var(--color-text-muted); margin-bottom: 0.75rem; }
        .book-section { margin-top: 1.25rem; }
        .book-section h3 {
            font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.6px;
            color: var(--color-gold); margin-bottom: 0.4rem;
        }
        body.dark-mode .book-section h3 { color: var(--color-gold-light); }
        .book-section p { margin: 0; line-height: 1.6; color: var(--color-text); }
        .book-actions { margin-top: 1.5rem; display: flex; gap: 0.75rem; flex-wrap: wrap; }

        /* Stars */
        .stars-display { display: inline-flex; gap: 2px; color: #d4af37; font-size: 1.1rem; }
        body.dark-mode .stars-display { color: #f5c842; text-shadow: 0 0 10px rgba(245, 200, 66, 0.35); }
        .stars-input { display: inline-flex; gap: 6px; font-size: 1.7rem; cursor: pointer; }
        .stars-input i { color: var(--color-border); transition: color 0.15s, transform 0.1s; }
        .stars-input i.filled { color: #d4af37; }
        .stars-input i.half { color: #d4af37; }
        body.dark-mode .stars-input i.filled,
        body.dark-mode .stars-input i.half { color: #f5c842; text-shadow: 0 0 10px rgba(245, 200, 66, 0.35); }
        .stars-input i:hover { transform: scale(1.15); }
        .rating-value-label { margin-left: 0.75rem; font-weight: 700; color: var(--color-primary); }
        body.dark-mode .rating-value-label { color: var(--color-gold); }

        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed; inset: 0; background: rgba(15, 20, 35, 0.55);
            z-index: 1000; align-items: center; justify-content: center; padding: 1rem;
        }
        .modal-overlay.open { display: flex; }
        .modal-box {
            background: var(--color-card-bg); border-radius: 14px;
            padding: 1.75rem; max-width: 380px; width: 100%;
            box-shadow: var(--shadow-lg); text-align: center;
            border: 1px solid var(--color-border);
        }
        .modal-box i.modal-icon { font-size: 2.2rem; color: var(--color-danger); margin-bottom: 0.75rem; }
        .modal-box h3 { margin: 0 0 0.5rem; color: var(--color-text); }
        .modal-box p { color: var(--color-text-muted); margin: 0 0 1.5rem; font-size: 0.9rem; }
        .modal-actions { display: flex; gap: 0.75rem; justify-content: center; }

        /* Footer */
        .site-footer {
            text-align: center; padding: 1.5rem; color: var(--color-text-muted);
            font-size: 0.8rem; border-top: 1px solid var(--color-border);
        }

        /* Mobile nav */
        @media (max-width: 640px) {
            .site-header { padding: 0.75rem 1rem; }
            .nav-links { gap: 0.75rem; row-gap: 0.5rem; }
            .brand-slogan { display: none; }
            .main-content { padding: 1.25rem 1rem 2rem; }
            .book-detail { flex-direction: column; }
            .book-detail-cover { flex: none; width: 100%; }
            .book-detail-cover img, .book-detail-cover .book-cover-placeholder { width: 180px; margin: 0 auto; }
            .book-grid { grid-template-columns: repeat(auto-fill, minmax(125px, 1fr)); gap: 1rem; }
            .grid-toolbar { flex-direction: column; align-items: stretch; }
            .grid-toolbar .search-bar-wrap { max-width: none; }
            .search-and-count { flex-direction: column; align-items: stretch !important; }
            .panel { padding: 1.25rem; }
            .auth-panel { padding: 1.5rem; }
            /* Lista de usuarios em telas pequenas */
            .simple-list li { padding: 0.9rem 1rem; align-items: flex-start; }
            .simple-list li > div:first-child { flex: 1 1 100%; }
            .simple-list li .btn { width: 100%; justify-content: center; }
            .list-user-email { font-size: 0.8rem; }
        }

        @media (max-width: 400px) {
            .simple-list li img,
            .simple-list li .avatar-placeholder { width: 36px !important; height: 36px !important; }
            .list-user-name { font-size: 0.95rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="site-header">
        <a href="{{ auth()->check() ? '/users/dashboard' : '/login' }}" class="brand">
            <img src="{{ asset('favicon.ico') }}" alt="BuchCase Logo" class="brand-logo">
            <span class="brand-wrap">
                BuchCase
                <span class="brand-slogan">Sua estante digital</span>
            </span>
        </a>

        <nav class="nav-links">
            @auth
                <a href="/users/dashboard"><i class="fa-solid fa-gauge"></i> Dashboard</a>
                <a href="/users"><i class="fa-solid fa-users"></i> Usuários</a>

                <span class="nav-user">
                    @if(auth()->user()->photo)
                        <img src="{{ asset('storage/' . auth()->user()->photo) }}" alt="{{ auth()->user()->name }}">
                    @else
                        <span class="avatar-placeholder"><i class="fa-solid fa-user"></i></span>
                    @endif
                    <a href="/users/edit/{{ auth()->id() }}" style="color:#fff; font-size:0.85rem;">{{ auth()->user()->name }}</a>
                </span>

                <form action="/users/logout" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="link-btn" title="Sair">
                        <i class="fa-solid fa-right-from-bracket"></i> Sair
                    </button>
                </form>
            @else
                <a href="/login"><i class="fa-solid fa-right-to-bracket"></i> Entrar</a>
                <a href="/users/create"><i class="fa-solid fa-user-plus"></i> Criar Conta</a>
            @endauth

            <button type="button" class="theme-toggle" id="themeToggleBtn" title="Alternar tema" aria-label="Alternar modo claro/escuro">
                <i class="fa-solid fa-moon" id="themeIcon"></i>
            </button>
        </nav>
    </header>

    <main class="main-content">
        @if (session('success'))
            <div class="alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        &copy; {{ date('Y') }} BuchCase &mdash; sua estante digital.
    </footer>

    <!-- Generic delete confirmation modal -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-box">
            <i class="fa-solid fa-triangle-exclamation modal-icon"></i>
            <h3 id="deleteModalTitle">Confirmar exclusão</h3>
            <p id="deleteModalText">Essa ação não pode ser desfeita. Deseja continuar?</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeDeleteModal()">Cancelar</button>
                <button type="button" class="btn btn-danger" id="deleteModalConfirmBtn">
                    <i class="fa-solid fa-trash"></i> Confirmar
                </button>
            </div>
        </div>
    </div>

    <script>
        /* ---------- Dark / Light mode ---------- */
        (function () {
            const body = document.body;
            const icon = document.getElementById('themeIcon');
            const btn = document.getElementById('themeToggleBtn');
            const saved = localStorage.getItem('buchcase-theme');

            function applyTheme(theme) {
                if (theme === 'dark') {
                    body.classList.add('dark-mode');
                    icon.classList.remove('fa-moon');
                    icon.classList.add('fa-sun');
                } else {
                    body.classList.remove('dark-mode');
                    icon.classList.remove('fa-sun');
                    icon.classList.add('fa-moon');
                }
            }

            applyTheme(saved === 'light' ? 'light' : 'dark');

            btn.addEventListener('click', function () {
                const isDark = body.classList.contains('dark-mode');
                const newTheme = isDark ? 'light' : 'dark';
                applyTheme(newTheme);
                localStorage.setItem('buchcase-theme', newTheme);
            });
        })();

        /* ---------- Password show/hide ---------- */
        function togglePasswordVisibility(inputId, btnEl) {
            const input = document.getElementById(inputId);
            const icon = btnEl.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        /* ---------- Image preview ---------- */
        function previewImageFile(inputEl, previewImgId, placeholderId) {
            const file = inputEl.files && inputEl.files[0];
            const img = document.getElementById(previewImgId);
            if (!file || !img) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                img.style.display = 'block';
                const placeholder = placeholderId ? document.getElementById(placeholderId) : null;
                if (placeholder) placeholder.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }

        /* =====================================================================
         * Validação de formulários no cliente (JavaScript puro)
         * Não substitui a validação do servidor: apenas melhora a experiência,
         * exibindo mensagens em português próximas a cada campo e no topo do
         * formulário, sem recarregar a página.
         * ===================================================================== */

        /* Mensagens específicas por campo (chave = atributo "name" do input) */
        const FIELD_MESSAGES = {
            name: {
                required: 'O nome é obrigatório.'
            },
            email: {
                required: 'O e-mail é obrigatório.',
                email: 'Digite um e-mail válido.'
            },
            password: {
                required: 'A senha é obrigatória.',
                minlength: 'A senha deve ter pelo menos {min} caracteres.'
            },
            password_confirmation: {
                required: 'Confirme a senha.',
                match: 'As senhas não coincidem.'
            },
            photo: {
                image: 'O arquivo deve ser uma imagem (JPG ou PNG).',
                maxsize: 'A imagem deve ter no máximo {max}MB.'
            },
            cover: {
                image: 'O arquivo deve ser uma imagem (JPG, PNG ou GIF).',
                maxsize: 'A imagem deve ter no máximo {max}MB.'
            }
        };

        function getFieldLabel(field) {
            const group = field.closest('.form-group');
            const label = group ? group.querySelector('label') : null;
            return label ? label.textContent.replace('*', '').trim() : (field.name || 'Campo');
        }

        /**
         * Valida um único campo e retorna a mensagem de erro (string) ou null se estiver válido.
         */
        function validateField(field) {
            if (!field || !field.name) return null;
            const messages = FIELD_MESSAGES[field.name] || {};

            /* ---- Upload de imagem (cover / photo) ---- */
            if (field.type === 'file') {
                const file = field.files && field.files[0];
                if (!file) {
                    if (field.hasAttribute('required')) {
                        return messages.required || 'Este arquivo é obrigatório.';
                    }
                    return null;
                }
                const acceptedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif'];
                if (acceptedTypes.indexOf(file.type) === -1) {
                    return messages.image || 'O arquivo deve ser uma imagem válida.';
                }
                const maxMb = parseFloat(field.dataset.maxSizeMb || '2');
                if (file.size > maxMb * 1024 * 1024) {
                    return (messages.maxsize || 'A imagem deve ter no máximo {max}MB.').replace('{max}', maxMb);
                }
                return null;
            }

            const value = field.value.trim();

            /* ---- Confirmação de senha (ou qualquer campo pareado via data-match) ---- */
            if (field.dataset.match) {
                const otherField = document.getElementById(field.dataset.match);
                if (otherField) {
                    const otherValue = otherField.value.trim();
                    const mustMatch = otherValue !== '' || field.hasAttribute('required');
                    if (mustMatch && value === '') {
                        return messages.required || 'Confirme a senha.';
                    }
                    if (value !== '' && value !== otherValue) {
                        return messages.match || 'Os valores não coincidem.';
                    }
                }
            }

            /* ---- Campo obrigatório vazio ---- */
            if (field.hasAttribute('required') && value === '') {
                return messages.required || `O campo ${getFieldLabel(field)} é obrigatório.`;
            }

            /* Campo opcional e vazio: nada mais para validar */
            if (value === '') return null;

            /* ---- Formato de e-mail ---- */
            if (field.type === 'email') {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(value)) {
                    return messages.email || 'Digite um e-mail válido.';
                }
            }

            /* ---- Tamanho mínimo (ex.: senha) ---- */
            const minlength = field.getAttribute('minlength');
            if (minlength && value.length < parseInt(minlength, 10)) {
                return (messages.minlength || `Este campo deve ter pelo menos ${minlength} caracteres.`).replace('{min}', minlength);
            }

            return null;
        }

        /**
         * Valida todos os campos nomeados de um formulário.
         * Retorna um objeto { nomeDoCampo: mensagemDeErro }.
         */
        function validateForm(form) {
            const errors = {};
            const fields = form.querySelectorAll('input[name], textarea[name], select[name]');
            fields.forEach(function (field) {
                if (field.type === 'hidden') return;
                const error = validateField(field);
                if (error) errors[field.name] = error;
            });
            return errors;
        }

        function fieldErrorContainer(field) {
            const group = field.closest('.form-group') || field.parentElement;
            let errorEl = group.querySelector('.field-error');
            if (!errorEl) {
                errorEl = document.createElement('span');
                errorEl.className = 'field-error';
                group.appendChild(errorEl);
            }
            return errorEl;
        }

        function setFieldError(field, message) {
            field.classList.add('is-invalid');
            field.setAttribute('aria-invalid', 'true');
            const errorEl = fieldErrorContainer(field);
            errorEl.textContent = message;
            errorEl.id = errorEl.id || ('js-error-' + field.name);
            field.setAttribute('aria-describedby', errorEl.id);
        }

        function clearFieldError(field) {
            const group = field.closest('.form-group') || field.parentElement;
            const errorEl = group ? group.querySelector('.field-error') : null;
            if (errorEl) errorEl.textContent = '';
            field.classList.remove('is-invalid');
            field.removeAttribute('aria-invalid');
            field.removeAttribute('aria-describedby');
        }

        /**
         * Exibe todos os erros: no topo do formulário (lista) e junto a cada campo.
         * Também move o foco para o primeiro campo com problema.
         */
        function showErrors(form, errors) {
            clearErrors(form);
            const fieldNames = Object.keys(errors);
            if (fieldNames.length === 0) return;

            fieldNames.forEach(function (name) {
                const field = form.querySelector(`[name="${name}"]`);
                if (field) setFieldError(field, errors[name]);
            });

            let topList = form.querySelector('.js-error-list');
            if (!topList) {
                topList = document.createElement('ul');
                topList.className = 'error-list js-error-list';
                form.prepend(topList);
            }
            topList.innerHTML = '';
            Object.values(errors).forEach(function (msg) {
                const li = document.createElement('li');
                li.textContent = msg;
                topList.appendChild(li);
            });

            const firstField = form.querySelector(`[name="${fieldNames[0]}"]`);
            if (firstField) firstField.focus();
        }

        /**
         * Remove todas as mensagens de erro (topo e campos) de um formulário.
         */
        function clearErrors(form) {
            form.querySelectorAll('.field-error').forEach(function (el) { el.textContent = ''; });
            form.querySelectorAll('.is-invalid').forEach(function (el) {
                el.classList.remove('is-invalid');
                el.removeAttribute('aria-invalid');
                el.removeAttribute('aria-describedby');
            });
            const topList = form.querySelector('.js-error-list');
            if (topList) topList.innerHTML = '';
        }

        /**
         * Liga a validação em tempo real (blur/input/change) e no submit de um formulário.
         */
        function initFormValidation(form) {
            if (!form || form.dataset.validationBound) return;
            form.dataset.validationBound = 'true';

            const fields = form.querySelectorAll('input[name], textarea[name], select[name]');

            fields.forEach(function (field) {
                if (field.type === 'hidden') return;

                const liveEvent = (field.type === 'file' || field.tagName === 'SELECT') ? 'change' : 'blur';
                field.addEventListener(liveEvent, function () {
                    const error = validateField(field);
                    if (error) {
                        setFieldError(field, error);
                    } else {
                        clearFieldError(field);
                    }
                });

                /* Limpa o erro assim que o usuário corrige o campo digitando */
                if (field.type !== 'file') {
                    field.addEventListener('input', function () {
                        if (!field.classList.contains('is-invalid')) return;
                        const error = validateField(field);
                        if (!error) clearFieldError(field);
                    });
                }

                /* Ao digitar a senha, reavalia a confirmação (se já tiver erro) */
                if (field.name === 'password') {
                    field.addEventListener('input', function () {
                        const confirmField = form.querySelector('[name="password_confirmation"]');
                        if (confirmField && confirmField.classList.contains('is-invalid')) {
                            const error = validateField(confirmField);
                            if (!error) clearFieldError(confirmField);
                        }
                    });
                }
            });

            form.addEventListener('submit', function (e) {
                const errors = validateForm(form);
                if (Object.keys(errors).length > 0) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    showErrors(form, errors);
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('form.js-validate').forEach(initFormValidation);
        });

        /* ---------- Loading feedback on form submit ---------- */
        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (e.defaultPrevented) return; // blocked by client-side validation below
            if (form.hasAttribute('data-no-loading')) return;
            const btn = form.querySelector('button[type="submit"]:not([disabled])');
            if (!btn) return;
            btn.disabled = true;
            const icon = btn.querySelector('i');
            if (icon && !icon.dataset.originalClass) {
                icon.dataset.originalClass = icon.className;
                icon.className = 'fa-solid fa-circle-notch fa-spin-fast';
            }
        });

        /* ---------- Card dropdown menus (dashboard/books) ---------- */
        document.addEventListener('click', function (e) {
            const isMenuBtn = e.target.closest('.card-menu-btn');
            document.querySelectorAll('.card-dropdown.open').forEach(function (dd) {
                if (!isMenuBtn || dd !== isMenuBtn.nextElementSibling) {
                    dd.classList.remove('open');
                }
            });
            if (isMenuBtn) {
                const dropdown = isMenuBtn.nextElementSibling;
                dropdown.classList.toggle('open');
            }
        });

        /* ---------- Delete confirmation modal ---------- */
        function openDeleteModal(formId, title, text) {
            const modal = document.getElementById('deleteModal');
            const confirmBtn = document.getElementById('deleteModalConfirmBtn');
            document.getElementById('deleteModalTitle').textContent = title || 'Confirmar exclusão';
            document.getElementById('deleteModalText').textContent = text || 'Essa ação não pode ser desfeita. Deseja continuar?';
            modal.classList.add('open');
            confirmBtn.onclick = function () {
                document.getElementById(formId).submit();
            };
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('open');
        }
        document.getElementById('deleteModal').addEventListener('click', function (e) {
            if (e.target === this) closeDeleteModal();
        });

        /* ---------- Reusable client-side list search/filter ---------- */
        function initListFilter(inputId, itemSelector, emptyStateId) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const wrap = input.closest('.search-bar-wrap');

            function apply() {
                const term = input.value.trim().toLowerCase();
                if (wrap) wrap.classList.toggle('has-value', term.length > 0);

                const items = document.querySelectorAll(itemSelector);
                let visibleCount = 0;

                items.forEach(function (item) {
                    const haystack = (item.dataset.search || '').toLowerCase();
                    const match = haystack.indexOf(term) !== -1;
                    item.style.display = match ? '' : 'none';
                    if (match) visibleCount++;
                });

                const emptyEl = emptyStateId ? document.getElementById(emptyStateId) : null;
                if (emptyEl) emptyEl.classList.toggle('show', visibleCount === 0);
            }

            input.addEventListener('input', apply);

            const clearBtn = wrap ? wrap.querySelector('.clear-search') : null;
            if (clearBtn) {
                clearBtn.addEventListener('click', function () {
                    input.value = '';
                    apply();
                    input.focus();
                });
            }
        }

        /* ---------- Star rating (interactive input) ---------- */
        function initStarInput(containerId, hiddenInputId, initialValue) {
            const container = document.getElementById(containerId);
            const hiddenInput = document.getElementById(hiddenInputId);
            if (!container || !hiddenInput) return;
            const stars = Array.from(container.querySelectorAll('i'));
            let current = parseFloat(initialValue) || 0;

            function render(value) {
                stars.forEach(function (star, idx) {
                    const starPos = idx + 1;

                    // Always wipe every state class first so no class from a
                    // previous render (e.g. fa-star-half-stroke) can linger.
                    star.classList.remove('filled', 'half', 'fa-solid', 'fa-regular', 'fa-star', 'fa-star-half-stroke');

                    if (value >= starPos) {
                        // Full star
                        star.classList.add('filled', 'fa-solid', 'fa-star');
                    } else if (value >= starPos - 0.5) {
                        // Half star
                        star.classList.add('half', 'fa-solid', 'fa-star-half-stroke');
                    } else {
                        // Empty star
                        star.classList.add('fa-regular', 'fa-star');
                    }
                });
                const label = document.getElementById(containerId + 'Label');
                if (label) label.textContent = value > 0 ? value.toFixed(1) : '0.0';
            }

            stars.forEach(function (star, idx) {
                star.addEventListener('click', function (e) {
                    const rect = star.getBoundingClientRect();
                    const clickX = e.clientX - rect.left;
                    const isHalf = clickX < rect.width / 2;
                    current = idx + (isHalf ? 0.5 : 1);
                    hiddenInput.value = current.toFixed(1);
                    render(current);
                });
            });

            render(current);
        }
    </script>
    @stack('scripts')
</body>
</html>

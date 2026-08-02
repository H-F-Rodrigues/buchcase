<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BuchCase') &mdash; BuchCase</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --color-bg: #ffffff;
            --color-bg-alt: #f4f7fb;
            --color-text: #1a1a2e;
            --color-text-muted: #5c6b7a;
            --color-primary: #1a3a6b;
            --color-primary-light: #2b5a9b;
            --color-gold: #d4af37;
            --color-gold-light: #f5c842;
            --color-border: #e0e6ed;
            --color-card-bg: #ffffff;
            --color-danger: #c0392b;
            --color-danger-light: #e74c3c;
            --shadow: 0 2px 10px rgba(26, 58, 107, 0.08);
            --shadow-lg: 0 8px 30px rgba(26, 58, 107, 0.15);
        }

        body.dark-mode {
            --color-bg: #1e1e2f;
            --color-bg-alt: #262640;
            --color-text: #e8e8f0;
            --color-text-muted: #a0a0bd;
            --color-primary: #6fa0e0;
            --color-primary-light: #8fb8ec;
            --color-gold: #f5c842;
            --color-gold-light: #ffe08a;
            --color-border: #3a3a55;
            --color-card-bg: #2a2a44;
            --color-danger: #ff6b6b;
            --color-danger-light: #ff8787;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            --shadow-lg: 0 8px 30px rgba(0, 0, 0, 0.45);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial, sans-serif;
            background: var(--color-bg-alt);
            color: var(--color-text);
            transition: background 0.25s ease, color 0.25s ease;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a { color: var(--color-primary); text-decoration: none; }
        a:hover { color: var(--color-gold); }

        /* Header */
        .site-header {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-light) 100%);
            color: #fff;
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

        .brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.35rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.5px;
        }
        .brand i { color: var(--color-gold-light); }
        .brand:hover { color: var(--color-gold-light); }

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
            background: var(--color-primary-light);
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
        .theme-toggle:hover { background: var(--color-gold); color: var(--color-primary); }

        /* Main */
        .main-content {
            flex: 1;
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 2rem 1.5rem 3rem;
        }

        .page-title {
            color: var(--color-primary);
            font-size: 1.7rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        body.dark-mode .page-title { color: var(--color-gold-light); }

        /* Cards / panels */
        .panel {
            background: var(--color-card-bg);
            border: 1px solid var(--color-border);
            border-radius: 14px;
            box-shadow: var(--shadow);
            padding: 2rem;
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
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-light) 100%);
            color: #fff;
        }
        .btn-primary:hover { box-shadow: var(--shadow-lg); color: #fff; }
        .btn-gold {
            background: linear-gradient(135deg, var(--color-gold) 0%, var(--color-gold-light) 100%);
            color: var(--color-primary);
        }
        .btn-gold:hover { box-shadow: var(--shadow-lg); }
        .btn-outline {
            background: transparent;
            border: 1.5px solid var(--color-primary);
            color: var(--color-primary);
        }
        body.dark-mode .btn-outline { border-color: var(--color-gold); color: var(--color-gold); }
        .btn-outline:hover { background: var(--color-primary); color: #fff; }
        .btn-danger { background: var(--color-danger); color: #fff; }
        .btn-danger:hover { background: var(--color-danger-light); }
        .btn-block { width: 100%; justify-content: center; }
        .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.85rem; }

        .form-footer-link { text-align: center; margin-top: 1.25rem; font-size: 0.9rem; color: var(--color-text-muted); }

        .error-list {
            list-style: none;
            margin: 0 0 1.1rem;
            padding: 0.75rem 1rem;
            background: rgba(192, 57, 43, 0.08);
            border: 1px solid var(--color-danger);
            border-radius: 8px;
            color: var(--color-danger);
            font-size: 0.85rem;
        }
        .error-list li { margin: 0.15rem 0; }
        .field-error { color: var(--color-danger); font-size: 0.8rem; margin-top: 0.3rem; }

        .alert-success {
            background: rgba(45, 156, 91, 0.1);
            border: 1px solid #2d9c5b;
            color: #218249;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.25rem;
            font-size: 0.9rem;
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
            padding: 1rem 1.5rem; border-bottom: 1px solid var(--color-border);
        }
        .simple-list li:last-child { border-bottom: none; }
        .simple-list li:hover { background: var(--color-bg-alt); }
        .list-user-name { font-weight: 600; }
        .list-user-email { font-size: 0.85rem; color: var(--color-text-muted); }

        .empty-state {
            text-align: center; padding: 3rem 1rem; color: var(--color-text-muted);
        }
        .empty-state i { font-size: 2.5rem; margin-bottom: 0.75rem; display: block; color: var(--color-gold); }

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
        .book-cover-link { display: block; border-radius: 12px 12px 0 0; overflow: hidden; }
        .book-cover {
            width: 100%; aspect-ratio: 2/3; object-fit: cover; display: block;
            background: var(--color-bg-alt);
        }
        .book-cover-placeholder {
            width: 100%; aspect-ratio: 2/3;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-light) 100%);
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
        .book-detail-body h1 { color: var(--color-primary); margin: 0 0 0.3rem; font-size: 1.8rem; }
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
        .stars-display { display: inline-flex; gap: 2px; color: var(--color-gold); font-size: 1.1rem; }
        .stars-input { display: inline-flex; gap: 6px; font-size: 1.7rem; cursor: pointer; }
        .stars-input i { color: var(--color-border); transition: color 0.15s, transform 0.1s; }
        .stars-input i.filled { color: var(--color-gold); }
        .stars-input i.half { color: var(--color-gold); }
        .stars-input i:hover { transform: scale(1.15); }
        .rating-value-label { margin-left: 0.75rem; font-weight: 700; color: var(--color-primary); }
        body.dark-mode .rating-value-label { color: var(--color-gold-light); }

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
            .nav-links { gap: 0.9rem; }
            .main-content { padding: 1.25rem 1rem 2rem; }
            .book-detail { flex-direction: column; }
            .book-detail-cover { flex: none; width: 100%; }
            .book-detail-cover img, .book-detail-cover .book-cover-placeholder { width: 180px; margin: 0 auto; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="site-header">
        <a href="{{ auth()->check() ? '/users/dashboard' : '/login' }}" class="brand">
            <i class="fa-solid fa-book-bookmark"></i> BuchCase
        </a>

        <nav class="nav-links">
            @auth
                <a href="/users/dashboard"><i class="fa-solid fa-gauge"></i> Dashboard</a>
                <a href="/users/books"><i class="fa-solid fa-layer-group"></i> Meus Livros</a>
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
                <a href="/users"><i class="fa-solid fa-users"></i> Usuários</a>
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

            applyTheme(saved === 'dark' ? 'dark' : 'light');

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
                    star.classList.remove('filled', 'half');
                    if (value >= starPos) {
                        star.classList.add('filled');
                        star.classList.remove('fa-regular');
                        star.classList.add('fa-solid');
                    } else if (value >= starPos - 0.5) {
                        star.classList.add('half');
                        star.classList.remove('fa-regular');
                        star.classList.add('fa-solid', 'fa-star-half-stroke');
                    } else {
                        star.classList.remove('fa-solid', 'fa-star-half-stroke');
                        star.classList.add('fa-regular');
                        star.classList.add('fa-star');
                    }
                });
                const label = document.getElementById(containerId + 'Label');
                if (label) label.textContent = value > 0 ? value.toFixed(1) : '0.0';
            }

            stars.forEach(function (star, idx) {
                star.classList.add('fa-star');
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

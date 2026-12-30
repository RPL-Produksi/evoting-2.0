@extends('layouts.auth')
@section('title', $adminLoggedIn ? 'Login Admin' : 'Login Pemilih')

@push('css')
    <style>
        :root {
            --ev-blue-brand: #4e73df;
            --ev-blue-primary: #224abe;
            --ev-blue-hover: #1a3997;
            --ev-blue-active: #152e7a;
            --ev-blue-soft: #dbeafe;
            --ev-dark: #2d3748;
            --ev-dark-deep: #1e293b;
            --ev-text-secondary: #4a5568;
            --ev-border: #718096;
            --ev-surface: #ffffff;
            --ev-ground: #f1f5f9;
            --ev-error-bg: #fef2f2;
            --ev-error-text: #991b1b;
            --ev-error-border: #dc2626;
        }

        body.auth-body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--ev-ground);
            color: var(--ev-dark);
            min-height: 100dvh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(1rem, 3vw, 2rem);
        }

        /* Base interactive cursor affordances (R-39) */
        .auth-shell a[href],
        .auth-shell button:not(:disabled),
        .auth-shell label[for] {
            cursor: pointer;
        }

        .auth-shell button:disabled {
            cursor: not-allowed;
            opacity: 0.72;
        }

        .auth-main {
            width: 100%;
            max-width: 920px;
        }

        .auth-card {
            display: grid;
            grid-template-columns: minmax(0, 0.92fr) minmax(0, 1.08fr);
            background-color: var(--ev-surface);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 18px 40px -16px rgba(30, 41, 59, 0.18);
            border: 1px solid rgba(45, 55, 72, 0.12);
        }

        /* Left panel: institutional identity */
        .auth-brand {
            background-color: var(--ev-blue-primary);
            color: #ffffff;
            padding: clamp(1.75rem, 4vw, 3rem);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 2rem;
            border-top: 5px solid var(--ev-blue-brand);
        }

        .auth-brand.is-admin {
            background-color: var(--ev-dark);
            border-top-color: var(--ev-blue-brand);
        }

        .brand-top {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .brand-emblem {
            display: inline-flex;
            align-items: center;
            gap: 0.875rem;
        }

        .brand-logo-wrap {
            width: 64px;
            height: 64px;
            flex-shrink: 0;
            background-color: #ffffff;
            border-radius: 12px;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-logo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .brand-org {
            font-size: 0.875rem;
            font-weight: 600;
            line-height: 1.35;
            color: #ffffff;
        }

        .brand-org-sub {
            display: block;
            font-size: 0.8125rem;
            font-weight: 400;
            color: var(--ev-blue-soft);
            margin-top: 2px;
        }

        .auth-brand.is-admin .brand-org-sub {
            color: #cbd5e1;
        }

        .brand-headline {
            font-size: clamp(1.5rem, 2.6vw, 1.875rem);
            font-weight: 700;
            line-height: 1.25;
            margin: 0;
            color: #ffffff;
        }

        .brand-version {
            font-size: 0.875rem;
            font-weight: 600;
            vertical-align: super;
            color: var(--ev-blue-soft);
            margin-left: 2px;
        }

        .brand-desc {
            font-size: 0.9375rem;
            line-height: 1.6;
            color: var(--ev-blue-soft);
            margin: 0.625rem 0 0;
        }

        .auth-brand.is-admin .brand-desc {
            color: #cbd5e1;
        }

        .brand-notes {
            list-style: none;
            margin: 0;
            padding: 1.25rem 0 0;
            border-top: 1px solid rgba(255, 255, 255, 0.22);
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .brand-notes li {
            display: flex;
            align-items: flex-start;
            gap: 0.625rem;
            font-size: 0.875rem;
            line-height: 1.5;
            color: #ffffff;
        }

        .brand-notes i {
            margin-top: 3px;
            flex-shrink: 0;
            color: var(--ev-blue-soft);
        }

        /* Right panel: login form */
        .auth-form-panel {
            padding: clamp(1.75rem, 4vw, 3rem);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-form-header {
            margin-bottom: 1.75rem;
        }

        .auth-title {
            font-size: clamp(1.375rem, 2.2vw, 1.625rem);
            font-weight: 700;
            color: var(--ev-dark);
            margin: 0 0 0.375rem;
            line-height: 1.3;
        }

        .auth-subtitle {
            font-size: 0.9375rem;
            color: var(--ev-text-secondary);
            margin: 0;
            line-height: 1.5;
        }

        .auth-alert {
            background-color: var(--ev-error-bg);
            color: var(--ev-error-text);
            border: 1px solid var(--ev-error-border);
            border-radius: 10px;
            padding: 0.875rem 1rem;
            margin-bottom: 1.25rem;
            font-size: 0.875rem;
            line-height: 1.5;
            display: flex;
            align-items: flex-start;
            gap: 0.625rem;
        }

        .auth-alert i {
            margin-top: 3px;
            flex-shrink: 0;
        }

        .auth-alert ul {
            margin: 0;
            padding-left: 1.125rem;
        }

        .auth-field {
            margin-bottom: 1.25rem;
        }

        .auth-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--ev-dark);
            margin-bottom: 0.4375rem;
        }

        .auth-input-wrap {
            position: relative;
        }

        .auth-input {
            width: 100%;
            min-height: 48px;
            padding: 0.75rem 0.9375rem;
            font-size: 0.9375rem;
            font-family: inherit;
            color: var(--ev-dark);
            background-color: #ffffff;
            border: 1.5px solid var(--ev-border);
            border-radius: 10px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .auth-input::placeholder {
            color: var(--ev-text-secondary);
            opacity: 0.85;
        }

        .auth-input:hover {
            border-color: var(--ev-dark);
        }

        .auth-input:focus-visible {
            outline: 3px solid var(--ev-blue-primary);
            outline-offset: 2px;
            border-color: var(--ev-blue-primary);
        }

        .auth-input.has-toggle {
            padding-right: 3.25rem;
        }

        .auth-toggle-pw {
            position: absolute;
            top: 50%;
            right: 4px;
            transform: translateY(-50%);
            width: 44px;
            height: 44px;
            border: 0;
            background: transparent;
            color: var(--ev-text-secondary);
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .auth-toggle-pw:hover {
            background-color: var(--ev-ground);
            color: var(--ev-dark);
        }

        .auth-toggle-pw:active {
            background-color: #e2e8f0;
        }

        .auth-toggle-pw:focus-visible {
            outline: 3px solid var(--ev-blue-primary);
            outline-offset: 1px;
        }

        .auth-submit {
            width: 100%;
            min-height: 48px;
            padding: 0.75rem 1.25rem;
            margin-top: 0.5rem;
            font-size: 0.9375rem;
            font-weight: 600;
            font-family: inherit;
            color: #ffffff;
            background-color: var(--ev-blue-primary);
            border: 1.5px solid var(--ev-blue-primary);
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .auth-submit:hover:not(:disabled) {
            background-color: var(--ev-blue-hover);
            border-color: var(--ev-blue-hover);
        }

        .auth-submit:active:not(:disabled) {
            background-color: var(--ev-blue-active);
            border-color: var(--ev-blue-active);
        }

        .auth-submit:focus-visible {
            outline: 3px solid var(--ev-blue-primary);
            outline-offset: 3px;
        }

        .auth-submit.is-admin {
            background-color: var(--ev-dark);
            border-color: var(--ev-dark);
        }

        .auth-submit.is-admin:hover:not(:disabled) {
            background-color: var(--ev-dark-deep);
            border-color: var(--ev-dark-deep);
        }

        .auth-submit.is-admin:focus-visible {
            outline-color: var(--ev-dark);
        }

        .auth-footer {
            margin-top: 1.75rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
            font-size: 0.8125rem;
            color: var(--ev-text-secondary);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        /* Intermediate tablet / small laptop reflow */
        @media (max-width: 860px) {
            .auth-main {
                max-width: 540px;
            }

            .auth-card {
                grid-template-columns: 1fr;
            }

            .auth-brand {
                padding: 1.5rem;
                gap: 1.25rem;
            }

            .brand-notes {
                padding-top: 1rem;
                gap: 0.5rem;
            }
        }

        /* Phone register */
        @media (max-width: 480px) {
            body.auth-body {
                align-items: flex-start;
                padding: 1rem 0.75rem 2rem;
            }

            .auth-card {
                border-radius: 12px;
            }

            .auth-brand {
                padding: 1.25rem;
            }

            .brand-logo-wrap {
                width: 52px;
                height: 52px;
                padding: 6px;
            }

            .auth-form-panel {
                padding: 1.5rem 1.25rem;
            }

            .brand-notes {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .auth-input,
            .auth-toggle-pw,
            .auth-submit {
                transition: none;
            }
        }
    </style>
@endpush

@section('content')
    <main class="auth-main auth-shell">
        <div class="auth-card">
            <section class="auth-brand {{ $adminLoggedIn ? 'is-admin' : '' }}" aria-label="Identitas Sistem">
                <div class="brand-top">
                    <div class="brand-emblem">
                        <div class="brand-logo-wrap">
                            <img src="{{ asset('assets/img/smkn-2.png') }}"
                                 alt="Logo SMK Negeri 2 Sukabumi"
                                 width="512"
                                 height="512"
                                 fetchpriority="high">
                        </div>
                        <div class="brand-org">
                            SMK Negeri 2 Sukabumi
                            <span class="brand-org-sub">
                                {{ $adminLoggedIn ? 'Portal Administrator' : 'Pemilihan Umum Sekolah' }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <p class="brand-headline">
                            E-Voting<span class="brand-version">2.0</span>
                        </p>
                        <p class="brand-desc">
                            @if ($adminLoggedIn)
                                Kelola data pemilih, kelas, kandidat, dan pantau hasil pemungutan suara secara terpusat.
                            @else
                                Sistem pemungutan suara elektronik resmi untuk siswa, guru, dan civitas SMK Negeri 2 Sukabumi.
                            @endif
                        </p>
                    </div>
                </div>

                <ul class="brand-notes">
                    @if ($adminLoggedIn)
                        <li>
                            <i class="fa-regular fa-shield-check" aria-hidden="true"></i>
                            <span>Akses khusus panitia dan pengelola pemilihan.</span>
                        </li>
                        <li>
                            <i class="fa-regular fa-clock" aria-hidden="true"></i>
                            <span>Pastikan keluar dari akun setelah selesai mengelola data.</span>
                        </li>
                    @else
                        <li>
                            <i class="fa-regular fa-id-card" aria-hidden="true"></i>
                            <span>Masuk memakai username dan password dari panitia.</span>
                        </li>
                        <li>
                            <i class="fa-regular fa-check-to-slot" aria-hidden="true"></i>
                            <span>Setiap akun hanya dapat memilih satu kali per pemilihan.</span>
                        </li>
                    @endif
                </ul>
            </section>

            <section class="auth-form-panel" aria-labelledby="login-heading">
                <div class="auth-form-header">
                    <h1 id="login-heading" class="auth-title">
                        {{ $adminLoggedIn ? 'Masuk Panel Admin' : 'Masuk ke Bilik Suara' }}
                    </h1>
                    <p class="auth-subtitle">
                        {{ $adminLoggedIn ? 'Masukkan akun administrator untuk melanjutkan.' : 'Masukkan username dan password akun pemilih kamu.' }}
                    </p>
                </div>

                @if ($errors->any())
                    <div class="auth-alert" role="alert" aria-live="polite">
                        <i class="fa-regular fa-circle-exclamation" aria-hidden="true"></i>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (Session::has('error'))
                    <div class="auth-alert" role="alert" aria-live="polite">
                        <i class="fa-regular fa-circle-exclamation" aria-hidden="true"></i>
                        <span>{{ Session::get('error') }}</span>
                    </div>
                @endif

                <form action="{{ route('post.login', $adminLoggedIn) }}" method="POST"
                      class="form-with-loading" id="loginForm">
                    @csrf
                    <div class="auth-field">
                        <label for="username" class="auth-label">Username</label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            class="auth-input"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username"
                            autocomplete="username"
                            required
                            autofocus>
                    </div>

                    <div class="auth-field">
                        <label for="password" class="auth-label">Password</label>
                        <div class="auth-input-wrap">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="auth-input has-toggle"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required>
                            <button
                                type="button"
                                class="auth-toggle-pw"
                                id="togglePasswordBtn"
                                aria-label="Tampilkan password"
                                aria-pressed="false">
                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="auth-submit btn-loading {{ $adminLoggedIn ? 'is-admin' : '' }}">
                        <span class="btn-text">{{ $adminLoggedIn ? 'Masuk Panel Admin' : 'Masuk ke Bilik Suara' }}</span>
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        <span class="btn-loading-text d-none">Memproses login...</span>
                    </button>
                </form>

                <footer class="auth-footer">
                    <span>E-Voting 2.0, SMK Negeri 2 Sukabumi</span>
                </footer>
            </section>
        </div>
    </main>
@endsection

@push('js')
    <script>
        (function() {
            const pwInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const loginForm = document.getElementById('loginForm');

            if (pwInput && toggleBtn) {
                toggleBtn.addEventListener('click', function() {
                    const isHidden = pwInput.type === 'password';
                    pwInput.type = isHidden ? 'text' : 'password';
                    toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                    toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');

                    const icon = toggleBtn.querySelector('i');
                    if (icon) {
                        icon.className = isHidden ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
                    }
                });
            }

            if (loginForm) {
                loginForm.addEventListener('submit', function() {
                    const loadingText = loginForm.querySelector('.btn-loading-text');
                    if (loadingText) {
                        loadingText.classList.remove('d-none');
                    }
                });
            }
        })();
    </script>
@endpush

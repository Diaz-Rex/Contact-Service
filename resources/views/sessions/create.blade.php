<x-layout bodyClass="service-login-page">
    <main class="login-layout">
        <section class="login-brand-panel" aria-label="Service Gomeco">
            <a href="{{ route('login') }}" class="login-brand">
                <span class="brand-mark"><i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i></span>
                <span>Service Gomeco</span>
            </a>
            <div class="login-brand-content">
                <div class="login-brand-icon" aria-hidden="true"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                <p>Gomeco Services</p>
                <h2>Service<br>Workspace</h2>
            </div>
            <span class="login-brand-footer">&copy; {{ now()->year }} Gomeco</span>
        </section>

        <section class="login-form-panel" aria-labelledby="signInTitle">
            <div class="login-form-content">
                <h1 id="signInTitle">Sign in</h1>
                <p>Use your Service Gomeco account to continue.</p>

                <form method="POST" action="{{ route('login') }}" class="login-form">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label" for="email">Email address</label>
                        <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email"
                            value="{{ old('email') }}" placeholder="you@example.com" autocomplete="username" required autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-group has-validation">
                            <input class="form-control @error('password') is-invalid @enderror" type="password" id="password"
                                name="password" autocomplete="current-password" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword" aria-label="Show password" aria-controls="password" aria-pressed="false">
                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                            </button>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                        <label class="form-check-label" for="remember">Keep me signed in</label>
                    </div>

                    <button class="btn btn-service w-100" type="submit">Sign in <i class="fa-solid fa-arrow-right ms-2" aria-hidden="true"></i></button>
                </form>
            </div>
        </section>
    </main>

    @push('js')
        <script>
            $(document).ready(function () {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $('#togglePassword').click(function () {
                    const visible = $('#password').attr('type') === 'password';
                    $('#password').attr('type', visible ? 'text' : 'password');
                    $(this).attr('aria-label', visible ? 'Hide password' : 'Show password');
                    $(this).attr('aria-pressed', String(visible));
                    $(this).find('i').toggleClass('fa-eye', !visible).toggleClass('fa-eye-slash', visible);
                });
            });
        </script>
    @endpush
</x-layout>

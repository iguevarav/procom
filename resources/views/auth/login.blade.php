<x-auth-layout title="Iniciar sesión" description="Ingresa tus datos para continuar con tu operación.">
<form method="POST" action="{{ route('login') }}">@csrf
<x-field name="email" label="Correo electrónico" type="email" required autocomplete="username" autofocus placeholder="tu@empresa.com" />
<div class="mb-3"><div class="d-flex justify-content-between align-items-center mb-2"><label class="form-label mb-0" for="password">Contraseña</label><a href="{{ route('password.request') }}" class="small text-decoration-none">¿Olvidaste tu contraseña?</a></div>
<div class="password-field"><input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password" placeholder="Ingresa tu contraseña"><button class="password-toggle" type="button" data-password-toggle="password" aria-pressed="false" aria-label="Mostrar u ocultar contraseña">Mostrar</button></div>@error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
<label class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" @checked(old('remember'))><span class="form-check-label small text-secondary">Recordar en este equipo</span></label>
<x-button type="submit" class="w-100" icon="arrow-right">Entrar a Procom</x-button>
</form>
</x-auth-layout>

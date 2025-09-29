<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livewire App - {{ $title ?? 'Página' }}</title>
    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    @livewireStyles
    <style>
        body { font-family: 'Nunito', sans-serif; background-color: #f8fafc; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .btn { padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-primary { background: #3b82f6; color: white; }
        .btn-secondary { background: #6b7280; color: white; }
        .form-input { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 4px; }
        .error { color: #ef4444; font-size: 14px; }
    </style>
</head>
<body>
    <nav style="background: #1e40af; color: white; padding: 1rem;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between;">
            <h1 style="margin: 0;">Mi Proyecto Livewire</h1>
            <div>
                <a href="/" style="color: white; margin-right: 1rem;">Inicio</a>
                <a href="/user-profile-direct" style="color: white;">Perfil</a>
            </div>
        </div>
    </nav>
    <main class="container">
        {{ $slot }}
    </main>
    @livewireScripts
</body>
</html>
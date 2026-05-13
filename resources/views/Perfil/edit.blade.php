<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil | Azzienda</title>

    <link rel="stylesheet" href="{{ asset('css/editarPerfil.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="app">

    <aside class="sidebar">
        <div>
            <h2 class="logo">Azzienda</h2>
            <nav class="menu">
                <p>🏠 Inicio</p>
                <p>🏢 Empresas</p>
            </nav>
        </div>
        <div class="user">👤</div>
    </aside>

    <main class="main">
        <div class="card">

            <div class="header">
                <div>
                    <h2>Mi perfil</h2>
                    <span>Gestiona tu información personal y preferencias de cuenta</span>
                </div>

            </div>

            <div class="profile-box">
                <div class="avatar"></div>
                <div class="info">
                    <h3>{{ $usuario->name }}</h3>
                    <p>{{ $usuario->email }}</p>
                    <small>
                        Miembro desde: {{ $usuario->created_at->format('d/m/Y') }}
                    </small>
                </div>
            </div>

            @if(session('success'))
                <div class="success-message" style="color: green; margin-bottom: 15px; padding: 10px; background: #e8f5e9; border-radius: 8px;">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error-message" style="color: red; margin-bottom: 15px; padding: 10px; background: #ffebee; border-radius: 8px;">
                    <ul style="margin: 0;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('perfil.update') }}">
                @csrf 
                @method('PUT')

                <div class="section">
                    <h4>Información personal</h4>
                    <div class="grid-3">
                        <div>
                            <label for="name">Nombre</label>
                            <input type="text" 
                                   id="name"
                                   name="name" 
                                   value="{{ old('name', $usuario->name) }}" 
                                   required>
                        </div>

                        <div>
                            <label for="email">Correo electrónico</label>
                            <input type="email" 
                                   id="email"
                                   name="email" 
                                   value="{{ old('email', $usuario->email) }}" 
                                   required>
                        </div>
                    </div>
                </div>

                <div class="section">
                    <h4>Preferencias</h4>
                    <div class="grid-2">
                        <div>
                            <label>Idioma</label>
                            <select name="language">
                                <option value="es" {{ old('language', $usuario->language ?? '') == 'es' ? 'selected' : '' }}>Español</option>
                                <option value="en" {{ old('language', $usuario->language ?? '') == 'en' ? 'selected' : '' }}>English</option>
                            </select>
                        </div>

                        <div>
                            <label>Moneda por defecto</label>
                            <select name="currency">
                                <option value="mxn" {{ old('currency', $usuario->currency ?? 'mxn') == 'mxn' ? 'selected' : '' }}>MXN - Peso mexicano</option>
                                <option value="usd" {{ old('currency', $usuario->currency ?? '') == 'usd' ? 'selected' : '' }}>USD - Dólar americano</option>
                                <option value="eur" {{ old('currency', $usuario->currency ?? '') == 'eur' ? 'selected' : '' }}>EUR - Euro</option>
                            </select>
                        </div>
                    </div>

                    <div class="theme">
                        <span>Tema de la aplicación</span>
                        <button type="button" class="{{ old('theme', $usuario->theme ?? 'light') == 'light' ? 'active' : '' }}" onclick="cambiarTheme('light')">☀ Claro</button>
                        <button type="button" class="{{ old('theme', $usuario->theme ?? '') == 'dark' ? 'active' : '' }}" onclick="cambiarTheme('dark')">🌙 Oscuro</button>
                        <input type="hidden" name="theme" id="themeInput" value="{{ old('theme', $usuario->theme ?? 'light') }}">
                    </div>
                </div>

                <div class="footer">
                    <span>
                        ⚠ Asegúrate de guardar tus cambios antes de salir.
                    </span>
                    <div>
                        <a href="{{ route('perfil.show') }}" class="cancel">
                            Cancelar
                        </a>
                        <button type="submit" class="save">
                            Guardar Cambios
                        </button>
                    </div>
                </div>

            </form>
            
        </div>
    </main>

</div>

<script>
function cambiarTheme(theme) {
    // Actualizar botones visualmente
    const buttons = document.querySelectorAll('.theme button');
    buttons.forEach(btn => {
        btn.classList.remove('active');
    });
    
    const themeInput = document.getElementById('themeInput');
    if (theme === 'light') {
        buttons[0].classList.add('active');
        themeInput.value = 'light';
    } else {
        buttons[1].classList.add('active');
        themeInput.value = 'dark';
    }
    
}
</script>

</body>
</html>
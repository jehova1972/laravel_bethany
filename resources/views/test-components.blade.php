<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba de Componentes Vue + Supabase</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #05050a;
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <div class="vue-app" style="position: relative; min-height: 100vh;">
        <neo-tokyo-grid></neo-tokyo-grid>
        
        <div style="position: relative; z-index: 1; display: flex; flex-direction: column; justify-content: center; align-items: center; min-height: 100vh; padding: 20px;">
            
            <!-- AHORA ESCUCHA @success EN LUGAR DE @submit -->
            <dark-login-form
                @success="console.log('✅ Login exitoso, usuario:', $event)"
                @social-login="console.log('🔗 Social:', $event)"
                @sign-up="console.log('📝 Ir a registro')"
                @forgot-password="console.log('🔑 Recuperar contraseña')"
            ></dark-login-form>

        </div>
    </div>
</body>
</html>
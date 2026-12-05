<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba de Componentes Vue</title>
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
        <div style="position: relative; z-index: 1; display: flex; justify-content: center; align-items: center; min-height: 100vh;">
            <dark-login-form
                @submit="console.log('Login:', $event)"
                @social-login="console.log('Social:', $event)"
            ></dark-login-form>
        </div>
    </div>
</body>
</html>

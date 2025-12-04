<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['authenticated']) && $_SESSION['authenticated']) {
    header('Location: ' . BASE_URL . 'dashboard');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema Provale</title>
    <!-- Importamos iconos para un look más profesional -->
     
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/login.css" rel="stylesheet">
</head>
<body>

    <div class="login-container">
        <!-- Panel Izquierdo: Branding Corporativo -->
        <div class="login-left">
            <div class="logo-container">
                <!-- Imagen Dinámica (PHP) -->
                <img class="logo-login" src="<?= BASE_URL ?>assets/images/logo.png" alt="Logo Municipalidad">
            </div>
            
            <div class="institution-info">
                <h3>Sistema Provale</h3>
                <div class="divider"></div>
                <p>Plataforma Integral del Programa Social Vaso de Leche</p>
            </div>
        </div>

        <!-- Panel Derecho: Formulario -->
        <div class="login-right">
            <div class="login-header">
                <h1 class="login-title">Bienvenido</h1>
                <p class="login-subtitle">Ingrese sus credenciales para acceder al panel.</p>
            </div>

            <form onsubmit="event.preventDefault(); openModal();">
                <!-- Usuario -->
                <div class="form-group">
                    <label>Usuario / Email</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i>
                        <input type="text" placeholder="ej. admin@sistema.com" required>
                    </div>
                </div>

                <!-- Contraseña -->
                <div class="form-group">
                    <label>Contraseña</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <!-- Agregamos clase para CSS especifico del padding -->
                        <input type="password" id="password" class="password-field" placeholder="••••••••" required>
                        <!-- Cambiado a fa-eye-slash por defecto -->
                        <i class="fas fa-eye-slash toggle-password" onclick="togglePassword()"></i>
                    </div>
                </div>

                <a href="#" class="forgot-password">¿Olvidó su contraseña?</a>

                <button type="submit" class="btn-primary">
                    Iniciar Sesión <i class="fas fa-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Modal CUI Modernizado -->
    <div id="modalCUI" class="modalCUI">
        <div class="modal-dialog">
            <div class="modal-header">
                <h4 class="modal-title">Verificación de Seguridad</h4>
                <i class="fas fa-times" style="cursor:pointer;" onclick="closeModal()"></i>
            </div>
            <div class="modal-body">
                <div class="guia-visual">
                    <i class="fas fa-shield-alt"></i>
                    <p>Por favor, ingrese el código único (CUI) enviado a su dispositivo móvil para autorizar el acceso.</p>
                </div>
                
                <div class="form-group cui-input-container">
                    <label style="text-align: center; display: block; margin-bottom: 10px;">Código CUI</label>
                    <input type="text" maxlength="6" placeholder="000-000">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal()">Cancelar</button>
                <button class="btn btn-accent" onclick="closeModal()">Verificar</button>
            </div>
        </div>
    </div>

    <script>
        // Lógica simple para UI
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.querySelector('.toggle-password');
            
            // Si el input es password (oculto), lo cambiamos a texto (visible)
            if (input.type === "password") {
                input.type = "text";
                // Cambiamos el icono a ojo abierto (viendo)
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                // Volvemos a ocultar
                input.type = "password";
                // Cambiamos el icono a ojo tachado (oculto)
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }

        function openModal() {
            const modal = document.getElementById('modalCUI');
            modal.style.display = 'flex'; // Necesario para que el cálculo de opacidad funcione
            setTimeout(() => {
                modal.classList.add('show');
            }, 10);
        }

        function closeModal() {
            const modal = document.getElementById('modalCUI');
            modal.classList.remove('show');
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300); // Esperar a que termine la animación
        }
    </script>
</body>
</html>
Proyecto: Sistema de Autenticación con Sesiones en PHP

Objetivo de la práctica

    Desarrollar una aplicación web básica en PHP que implemente un sistema de autenticación, utilizando sesiones para mantener el estado del usuario y validación mediante un array predefinido de credenciales.

Descripción del funcionamiento

    La aplicación permite:

    Mostrar una página de login donde el usuario introduce nombre y contraseña.

    Validar esas credenciales usando un array en PHP sin base de datos.

    Guardar el usuario válido dentro de $_SESSION.

    Redirigir automáticamente a la pantalla de bienvenida, donde se muestra:

    El nombre del usuario autenticado

    La hora actual

    Restringir acceso a la página de bienvenida si el usuario no está logueado.

    Mostrar una página de error si no tiene permisos.

    Incluir un enlace para cerrar sesión que destruye la sesión del usuario y vuelve al login.

📁 Estructura del proyecto
AEE_ServicioAtenticacionPHP/
│── login.php
│── bienvenida.php
│── permisos.php
└── README.md
└── css
    └── estilos.css

Requisitos técnicos implementados
    Requisito del enunciado	Estado
    Uso de sesiones (session_start, $_SESSION, session_destroy)	✔️ Implementado
    Redirecciones con header()	✔️ Implementado
    Validación con array predefinido	✔️ Implementado
    Control de permisos mediante sesión	✔️ Implementado
    Cierre de sesión desde enlace	✔️ Implementado

Array de usuarios utilizado
    $usuarios = [
        "admin" => "1234",
        "usuario" => "abcd"
    ];

Cómo ejecutar el proyecto

    Instalar un servidor local: XAMPP / WAMP / MAMP / Laragon

    Copiar la carpeta del proyecto dentro de:

    XAMPP → htdocs/

    WAMP → www/

    Iniciar Apache

    Entrar desde navegador:

    http://localhost/AuthPHP/login.php

Estilos visuales

    Se incorpora un archivo estilos.css para mejorar la apariencia visual del formulario y las pantallas.


Sistema de Gestión de Repartos 
Este proyecto es un sistema de gestión financiera y operativa diseñado para administrar pequeños negocios de distribución/reparto. Permite controlar el estado de cuenta de los clientes, la deuda en calle, el stock de envases y realizar un seguimiento del balance mensual real (Ingresos vs. Gastos).

📋 Funcionalidades Principales
Gestión de Usuarios: Acceso protegido por sesión con contraseña encriptada (Hash).

Panel de Control: Resumen visual en tiempo real de clientes, deuda total y stock disponible.

Balance Financiero: Cálculo automático de ingresos por pagos y gastos operativos del mes en curso.

Registro de Gastos: Herramienta para cargar gastos operativos de manera rápida.

Interfaz Responsiva: Diseño enfocado en la usabilidad desde dispositivos móviles (ideal para repartidores).

🛠️ Tecnologías Utilizadas
Backend: PHP (Manejo de sesiones, consultas a base de datos, seguridad).

Base de Datos: MySQL (con soporte para transacciones y gestión de historial).

Frontend: HTML5, CSS3 (diseño propio).

⚙️ Estructura del Sistema
Plaintext
/repartos_v2
├── conexion.php        # Configuración de base de datos
├── login.php           # Autenticación de usuarios
├── panel.php           # Dashboard principal
├── includes/           # Componentes modulares (header, footer, menu)
└── README.md           # Documentación del proyecto
🚀 Cómo Implementar el Proyecto
Requisitos: Servidor web con soporte para PHP 7.x o superior y MySQL.

Base de Datos: Importar el archivo SQL provisto en la carpeta database/ para generar las tablas necesarias.

Configuración: Editar el archivo conexion.php con las credenciales de tu servidor MySQL.

Seguridad: Asegurarse de que los archivos de configuración no sean accesibles públicamente.

📈 Captura del Sistema
🤝 Contribuciones
Este proyecto fue desarrollado como una solución personalizada para la administración de repartos. Actualmente es un proyecto privado, pero cualquier sugerencia de mejora es bienvenida.

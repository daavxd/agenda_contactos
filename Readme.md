# UTPL - Agenda (Agenda Personal de Contactos)

Aplicación web desarrollada en **PHP** y **MySQL** para gestionar contactos personales con autenticación de usuarios, creación, edición, búsqueda, ordenamiento, marcado de favoritos y despliegue en la nube.

## Enlace público del proyecto

* **Aplicación en línea:** http://david.infinityfree.me/
* **Repositorio en GitHub:** `https://github.com/daavxd/agenda_contactos`

## Capturas de pantalla

### Inicio de sesión
### Inicio de sesión

### Inicio de sesión

![Inicio de sesión y credenciales](Capturas/cap%20user%20y%20password.png)

### Panel principal de contactos

![Panel principal de contactos](Capturas/acp%20agenda.png)

### Modificar contacto

![Modificar contacto](Capturas/cap%20editar.png)
```[cite: 6, 7, 8]

* **Inicio de sesión (`login_db.php`):** Pantalla de autenticación `UTPL - Agenda` con campos de correo electrónico y contraseña y acceso al registro.
* **Formulario de acceso completado (`login_db.php`):** Credenciales ingresadas en el formulario de inicio de sesión previo al acceso al panel.
* **Panel principal (`dashboard_db.php`):** Vista de contactos con formulario para agregar nuevos registros, buscador por nombre, correo o ciudad, selector de ordenamiento (`Más recientes`), filtro `Solo Favoritos`, indicador de favorito (estrella e insignia), fecha y hora de registro, y botones `Editar` y `Eliminar`.
* **Modificar contacto (`editar_db.php`):** Formulario de edición de un contacto existente (`Nombre`, `Teléfono`, `Correo`, `Ciudad`), casilla `Marcar como contacto favorito ★` y botones `Guardar Cambios` y `Cancelar`.

## Tecnologías utilizadas

* **Backend:** PHP (`mysqli`, manejo de sesiones para autenticación de usuarios)
* **Base de datos:** MySQL (`usuarios` y `contactos`)
* **Frontend:** HTML5, CSS3
* **Entorno local:** XAMPP (Apache, MySQL / phpMyAdmin)
* **Hosting en producción:** InfinityFree (`david.infinityfree.me`)
* **Control de versiones:** Git y GitHub

## Instalación y ejecución local

1. Clona o descarga este repositorio dentro de la carpeta `htdocs` de **XAMPP** (por ejemplo, en `C:\xampp\htdocs\Agenda_contactos`).
2. Inicia **Apache** y **MySQL** desde el panel de control de XAMPP.
3. Abre **phpMyAdmin** (`http://localhost/phpmyadmin`), crea o selecciona la base de datos `agenda_contactos` e importa el archivo `agenda_db.sql`.
4. Configura `conexion_db.php` con los datos de conexión de tu entorno local.
5. Abre en el navegador `http://localhost/Agenda_contactos/` (o la ruta de tu carpeta en `htdocs`).

## Mejoras implementadas

* **Edición de contactos:** Vista dedicada (`editar_db.php`) para modificar datos del contacto y actualizar su estado de favorito.
* **Búsqueda y filtrado:** Búsqueda por nombre, correo o ciudad y filtro `Solo Favoritos` desde `dashboard_db.php`.
* **Ordenamiento y registro temporal:** Ordenamiento por `Más recientes` y visualización de la fecha y hora de registro (`Registrado`).
* **Marcado de favoritos:** Opción de marcar un contacto como favorito tanto al crearlo como al editarlo.
* **Despliegue en producción:** Migración de la base de datos, ajuste de `conexion_db.php` y publicación del sistema en `david.infinityfree.me`.

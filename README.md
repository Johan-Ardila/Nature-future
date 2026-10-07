#  Nature Future | Plataforma Web de Gestión de Plantas

**Nature Future** es una plataforma web desarrollada como proyecto final para la *Técnica en Programación de Software* en el **SENA**. El sistema está diseñado para la administración centralizada de un catálogo de plantas, permitiendo una interacción fluida entre usuarios y administradores mediante una interfaz moderna y completamente responsiva.

---

##  Características Principales

* **Control de Accesos y Roles (RBAC):** 
  * **Rol Usuario:** Exploración del catálogo, visualización de detalles de plantas y envío de solicitudes por correo.
  * **Rol Administrador:** Panel de control con privilegios de gestión total (Crear, Leer, Actualizar y Eliminar - CRUD) sobre el inventario de plantas y usuarios.
* **Sistema CRUD Completo:** Administración dinámica de registros de plantas, imágenes y descripciones.
* **Autenticación y Perfiles:** Sistema seguro de registro, inicio de sesión y gestión de perfiles de usuario.
* **Formulario de Solicitudes:** Canal integrado para que los usuarios envíen consultas y requerimientos directamente al sistema por correo electrónico.
* **Diseño UI/UX (Liquid Glass):** Interfaz 100% responsiva (*mobile-first*) con una estética moderna basada en efectos visuales *liquid glass*.

---

##  Stack Tecnológico

El proyecto está construido con un enfoque nativo y robusto:
* **Frontend:** HTML5, CSS3 (Diseño responsivo, flexbox/grid y efectos visuales avanzados).
* **Lógica Interactiva:** JavaScript (ES6+).
* **Backend:** PHP (Procesamiento de formularios, sesiones y lógica de negocio).
* **Base de Datos:** MySQL (Estructura relacional para usuarios, roles y catálogo).

---

##  Estructura del Proyecto

```text
Nature-Future/
├── assets/          # Imágenes, iconos y recursos visuales
├── css/             # Hojas de estilo y diseño de interfaz
├── js/              # Scripts de validación e interactividad
├── php/             # Conexión a base de datos y controladores backend
├── database/        # Script SQL de la base de datos MySQL
└── index.php        # Vista principal de la plataforma

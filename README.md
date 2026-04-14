# 📝 InsecureNotes — Aplicación Intencionalmente Insegura

## ⚠️ ADVERTENCIA IMPORTANTE

> **ESTA APLICACIÓN ES INTENCIONALMENTE INSEGURA.**  
> Fue creada exclusivamente con fines educativos para la materia INF781 — Seguridad de Software.  
> **NUNCA** despliegues esta aplicación en un servidor público o de producción.  
> Debe ejecutarse **ÚNICAMENTE** en `localhost`.

---

## 🎯 Propósito Educativo

InsecureNotes es una aplicación web desarrollada en **PHP puro** (sin frameworks) que implementa deliberadamente múltiples vulnerabilidades de seguridad. El objetivo es comprender en profundidad las protecciones que frameworks como Laravel proporcionan automáticamente, al experimentar y documentar qué sucede cuando esas protecciones no existen.

### Vulnerabilidades implementadas:

| # | Vulnerabilidad | Guía Relacionada |
|---|---------------|-----------------|
| 1 | Exposición de información sensible (errores, credenciales) | Guía 1 |
| 2 | XSS (Cross-Site Scripting) e Inyección SQL | Guía 2 |
| 3 | Hashing inseguro de contraseñas (MD5) | Guía 3 |
| 4 | Sesiones inseguras y ausencia de protección CSRF | Guía 4 |

---

## 🛠️ Instalación y Configuración

### Requisitos Previos

- **PHP 8.3+** instalado y disponible en el PATH
- **PostgreSQL** instalado y ejecutándose
- Navegador web moderno

### Paso 1: Crear la Base de Datos

```bash
# Conectarse a PostgreSQL
psql -U postgres

# Crear la base de datos
CREATE DATABASE insecure_notes;

# Conectarse a la nueva base de datos
\c insecure_notes

# Importar el esquema
\i sql/schema.sql

# Verificar las tablas
\dt
```

O en una sola línea:

```bash
psql -U postgres -c "CREATE DATABASE insecure_notes;"
psql -U postgres -d insecure_notes -f sql/schema.sql
```

### Paso 2: Configurar Credenciales

Editar `config.php` y ajustar las credenciales de PostgreSQL si es necesario:

```php
$db_host = 'localhost';
$db_name = 'insecure_notes';
$db_user = 'postgres';
$db_pass = 'mi_password_secreto'; // Cambiar por tu contraseña real
```

> **Nota:** Las credenciales están hardcodeadas intencionalmente como parte de la Vulnerabilidad 1.

### Paso 3: Iniciar el Servidor

```bash
cd insecure-notes
php -S localhost:8000
```

### Paso 4: Acceder a la Aplicación

Abrir en el navegador: [http://localhost:8000](http://localhost:8000)

---

## 📁 Estructura del Proyecto

```
insecure-notes/
├── config.php              # Conexión BD + configuraciones inseguras
├── index.php               # Página principal / redirección
├── registro.php            # Formulario + lógica de registro
├── login.php               # Formulario + lógica de login
├── logout.php              # Destruir sesión
├── perfil.php              # Página de perfil del usuario
├── notas/
│   ├── index.php           # Listar notas del usuario
│   ├── crear.php           # Formulario de creación
│   ├── guardar.php         # Procesar INSERT
│   ├── editar.php          # Formulario de edición
│   ├── actualizar.php      # Procesar UPDATE
│   └── eliminar.php        # Procesar DELETE
├── sql/
│   └── schema.sql          # CREATE TABLE users, notas
├── ataques/
│   └── atacante.html       # Página CSRF del atacante
└── README.md
```

---

## 🧪 Demostraciones de Ataques

### 1. Exposición de Información Sensible
Acceder a una ruta que provoque un error de BD para ver credenciales y rutas del servidor expuestas.

### 2. XSS (Cross-Site Scripting)
Crear una nota con el contenido:
```html
<script>alert('XSS: Cookie = ' + document.cookie)</script>
```

### 3. Inyección SQL
En el campo título de una nota, ingresar:
```sql
'); SELECT email, password FROM users; --
```

### 4. Ataque CSRF
Abrir `ataques/atacante.html` en el mismo navegador donde existe una sesión activa.

### 5. Fijación de Sesión
Enviar URL con PHPSESSID predeterminado:
```
http://localhost:8000/login.php?PHPSESSID=abc123
```

---

## 📚 Materia

**INF781 — Seguridad de Software**  
UATF — Ingeniería Informática

---

> ⛔ **Recordatorio final:** Esta aplicación contiene vulnerabilidades reales y funcionales. Su uso está restringido a entornos de desarrollo local con fines exclusivamente educativos.

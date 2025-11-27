# Prueba técnica - Programador PHP
Tema: **Agendamientos estudiantiles**

Este repositorio contiene una propuesta de solución a la prueba técnica descrita
(enunciado: agendamientos, consultas SQL, consumo de API y uso de Git).

---

## Estructura del proyecto

```text
/src
  logica.php            → Lógica de agendamientos (array, filtro y agrupación)
  api_agendamientos.php → Consumo de API, guardado en BD y front MVC simple
  config.php            → Configuración de conexión a MySQL
  /views
    users_list.php      → Vista para listar y filtrar estudiantes

consultas.sql           → Consultas MySQL solicitadas en la prueba
git_respuestas.txt      → Respuestas a preguntas de Git
analisis_tecnico.md     → Análisis de diagnóstico de rendimiento
README.md               → Este archivo
```

> Nota: En el enunciado se menciona el archivo `api_agendamientos.php` y también `api.php`;
> aquí se usa `api_agendamientos.php` dentro de la carpeta `src` y se documenta en este README.

---

## Requisitos previos

- PHP **8.x** (probado con PHP 8.1+)
- Servidor MySQL (MariaDB también funciona)
- Composer *no es obligatorio* para esta solución (solo PHP nativo y PDO).

---

## Configuración de base de datos

1. Crear una base de datos, por ejemplo:

```sql
CREATE DATABASE agendamientos_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Configurar las credenciales en `src/config.php`:

```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'agendamientos_db');
define('DB_USER', 'root');
define('DB_PASS', '');
```

3. La tabla `agendamientos` se utiliza para el archivo `consultas.sql`.  
   Un ejemplo de estructura podría ser:

```sql
CREATE TABLE agendamientos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  estudiante VARCHAR(100) NOT NULL,
  sede VARCHAR(100) NOT NULL,
  fecha DATE NOT NULL,
  estado VARCHAR(50) NOT NULL
);
```

4. La tabla `users_api` se crea automáticamente desde `api_agendamientos.php`
   si no existe:

```sql
CREATE TABLE IF NOT EXISTS users_api (
    id INT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    city VARCHAR(100) NULL,
    university VARCHAR(150) NULL
);
```

---

## Cómo ejecutar el proyecto

Puedes usar el servidor embebido de PHP.

### 1. Levantar servidor

Desde la raíz del proyecto:

```bash
php -S localhost:8000
```

PHP servirá los archivos de la carpeta actual.

### 2. Probar la lógica de agendamientos

Navegar a:

```
http://localhost:8000/src/logica.php
```

Deberías ver un JSON con los agendamientos **pendientes**, agrupados por **sede**.

### 3. Probar el consumo de API y front MVC

Navegar a:

```
http://localhost:8000/src/api_agendamientos.php
```

El flujo será:

1. Conexión a MySQL mediante `config.php`.
2. Consumo de la API `https://dummyjson.com/users`.
3. Creación (si no existe) de la tabla `users_api`.
4. Inserción/actualización de los usuarios en base de datos.
5. Render de la vista `views/users_list.php` con la lista de estudiantes.

En la parte superior de la vista hay un campo de búsqueda que permite
filtrar por nombre, apellido, email o ciudad.

---

## Decisiones técnicas principales

- **PDO** para la conexión a MySQL: facilita el manejo de errores y prepared statements.
- **Agrupación en PHP nativo** para la lógica de agendamientos, usando `array_filter` y un bucle.
- **Pequeño patrón MVC**:
  - `api_agendamientos.php` actúa como **controlador**.
  - `users_list.php` actúa como **vista**.
  - La lógica de acceso a datos se hace a través de funciones simples (`getUsers`, `fetchAndStoreUsers`).
- La tabla `users_api` se crea automáticamente para facilitar la prueba en diferentes entornos.

---

## Comandos Git utilizados (ejemplos)

Algunos comandos que se podrían usar en este proyecto:

```bash
# Crear una nueva rama
git checkout -b feature/mejora-agendamientos

# Agregar cambios
git add .

# Commit con mensaje descriptivo
git commit -m "Implementa lógica de agendamientos y consumo de API"

# Subir rama al remoto
git push origin feature/mejora-agendamientos
```

---

## Versión de PHP usada

- Desarrollado y probado pensando en **PHP 8.1+**  
  (se pueden ajustar detalles menores para versiones 7.4 si fuera necesario).

## Autores
@Andrés Felipe Peña Castro

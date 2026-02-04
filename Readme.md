# Sistema de Gestión Académica (SGA)

Sistema completo de gestión de notas y matrículas desarrollado en PHP con **arquitectura por capas** y manejo de excepciones.

## Características Principales

* Arquitectura por capas (Entidades, Datos, Negocio, Presentación)
* CRUD completo para: Estudiantes, Cursos, Matrículas, Notas
* Sistema de gestión de errores y excepciones controladas
* Dashboard y tablas interactivas con filtrado y edición en línea
* Interfaz responsive con TailwindCSS

---

## Requisitos Previos

* XAMPP (PHP 7.4+ y MySQL 8.0+)
* Navegador web moderno (Chrome, Edge, Firefox)
* Visual Studio Code (recomendado)

---

## Instalación Paso a Paso

### 1. Instalar XAMPP

1. Descargar XAMPP: [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Instalar y ejecutar Apache y MySQL

### 2. Clonar o copiar el proyecto

```bash

# Copiar la carpeta completa del proyecto a:

C:\xampp\htdocs\Backend
```

### 3. Crear la Base de Datos

#### Opción A: phpMyAdmin

1. Abre: `http://localhost/phpmyadmin`
2. Crea la base de datos: `db_gestion_academica`
3. Importa el archivo SQL: `Scripts/db_gestion_academica.sql`

#### Opción B: MySQL Command Line

```sql
CREATE DATABASE db_gestion_academica;
USE db_gestion_academica;
SOURCE /ruta/completa/scripts/db_gestion_academica.sql;
```

### 4. Configurar conexión a la base de datos

Editar: `CapaDatos/Conexion.php`

```php
private $host = 'localhost';
private $dbname = 'db_gestion_academica';
private $username = 'root';
private $password = '';
private $port = '3306';
```



## Estructura del Proyecto

```
SGA/
├── CapaDatos/           # DAO: Acceso a la base de datos
├── CapaEntidades/       # Modelos de datos (Nota, Curso, Estudiante)
├── CapaNegocio/         # Lógica de negocio
├── CapaPresentacion/    # HTML, JS, CSS, APIs
│   ├── api/             # Endpoints REST (nota.php, matricula.php, estudiante.php)
│   ├── js/              # JavaScript (nota.js, matricula.js)
│   └── css/             # Estilos
├── scripts/             # Scripts SQL
├── DOCUMENTACION.md     # Guía del proyecto(Falta por docuementar)
└── README.md
```

---

## Módulos del Sistema

1. **Dashboard**: Estadísticas de notas y matrículas
2. **Estudiantes**: CRUD de estudiantes
3. **Cursos**: CRUD de cursos y asignaturas
4. **Matrículas**: Gestión de matrícula por estudiante y curso
5. **Notas**: Registro, edición y eliminación de notas
6. **API REST**: Endpoints para consumo por el frontend
7. **Entre otros...**
---

## Sistema de Excepciones Personalizado

El proyecto implementa **excepciones para operaciones críticas**, por ejemplo:

* **Registro duplicado** → cuando se intenta registrar una nota ya existente para una matrícula
* **Entidad no encontrada** → al editar o eliminar un registro inexistente
* **Error de conexión a base de datos** → captura errores PDO y los muestra en JSON

**Ejemplo de uso en PHP:**

```php
try {
$res = $notaNegocio->crear($matricula_id, $nota, $observacion);
if (!$res) throw new Exception("No se pudo crear la nota");
} catch (Exception $e) {
echo json_encode(['success'=>false, 'error'=>$e->getMessage()]);
}
```

---

## Consumo del Backend en Frontend

* **API de notas:** `api/nota.php`
* **API de matrículas:** `api/matricula.php`
* **API de estudiantes:** `api/estudiante.php`

Los endpoints aceptan:

* `GET` → listar registros
* `POST` → crear nuevo registro
* `PUT` → actualizar registro existente
* `DELETE` → eliminar registro

---

## Interfaz de Usuario

* Formulario para **crear o editar nota**
* Tabla interactiva con botones de **Editar** y **Eliminar**
* Select dinámico para **matrículas**, cargado desde el backend
* Notificación de errores y éxito mediante `alert()`



---

## Tecnologías Utilizadas

* PHP 7.4+
* MySQL 8.0+
* JavaScript (Vanilla)
* HTML5, CSS3, TailwindCSS
* PDO para acceso seguro a base de datos
* Arquitectura por capas y MVC

---

## Autor

Proyecto académico desarrollado por **Julio Coloma**

* Gestión de notas y matrículas
* Arquitectura por capas
* Manejo de excepciones personalizadas
* CRUD completo y consumo vía API

---

Si quieres, Julio, puedo hacer otra versión **con screenshots, diagramas de flujo y ejemplos de API** lista para entregar como **documentación final** para tu proyecto, exactamente como el README del CRM que me enviaste.

¿Quieres que haga eso también?

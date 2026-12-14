# 🎵 CAM System

Sistema integral de gestión para academias de música desarrollado en **PHP** siguiendo el patrón **MVC**.

Creado para administrar completamente la **Escuela CAM**, integrando la administración interna con un sitio web público completamente dinámico.

---

# 🚀 Funcionalidades

## 👨‍🎓 Gestión Académica

- CRUD de alumnos
- CRUD de apoderados
- CRUD de profesores
- CRUD de personal administrativo
- CRUD de especialidades
- CRUD de salas
- CRUD de precios
- Gestión de clases
- Asignación de alumnos a clases
- Calendario semanal de clases
- Agenda por salas

---

## 💰 Gestión Financiera

- Generación automática de cuentas mensuales
- Pagos parciales y totales
- Control de matrícula
- Descuentos personalizados
- Historial de pagos
- Estado de cuenta por alumno
- Control de morosos
- Enlaces de cobranza mediante WhatsApp

---

## 📄 Documentos PDF

Generación automática de:

- Estado de cuenta
- Contrato del alumno
- Recibo de pago

Todos utilizando el logo institucional.

---

## 👥 Gestión de Personal

Administración de:

- Profesores
- Secretarias
- Marketing
- Personal administrativo

Incluye información laboral como:

- Tipo de contrato
- AFP
- Salud
- Seguro cesantía
- Sueldo líquido
- Movilización
- Colación

Preparado para:

- Remuneraciones
- Liquidaciones
- Nómina

---

# 🌐 Sitio Web Público

El sistema incorpora un sitio web conectado directamente con la base de datos.

Actualmente posee:

- Página Inicio
- Nosotros
- Cursos
- Contacto
- Noticias
- Eventos

Todo administrable desde el panel interno.

---

## 🎼 Cursos Públicos

Administrador completo de cursos publicados.

Cada curso puede configurar:

- Especialidad
- Individual o grupal
- Frecuencia semanal
- Precio
- Matrícula gratis
- Imagen
- Promoción
- Orden
- Estado

El inicio muestra únicamente los cursos marcados como promoción.

La página Cursos muestra todos los cursos activos.

---

# 🎭 Eventos Públicos

Sistema completo de eventos.

Cada evento posee:

- Código
- Título
- Subtítulo
- Descripción
- Galería
- Portada
- Mostrar en Inicio
- Orden

---

## 📷 Gestor Multimedia

El sistema incorpora un gestor de imágenes para eventos.

Características:

- Subida múltiple de fotografías
- Conversión automática a WebP
- Generación automática de miniaturas
- Portada del evento
- Eliminación de imágenes
- Lightbox para vista previa
- Galería pública responsive

Las imágenes se almacenan automáticamente en:

```
public/img/evento/
    grande/
    thumb/
```

---

# 📰 Noticias

Las noticias y presentaciones pueden enlazarse a eventos.

Ejemplo:

- Primera Muestra Musical 2026
- Gala CAM 2025

Cada noticia puede mostrar una galería completa de fotografías.

---

# 🔎 Búsquedas

El sistema incorpora filtros para facilitar el trabajo cuando existen cientos de registros.

Actualmente disponible en:

- Alumnos

Próximamente:

- Profesores
- Personal
- Clases
- Pagos
- Apoderados

---

# 📅 Calendario

Vista semanal con:

- Horarios
- Salas
- Profesores
- Clases individuales
- Clases grupales

Preparado para:

- Recuperaciones
- Suspensiones
- Colores por tipo de clase

---

# 🛠 Tecnologías

## Backend

- PHP 8
- PDO
- MVC

## Base de datos

- MySQL

## Frontend

- HTML5
- CSS3
- JavaScript

## Librerías

- Dompdf
- GD (miniaturas WebP)

---

# 📂 Arquitectura

```
app/
│
├── controllers/
├── helpers/
├── models/
├── views/
│
config/
public/
sql/
```

---

# 📁 Estructura pública

```
public/

index.php
nosotros.php
cursos_publicos.php
contacto.php
evento.php

img/

banner.jpg
logo_cam.jpg

muestra2026/
    grande/
    thumb/

gala2025/
    grande/
    thumb/
```

---

# 🔐 Variables de entorno

```
DB_HOST=
DB_NAME=
DB_USER=
DB_PASSWORD=
DB_CHARSET=utf8mb4
```

---

# 🚀 Instalación

```bash
git clone https://github.com/JezielLeyton/camsysterm.git

cd camsysterm

composer install

cp .env.example .env
```

Completa en `.env` los datos de conexión a MySQL (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` y `DB_CHARSET`). Usa `utf8mb4` como charset.

La aplicación requiere PHP 8, Composer, MySQL 8 y extensiones PHP para PDO MySQL, Dompdf y procesamiento de imágenes (GD o Imagick).

## Estado del esquema de base de datos

El archivo disponible es `sql/estructura_academia_musica.sql`. Es un volcado parcial y no contiene todas las tablas requeridas por los módulos actuales, por lo que no permite instalar el sistema completo desde cero. El esquema debe completarse y validarse antes de poder documentar una instalación local reproducible.

El volcado contiene instrucciones `DROP TABLE IF EXISTS`. No lo importes sobre una base con datos que quieras conservar; úsalo únicamente en una base de pruebas desechable.

## Scripts SQL

`sql/reset_finanzas_produccion.sql` se conserva en el repositorio. **Es un script destructivo:** elimina datos de cuentas, pagos, gastos, cierres y otros movimientos financieros, y reinicia saldos. No forma parte de la instalación y no debe ejecutarse como migración ni contra una base con datos que deban conservarse.

---

# 📈 Estado actual

## Administración

- ✅ Alumnos
- ✅ Apoderados
- ✅ Profesores
- ✅ Personal
- ✅ Especialidades
- ✅ Salas
- ✅ Clases
- ✅ Calendario
- ✅ Agenda de salas
- ✅ Pagos
- ✅ Cuentas
- ✅ Morosos
- ✅ PDF
- ✅ WhatsApp

## Sitio Público

- ✅ Inicio dinámico
- ✅ Cursos dinámicos
- ✅ Eventos dinámicos
- ✅ Noticias
- ✅ Nosotros
- ✅ Contacto
- ✅ Galerías
- ✅ Lightbox
- ✅ Miniaturas automáticas
- ✅ Portadas
- ✅ Conversión WebP

---

# 🚧 En desarrollo

- ⏳ Remuneraciones
- ⏳ Liquidaciones
- ⏳ Dashboard financiero
- ⏳ Estadísticas
- ⏳ Reportes
- ⏳ Asistencia
- ⏳ Portal de profesores
- ⏳ Portal de apoderados
- ⏳ Multimedia unificada
- ⏳ Reserva online de clases

---

# 🎯 Objetivo

Reemplazar completamente el uso de planillas Excel y procesos manuales mediante un sistema web moderno especializado para academias de música.

El proyecto busca integrar en una sola plataforma la gestión académica, administrativa, financiera y la presencia pública de la Escuela CAM.

---

# 👨‍💻 Autor

**Jeziel Leyton**

Analista de Sistemas

[Repositorio en GitHub](https://github.com/JezielLeyton/camsysterm)

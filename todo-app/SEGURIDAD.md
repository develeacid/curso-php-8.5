# Checklist de Seguridad — Todo App

Marca cada protección conforme la implementes en el proyecto.
Esta lista cubre las vulnerabilidades más comunes (OWASP Top 10).

---

## SQL Injection
- [x] Todas las queries usan prepared statements (`prepare()` + `execute()`)
- [x] Nunca se concatenan variables directamente en el SQL
- [x] Los ids se castean a `(int)` antes de usarlos

## Cross-Site Scripting (XSS)
- [x] `htmlspecialchars()` aplicado a todos los datos del usuario antes de mostrarlos
- [x] Se usa `ENT_QUOTES` y `UTF-8` en htmlspecialchars
- [x] Función `sanitize()` centralizada para no olvidar sanitizar

## Cross-Site Request Forgery (CSRF)
- [x] Token CSRF en todos los formularios POST
- [x] Verificación del token en el servidor antes de procesar datos
- [x] Token generado con `random_bytes()` (criptográficamente seguro)
- [x] Comparación con `hash_equals()` (seguro contra timing attacks)

## Validación de datos
- [x] Validación del lado del servidor (no solo HTML/JS)
- [x] `trim()` aplicado a todos los inputs
- [x] Longitud máxima validada (255 caracteres para títulos)
- [x] Campos obligatorios verificados en el servidor

## Autenticación (Fase 5)
- [x] `password_hash()` para almacenar contraseñas
- [x] `password_verify()` para verificar contraseñas
- [x] Sesiones para mantener al usuario logueado
- [x] Rutas protegidas (solo usuarios autenticados)
- [x] Tareas filtradas por user_id (cada usuario ve solo las suyas)
- [x] findById verifica ownership (defense in depth)
- [x] Mensaje genérico en login fallido (no revela si el email existe)

## Buenas prácticas generales
- [x] Archivos sensibles fuera de `public/` (config, modelos, controladores)
- [x] Errores PDO configurados como excepciones (`ERRMODE_EXCEPTION`)
- [x] `exit` después de cada `header('Location: ...')`
- [x] Acciones que modifican datos solo aceptan POST (nunca GET)

---

**Nota:** Esta checklist es para fines educativos. En producción, considera
también: HTTPS, headers de seguridad (CSP, X-Frame-Options), rate limiting,
logs de seguridad, y auditorías periódicas.

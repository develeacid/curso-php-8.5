# CLAUDE.md — Curso PHP 8.5: Todo App

## Contexto del Proyecto

Tutorial progresivo de PHP puro construyendo una aplicación de gestión de tareas (Todo App).
Cada commit introduce un concepto nuevo. El alumno parte de un template HTML/CSS/JS ya proporcionado
y va añadiendo PHP progresivamente.

## Stack Tecnológico

- **Backend:** PHP 8.5 puro (sin frameworks)
- **Base de datos:** MySQL con PDO
- **Frontend:** HTML semántico, CSS (variables, flexbox/grid), JS vanilla
- **Patrón:** MVC manual (sin ORM, sin composer en fases iniciales)

## Estructura Final del Proyecto

```
todo-app/
├── app/
│   ├── controllers/
│   │   ├── AuthController.php
│   │   └── TaskController.php
│   ├── models/
│   │   ├── Database.php
│   │   ├── Task.php
│   │   └── User.php
│   └── views/
│       ├── layouts/main.php
│       ├── auth/login.php
│       ├── auth/register.php
│       └── tasks/
│           ├── index.php
│           ├── create.php
│           └── edit.php
├── config/
│   ├── app.php
│   └── database.php
├── database/
│   └── schema.sql
├── public/
│   ├── index.php
│   ├── css/style.css
│   └── js/app.js
└── README.md
```

## Convenciones de Código

- **PHP:** PSR-12, clases en PascalCase, métodos en camelCase
- **Archivos de vista:** snake_case (ej. `create_task.php`)
- **Indentación:** 4 espacios
- **Strings:** comillas simples para PHP, dobles solo cuando se interpola
- **HTML en vistas:** usar sintaxis alternativa PHP (`<?php if(): ?>...<?php endif; ?>`)
- **Nunca** mezclar lógica pesada en las vistas — eso va en controladores/modelos

## Seguridad (siempre aplicar)

- Prepared statements con PDO para todas las queries (prevenir SQL injection)
- `htmlspecialchars()` al renderizar datos de usuario
- `password_hash()` / `password_verify()` para contraseñas
- Tokens CSRF en todos los formularios POST
- `filter_input()` y `trim()` para sanitizar inputs

## Fases del Tutorial

1. **Fase 1 (commits 1–5):** Fundamentos PHP — variables, estructuras de control, funciones, includes
2. **Fase 2 (commits 6–8):** Patrón MVC — controladores, vistas, modelos con datos estáticos
3. **Fase 3 (commits 9–11):** Base de datos — PDO, SELECT, INSERT, UPDATE, DELETE
4. **Fase 4 (commits 12–14):** Formularios — $\_POST, validación, CSRF, filtros
5. **Fase 5 (commits 15–18):** Autenticación — registro, login, sesiones, rutas protegidas

## Notas Pedagógicas

- Cada commit debe ser atómico: un concepto = un commit
- Los mensajes de commit deben describir el concepto aprendido, no solo el cambio
- El alumno puede usar `git log --oneline` para ver la progresión completa
- Priorizar claridad sobre optimización en las primeras fases
- No introducir conceptos avanzados antes de que el alumno entienda los básicos

## Comandos Útiles

```bash
# Ver progresión de commits
git log --oneline

# Volver a un commit específico para revisar
git checkout <hash>

# Iniciar servidor PHP local
php -S localhost:8000 -t public/
```

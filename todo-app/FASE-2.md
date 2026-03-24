# Fase 2 — Patrón MVC

## Objetivos

- Entender el patrón Modelo-Vista-Controlador (MVC)
- Separar la lógica de negocio de la presentación
- Introducir clases y objetos en PHP (POO básica)
- Organizar el proyecto en una estructura profesional

## Prerrequisitos

- Fase 1 completada (PHP instalado y funcionando)
- Conceptos de Fase 1 dominados: variables, estructuras de control, funciones, includes

---

## Conceptos Clave

### ¿Qué es MVC?

MVC divide la aplicación en tres responsabilidades:

| Capa | Responsabilidad | Archivo en nuestro proyecto |
|------|----------------|-----------------------------|
| **Modelo** | Datos y lógica de negocio | `app/models/Task.php` |
| **Vista** | Generar el HTML | `app/views/tasks/index.php` |
| **Controlador** | Orquestar modelo y vista | `app/controllers/TaskController.php` |

### Flujo de una petición

```
Navegador → public/index.php → Controlador → Modelo → Controlador → Vista → Navegador
                                  (pide datos)  (devuelve)  (pasa a vista)  (HTML)
```

### Clases y Objetos (POO)

```php
// Definir una clase (el molde)
class Task {
    private array $tasks = [];         // Propiedad privada

    public function __construct() {}   // Constructor (se ejecuta con "new")

    public function getAll(): array {} // Método público
}

// Crear un objeto (una instancia del molde)
$taskModel = new Task();

// Usar el objeto
$tasks = $taskModel->getAll();
```

**Palabras clave:**
- `class`: define un molde
- `new`: crea un objeto a partir del molde
- `$this`: referencia al objeto actual (dentro de la clase)
- `->`: accede a propiedades y métodos de un objeto
- `public`: accesible desde cualquier lugar
- `private`: solo accesible desde dentro de la clase
- `__construct()`: se ejecuta automáticamente al crear el objeto

---

## Estructura del Proyecto

```
todo-app/
├── app/
│   ├── controllers/
│   │   └── TaskController.php    ← Controlador
│   ├── models/
│   │   └── Task.php              ← Modelo (clase)
│   └── views/
│       └── tasks/
│           └── index.php         ← Vista
├── includes/
│   └── config.php                ← Configuración
├── public/
│   ├── index.php                 ← Front Controller
│   ├── css/style.css
│   └── js/app.js
├── FASE-1.md
└── FASE-2.md
```

---

## Commits de esta fase

| Commit | Concepto |
|--------|----------|
| 6 | Front Controller — `public/index.php` como punto de entrada único |
| 7 | Controladores y Vistas — separar lógica de presentación |
| 8 | Modelos — clase `Task` con datos estáticos y métodos |

---

## Verificar que funciona

```bash
cd todo-app
php -S localhost:8000 -t public/
```

Abre **http://localhost:8000** — deberías ver la misma Todo App, pero ahora con arquitectura MVC.

---

## Resultado esperado

La página se ve exactamente igual que antes. La diferencia es interna:
- El código está organizado en capas (M, V, C)
- Cada archivo tiene una responsabilidad clara
- Añadir nuevas funcionalidades será más fácil y ordenado

---

**Anterior:** [Fase 1 — Preparación del Entorno](FASE-1.md)
**Siguiente:** Fase 3 — Base de Datos *(próximamente)*

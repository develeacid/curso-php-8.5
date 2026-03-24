# Fase 1 — Preparación del Entorno

## Objetivos

- Instalar PHP 8.5, MySQL y Git en tu sistema operativo
- Verificar que cada herramienta funciona correctamente
- Levantar un servidor local y ver el template del proyecto en el navegador

## Prerrequisitos

- Un editor de código (recomendado: [VS Code](https://code.visualstudio.com/))
- Acceso a la terminal de tu sistema operativo
- Conexión a internet para descargar las herramientas

---

## 1. Instalar PHP 8.5

### Windows

```bash
# Opción A: Usando Chocolatey (recomendado)
choco install php --version=8.5

# Opción B: Descarga manual
# 1. Ir a https://windows.php.net/download/
# 2. Descargar "VS17 x64 Thread Safe" (.zip)
# 3. Extraer en C:\php
# 4. Agregar C:\php al PATH del sistema:
#    - Buscar "Variables de entorno" en el menú inicio
#    - Editar la variable PATH → Agregar: C:\php
# 5. Reiniciar la terminal
```

### macOS

```bash
# Usando Homebrew (recomendado)
brew install php@8.5

# Si no tienes Homebrew, instálalo primero:
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
```

### Linux (Ubuntu/Debian)

```bash
sudo apt update
sudo apt install software-properties-common
sudo add-apt-repository ppa:ondrej/php
sudo apt update
sudo apt install php8.5 php8.5-mysql php8.5-mbstring
```

### Linux (Fedora)

```bash
sudo dnf install php php-mysqlnd php-mbstring
```

### Verificar instalación

```bash
php -v
```

**Resultado esperado:**

```
PHP 8.5.x (cli) (built: ...)
```

---

## 2. Instalar MySQL

### Windows

```bash
# Usando Chocolatey (ejecutar como Administrador)
choco install mysql -y

# Después de instalar, registrar e iniciar el servicio (como Administrador):
"C:\tools\mysql\current\bin\mysqld" --install
net start mysql
```

### macOS

```bash
brew install mysql
brew services start mysql
```

### Linux (Ubuntu/Debian)

```bash
sudo apt install mysql-server
sudo systemctl start mysql
sudo systemctl enable mysql
```

### Linux (Fedora)

```bash
sudo dnf install mysql-server
sudo systemctl start mysqld
sudo systemctl enable mysqld
```

### Verificar instalación

```bash
mysql --version
```

**Resultado esperado:**

```
mysql  Ver 9.x.x for ... (MySQL Community Server - GPL)
```

### Comprobar conexión

```bash
mysql -u root -e "SELECT 'Conexión exitosa!' AS resultado"
```

**Resultado esperado:**

```
+---------------------+
| resultado           |
+---------------------+
| Conexión exitosa!   |
+---------------------+
```

Si ves la tabla, MySQL está funcionando correctamente.

---

## 3. Instalar Git

### Windows

```bash
# Opción A: Usando Chocolatey
choco install git

# Opción B: Descarga manual
# 1. Ir a https://git-scm.com/download/win
# 2. Descargar e instalar (usar opciones por defecto)
```

### macOS

```bash
# Git viene preinstalado en macOS. Si no lo tienes:
brew install git
```

### Linux (Ubuntu/Debian)

```bash
sudo apt install git
```

### Linux (Fedora)

```bash
sudo dnf install git
```

### Verificar instalación

```bash
git --version
```

**Resultado esperado:**

```
git version 2.x.x
```

---

## 4. Verificación completa del entorno

Ejecuta estos tres comandos y confirma que todos devuelven una versión:

```bash
php -v
mysql --version
git --version
```

### Verificar extensiones PHP necesarias

```bash
php -m | grep -i pdo
```

**Resultado esperado** (deben aparecer al menos estas dos):

```
PDO
pdo_mysql
```

Si `pdo_mysql` no aparece:

- **Windows:** Buscar el archivo `php.ini` (ejecuta `php -i | findstr "Loaded Configuration"` para encontrarlo). Abrir el archivo y buscar la línea `;extension=pdo_mysql`. Quitar el `;` del inicio para que quede `extension=pdo_mysql`. Guardar y verificar de nuevo con `php -m | grep -i pdo`.
- **macOS:** `brew install php@8.5` ya lo incluye
- **Linux:** `sudo apt install php8.5-mysql` (Ubuntu) o `sudo dnf install php-mysqlnd` (Fedora)

---

## 5. Levantar el servidor local

Desde la raíz del proyecto, ejecuta:

```bash
php -S localhost:8000
```

Abre tu navegador en **http://localhost:8000** y deberías ver la Todo App con las 5 tareas de ejemplo.

### Resultado esperado

La página muestra:
- Un encabezado con "Todo App"
- Estadísticas: 5 Total, 2 Completadas, 3 Pendientes
- Un formulario para agregar tareas
- Una lista con 5 tareas de ejemplo (2 completadas, 3 pendientes)

---

## Resumen de comandos

| Herramienta | Instalación (Windows)       | Instalación (macOS)   | Instalación (Linux)          | Verificar          |
|-------------|-----------------------------|-----------------------|------------------------------|--------------------|
| PHP 8.5     | `choco install php`         | `brew install php@8.5`| `sudo apt install php8.5`   | `php -v`           |
| MySQL       | `choco install mysql`       | `brew install mysql`  | `sudo apt install mysql-server` | `mysql --version`|
| Git         | `choco install git`         | `brew install git`    | `sudo apt install git`      | `git --version`    |

---

## Troubleshooting

### "php" no se reconoce como comando (Windows)

PHP no está en el PATH. Agrega la ruta de instalación (ej. `C:\php`) a las variables de entorno del sistema.

### Error "Access denied" en MySQL

Verifica usuario y contraseña:

```bash
mysql -u root -p
```

Si olvidaste la contraseña de root, busca "MySQL reset root password" para tu sistema operativo.

### El servidor PHP no muestra la página

- Asegúrate de ejecutar el comando desde la carpeta `todo-app/`
- Verifica que el puerto 8000 no esté en uso: `php -S localhost:8080` como alternativa

---

**Siguiente fase:** [Fase 2 — Patrón MVC](FASE-2.md) *(próximamente)*

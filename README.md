# OmegaZone Roleplay — Panel de Usuario (2026)

Panel de control SAMP RP en español hecho con **Laravel 11 + Blade + TailwindCSS 3 + Alpine.js 3 + Lucide**.
Calca el minimalismo de **FenixZone Roleplay** sobre un tema dark 2026, preservando la **estructura completa de OmegaZone** (13 sub-tabs, torneos LV/LS/SF/Maratón, top bandas, identidad OZ).

> Entrega 1: panel funcional con login + register + vista `/cuenta` completa + 26 sub-páginas como stubs navegables ("Próximamente").

---

## Requisitos

| Tool | Mínimo | Probado con |
|---|---|---|
| PHP | 8.2 | 8.5.6 |
| Composer | 2.x | 2.9.7 |
| Node.js | 18+ | 25.9.0 |
| npm | 9+ | 11.12.1 |
| Base de datos | SQLite (default) o MySQL/MariaDB | SQLite 3.x |

Extensiones PHP necesarias: `pdo_sqlite` (default) o `pdo_mysql`, más las estándar de Laravel (`mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `bcmath`, `fileinfo`, `json`, `pdo`).

---

## Setup local (≈ 1 minuto)

```bash
# 1. Clonar / entrar al proyecto
cd /home/<usuario>/CascadeProjects/omegazone-panel

# 2. Dependencias
composer install
npm install

# 3. Configuración
cp .env.example .env
php artisan key:generate

# 4. Crear archivo SQLite y poblar la base
touch database/database.sqlite
php artisan migrate:fresh --seed

# 5. Build de assets (production)
npm run build

# 6. Levantar el server
php artisan serve
# → http://127.0.0.1:8000
```

Para desarrollo con hot reload:

```bash
# En otra terminal:
npm run dev
```

---

## Credenciales demo

```
Usuario:     Charles_Hyckets
Contraseña:  demo1234
```

Datos del demo:
- Nivel **5**, dinero **\$655.872**, **25 OZ**, reputación **14/24**, arrestos **3**, horas jugadas **14**.
- Trabajo 1: **Armero** · Trabajo 2: **Mecánico** · #Cod: **188354** · Teléfono: **594177**.
- Salud **96/100**, chaleco **100/100**.
- Email real `cmbggforthewin@gmail.com` (mostrado enmascarado en la UI con hover-reveal).

---

## Switch SQLite ↔ MySQL/MariaDB

Por defecto usamos SQLite (cero setup). El schema fue escrito MySQL-ready (utf8mb4, sin `enum`, tipos exactos), así que migrar es indoloro:

1. Crear la base en MySQL/MariaDB:
   ```sql
   CREATE DATABASE omegazone CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Editar `.env`:
   ```ini
   # Comentar la línea SQLite:
   # DB_CONNECTION=sqlite
   # Descomentar el bloque MySQL:
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=omegazone
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Re-correr migrations + seeds:
   ```bash
   php artisan migrate:fresh --seed
   ```

---

## Arquitectura

### Stack
- **Backend**: Laravel 11 (PHP 8.2+), Eloquent ORM, Breeze (Blade) customizado para username SAMP.
- **Vistas**: Blade con componentes class-based (`AppLayout`, `GuestLayout`) + 11 componentes anónimos.
- **Estilos**: TailwindCSS 3 con paleta `oz-*` propia + plugin `@tailwindcss/forms`. Capas custom en `resources/css/app.css` (`.oz-card`, `.oz-tab`, `.oz-info-row`, `.oz-side-link`, etc.).
- **JS**: Alpine.js 3 (modal cambiar email, drawer mobile, tabs torneos, hover-reveal email) + Lucide bundled vía Vite.
- **Build**: Vite (default Laravel).

### Schema (12 tablas)
- `users` (username SAMP único, sex M/F, level, money, oz_coins, reputation, arrests, phone, code, health, armor, hours_played, job1_id, job2_id, vip_until, last_login_at, last_ip)
- `samp_jobs` (Camionero, Mecánico, Basurero, Minero, Médico, Armero, Ladrón, Transportista, Pescador, Distribuidor)
- `user_job_skills` (level + skill_points 0..50, unique user/job)
- `inventories` (1:1 user, 24 columnas: drogas, armas, items varios)
- `vehicles`, `properties`, `access_logs`
- `servers` + `server_stats` (S1, S2, S3 Privado, S4)
- `global_stats` (jugadores totales, baneados, casas, bandas, territorios)
- `tournaments` + `tournament_scores` (LV, LS, SF, Maratón)
- `gangs` (top bandas con puntos + territorios)

> El nombre `samp_jobs` evita el conflicto con la cola de jobs nativa de Laravel.

### Rutas (36 totales)
- **Públicas**: `/` (redirect), `/login`, `/register`.
- **Auth**: `/cuenta`, `/cc` (cambiar contraseña), `/email` (cambiar email vía modal Alpine), `/logout`.
- **Stubs Próximamente** (26): `/foro`, `/principal`, `/vehiculos`, `/propiedades`, `/gasolineras`, `/estacionamientos`, `/prendas`, `/banco`, `/firmas`, `/ventas`, `/log-acceso`, `/cambio-casas`, `/cambio-autos`, `/cambio-items`, `/cambiar-nombre`, `/comprar-vehiculos`, `/comprar-ropa`, `/comprar-prendas`, `/comprar-vip`, `/comprar-oz`, `/cnum`, `/cs`, `/crear-banda`, `/top-bandas`, `/sorteos`, `/invitar-amigo`.

### Estructura del proyecto
```
omegazone-panel/
├── app/
│   ├── Models/                          (12 modelos)
│   ├── Http/Controllers/
│   │   ├── AccountController.php        (/cuenta + email update)
│   │   ├── StubController.php           (todos los Próximamente)
│   │   └── Auth/                        (Breeze customizado para username)
│   ├── Http/Requests/Auth/LoginRequest  (auth por username, no email)
│   └── View/Components/{AppLayout,GuestLayout}.php
├── database/
│   ├── migrations/                      (14 migrations)
│   └── seeders/                         (7 seeders)
├── resources/
│   ├── views/
│   │   ├── layouts/{app,guest}.blade.php
│   │   ├── components/                  (11 componentes Blade)
│   │   ├── auth/{login,register,change-password}.blade.php
│   │   ├── partials/_change-email-modal.blade.php
│   │   ├── cuenta/index.blade.php
│   │   └── stubs/proximamente.blade.php
│   ├── css/app.css
│   └── js/app.js                        (Alpine + Lucide bootstrap)
├── routes/{web,auth}.php
├── tailwind.config.js                   (paleta oz-*)
└── vite.config.js
```

---

## Diseño visual

**Dirección**: dark monocromo FenixZone-leaning con identidad OmegaZone.

| Token | Hex | Uso |
|---|---|---|
| `oz-bg` | #0B0F14 | Fondo página |
| `oz-surface` | #141A22 | Cards |
| `oz-surface-2` | #1B232D | Hover, anidados |
| `oz-border` | #26303C | Bordes |
| `oz-ink-50` | #F5F7FA | Texto principal |
| `oz-ink-300` | #9AA7B6 | Texto secundario |
| `oz-ink-500` | #64748B | Labels / muted |
| `oz-gold-400` | #F5C24B | **Solo** logo, badge OZ, valor OZ del sidebar, underline tab activa |
| `oz-green-500` | #22C55E | Online, salud alta |
| `oz-amber-500` | #F59E0B | Salud media |
| `oz-red-500` | #EF4444 | Salud baja, alertas |

Tipografía:
- **Inter** (UI, 400/500/600).
- **JetBrains Mono** (números, IPs, stats).
- **Bebas Neue** (logo `OMEGAZONE`, títulos heroicos).

Servidas vía [Bunny Fonts](https://fonts.bunny.net) (drop-in privacy-friendly de Google Fonts).

---

## Comandos útiles

```bash
# Listar todas las rutas registradas
php artisan route:list --except-vendor

# Re-poblar la base con datos demo (resetea todo)
php artisan migrate:fresh --seed

# Cachear configuración para producción
php artisan config:cache route:cache view:cache

# Limpiar caches
php artisan optimize:clear

# Inspeccionar el demo desde tinker
php artisan tinker
> App\Models\User::with('inventory','jobSkills.job','job1','job2')->where('username','Charles_Hyckets')->first()
```

---

## Fuera de alcance (entrega 1)

- Foro funcional, tienda OZ funcional, integración real con servidor SAMP (gamemode `.pwn`).
- Notificaciones en tiempo real, polling real de jugadores conectados.
- Light mode (la dirección estética elegida es dark-only).
- Forgot/reset password, email verification, edición de perfil completa.
- i18n: todo el contenido está en español.

Las 26 sub-páginas (`/vehiculos`, `/propiedades`, `/banco`, etc.) son **stubs navegables con diseño consistente** ("Próximamente") — la navegación se siente completa pero la lógica funcional queda para entregas futuras.

---

## Créditos

Inspirado en los paneles de **OmegaZone Roleplay** (estructura de tabs/inventario/habilidades/sidebar) y **FenixZone Roleplay** (estética dark minimalista, topbar text-based de IPs, header edge-to-edge). No se utilizaron assets propietarios: las siluetas decorativas son SVG genéricos creados a mano y los iconos provienen de [Lucide](https://lucide.dev).

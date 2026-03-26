<?php
/**
 * Vista: Landing page — página de inicio pública.
 *
 * Commit 27 — Layout público y landing page
 *
 * Esta vista se renderiza DENTRO del layout público (layouts/public.php).
 * No incluye <!DOCTYPE>, <head>, <nav> ni <footer> — eso lo hace el layout.
 *
 * Estructura de una landing page típica:
 *   1. Hero section — lo primero que ves, mensaje principal + CTA
 *   2. Features — qué ofrece el producto (3-4 puntos clave)
 *   3. CTA final — último empujón para que el usuario se registre
 *
 * Variables disponibles: $appName, $currentYear (vienen del layout)
 */
?>

<!-- ============================================
     Hero Section
     ============================================
     La sección más importante de una landing page.
     Debe comunicar en 5 segundos:
       - QUÉ es el producto
       - POR QUÉ le importa al usuario
       - QUÉ hacer ahora (Call to Action)

     Diseño:
       - Gradiente de fondo (primary → primary-dark)
       - Texto grande y centrado
       - Botón CTA prominente
       - Padding generoso para dar "aire"
     ============================================ -->
<section class="bg-linear-to-br from-primary to-primary-dark text-white py-20 md:py-32">
    <div class="w-full max-w-5xl mx-auto px-4 md:px-8 text-center">
        <!--
            Título hero:
            - text-4xl md:text-6xl: grande en mobile, enorme en desktop
            - font-extrabold: peso máximo para impacto visual
            - tracking-tight: letras más juntas (mejor en títulos grandes)
            - leading-tight: interlineado reducido
        -->
        <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight leading-tight mb-6">
            Organiza tus tareas,<br>
            <span class="text-indigo-200">simplifica tu dia</span>
        </h1>
        <p class="text-lg md:text-xl text-indigo-100 max-w-2xl mx-auto mb-10 leading-relaxed">
            Una aplicacion sencilla y potente para gestionar tus pendientes.
            Crea, organiza y completa tus tareas sin distracciones.
        </p>
        <!--
            CTA (Call to Action):
            El botón más importante de la página. Debe destacar del fondo.
            - bg-white text-primary: invierte los colores del fondo
            - text-lg px-8 py-4: más grande que un botón normal
            - shadow-lg: sombra para que "flote"
            - hover:shadow-xl hover:-translate-y-0.5: efecto de elevación al hover
        -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="?action=register" class="bg-white text-primary text-lg font-bold px-8 py-4 rounded-lg shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all no-underline">
                Empezar gratis
            </a>
            <a href="?action=login" class="bg-white/15 text-white text-lg font-semibold px-8 py-4 rounded-lg border border-white/30 hover:bg-white/25 transition-all no-underline">
                Ya tengo cuenta
            </a>
        </div>
    </div>
</section>

<!-- ============================================
     Features Section
     ============================================
     Muestra los beneficios clave del producto.
     Patrón común: 3 columnas con icono + título + descripción.

     Grid responsive:
       - 1 columna en mobile (grid-cols-1)
       - 3 columnas en tablet+ (md:grid-cols-3)
     ============================================ -->
<section class="py-16 md:py-24 bg-bg">
    <div class="w-full max-w-5xl mx-auto px-4 md:px-8">
        <h2 class="text-2xl md:text-3xl font-bold text-center mb-4">Todo lo que necesitas</h2>
        <p class="text-text-light text-center max-w-xl mx-auto mb-12">
            Herramientas simples pero efectivas para mantener tus tareas bajo control.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!--
                Feature card:
                - bg-surface: fondo blanco
                - rounded-lg shadow-sm: bordes y sombra sutiles
                - hover:shadow-md hover:-translate-y-1: efecto al hover
                - transition-all: transición suave
                - p-8: padding generoso interno
            -->
            <div class="bg-surface rounded-lg shadow-sm hover:shadow-md hover:-translate-y-1 transition-all p-8 text-center">
                <!--
                    Icono decorativo:
                    Usamos un span con fondo redondeado y emoji.
                    En una app real, usarías un SVG icon (Heroicons, Lucide, etc.)
                -->
                <span class="inline-flex items-center justify-center w-14 h-14 bg-primary-light rounded-full text-2xl mb-4">&#9745;</span>
                <h3 class="text-lg font-bold mb-2">Crea y organiza</h3>
                <p class="text-text-light text-sm leading-relaxed">
                    Agrega tareas en segundos. Marca como completadas con un click.
                    Filtra por estado para enfocarte en lo importante.
                </p>
            </div>

            <div class="bg-surface rounded-lg shadow-sm hover:shadow-md hover:-translate-y-1 transition-all p-8 text-center">
                <span class="inline-flex items-center justify-center w-14 h-14 bg-success-light rounded-full text-2xl mb-4">&#128202;</span>
                <h3 class="text-lg font-bold mb-2">Mide tu progreso</h3>
                <p class="text-text-light text-sm leading-relaxed">
                    Dashboard con estadisticas en tiempo real.
                    Ve cuantas tareas completaste y cuantas quedan pendientes.
                </p>
            </div>

            <div class="bg-surface rounded-lg shadow-sm hover:shadow-md hover:-translate-y-1 transition-all p-8 text-center">
                <span class="inline-flex items-center justify-center w-14 h-14 bg-warning-light rounded-full text-2xl mb-4">&#128274;</span>
                <h3 class="text-lg font-bold mb-2">Seguro y privado</h3>
                <p class="text-text-light text-sm leading-relaxed">
                    Tu cuenta esta protegida con contrasenas encriptadas.
                    Solo tu puedes ver y gestionar tus tareas.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     CTA Final
     ============================================
     Último empujón antes del footer.
     Repite el mensaje principal y el botón de registro.

     Patrón: fondo diferente para separar visualmente,
     texto centrado con CTA claro.
     ============================================ -->
<section class="py-16 md:py-20 bg-surface border-t border-border">
    <div class="w-full max-w-3xl mx-auto px-4 md:px-8 text-center">
        <h2 class="text-2xl md:text-3xl font-bold mb-4">Empieza a organizar tus tareas hoy</h2>
        <p class="text-text-light mb-8 max-w-lg mx-auto">
            Registrate en segundos y comienza a ser mas productivo.
            Sin costos, sin complicaciones.
        </p>
        <a href="?action=register" class="inline-block bg-primary text-white text-lg font-bold px-8 py-4 rounded-lg shadow-lg hover:bg-primary-dark hover:shadow-xl hover:-translate-y-0.5 transition-all no-underline">
            Crear cuenta gratis
        </a>
    </div>
</section>

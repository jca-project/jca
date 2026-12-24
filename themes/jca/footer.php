</main>

<footer id="contacto" class="border-t border-jca-border/70 bg-jca-surface/50 pt-16 pb-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- CTA superior del footer -->
        <div class="mb-14 flex flex-col justify-between gap-6 rounded-2xl border border-jca-border bg-jca-surface p-8 md:flex-row md:items-center">
            <div class="max-w-2xl">
                <span class="text-xs font-semibold uppercase tracking-[0.22em] text-jca-accent">¿Listo para escalar?</span>
                <h2 class="mt-2 text-2xl font-bold text-white sm:text-3xl">Construyamos tu próximo producto de software</h2>
                <p class="mt-2 text-sm text-jca-muted">
                    Arquitectura limpia, rendimiento medible y entregas iterativas desde el primer sprint.
                </p>
            </div>
            <a
                href="mailto:contacto@jca.dev"
                class="inline-flex shrink-0 items-center justify-center rounded-lg bg-jca-primary px-6 py-3 text-sm font-semibold text-white shadow-[0_0_20px_rgba(0,168,232,0.25)] transition hover:bg-jca-accent hover:text-jca-bg">
                Solicitar propuesta
            </a>
        </div>

        <!-- Columnas del footer -->
        <div class="grid gap-10 pb-12 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Marca -->
            <div class="space-y-4">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg border border-jca-accent/40 bg-jca-bg font-bold tracking-wider text-white">
                        JCA
                    </span>
                    <div class="flex flex-col leading-tight">
                        <span class="text-base font-bold text-white">JCA</span>
                        <span class="text-[10px] font-medium uppercase tracking-[0.2em] text-jca-accent">Servicios Tecnológicos</span>
                    </div>
                </a>
                <p class="text-sm leading-relaxed text-jca-muted">
                    Desarrollo de software a medida, plataformas web de alto rendimiento e integraciones tecnológicas.
                </p>
            </div>
            
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Empresa</h3>
                <div class="mt-4">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer-menu-empresa',
                        'container'      => false,
                        'menu_class'     => 'jca-footer-nav space-y-2.5 text-sm text-jca-muted',
                        'fallback_cb'    => false,
                    ));
                    ?>
                </div>
            </div>
            
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Servicios</h3>
                <div class="mt-4">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer-menu-services',
                        'container'      => false,
                        'menu_class'     => 'jca-footer-nav space-y-2.5 text-sm text-jca-muted',
                        'fallback_cb'    => false,
                    ));
                    ?>
                </div>
            </div>

            <!-- Empresa (100% dinámico) -->

            <!-- Contacto -->
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Contacto</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-jca-muted">
                    <li><a href="mailto:contacto@jca.dev" class="transition hover:text-jca-accent">contacto@jca.dev</a></li>
                    <li><span class="text-jca-muted/80">Respuesta en menos de 24h hábiles</span></li>
                </ul>
            </div>
        </div>

        <!-- Barra inferior -->
        <div class="flex flex-col items-center justify-between gap-4 border-t border-jca-border/60 pt-8 text-xs text-jca-muted sm:flex-row">
            <p>&copy; <?php echo esc_html(gmdate('Y')); ?> JCA Servicios Tecnológicos. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>
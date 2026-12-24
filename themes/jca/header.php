<!doctype html>
<html <?php language_attributes(); ?> class="scroll-smooth">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class('bg-jca-bg text-jca-text antialiased selection:bg-jca-primary selection:text-white'); ?>>
    <?php wp_body_open(); ?>

    <header class="fixed top-0 left-0 right-0 z-50 border-b border-jca-border/60 bg-jca-bg/80 backdrop-blur-md">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-3 group">
                <img
                    src="<?php echo get_template_directory_uri(); ?>/assets/img/jca.png"
                    alt="JCA Servicios Tecnológicos"
                    class="h-11 w-11 rounded-full border border-jca-accent/40 object-cover shadow-[0_0_15px_rgba(0,212,255,0.2)] transition group-hover:border-jca-accent">
                <div class="flex flex-col leading-tight">
                    <span class="text-lg font-bold tracking-wide text-white">JCA</span>
                    <span class="text-[10px] font-medium uppercase tracking-[0.22em] text-jca-accent">Servicios Tecnológicos</span>
                </div>
            </a>
            <nav class="hidden md:flex items-center gap-8" aria-label="Menú principal">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'main-menu',
                    'container'      => false,
                    'menu_class'     => 'jca-nav-desktop flex items-center gap-8 text-sm font-medium text-jca-muted',
                    'fallback_cb'    => false,
                ));
                ?>
            </nav>

            <div class="hidden md:flex items-center">
                <a href="#contacto" class="inline-flex items-center justify-center rounded-lg bg-jca-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-jca-accent hover:text-jca-bg shadow-[0_0_20px_rgba(0,168,232,0.25)]">
                    Iniciar proyecto
                </a>
            </div>
            <button
                id="jca-menu-toggle"
                type="button"
                class="inline-flex items-center justify-center rounded-lg border border-jca-border p-2 text-jca-muted transition hover:border-jca-accent hover:text-white md:hidden"
                aria-label="Abrir menú"
                aria-controls="jca-mobile-menu"
                aria-expanded="false">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
        <div id="jca-mobile-menu" class="hidden border-t border-jca-border bg-jca-surface md:hidden">
            <div class="space-y-2 px-4 py-4">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'main-menu',
                    'container'      => false,
                    'menu_class'     => 'jca-nav-mobile flex flex-col space-y-2 text-base font-medium text-jca-text',
                    'fallback_cb'    => false,
                ));
                ?>
                <a href="#contacto" class="mt-3 block w-full rounded-lg bg-jca-primary px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-jca-accent hover:text-jca-bg">
                    Iniciar proyecto
                </a>
            </div>
        </div>
    </header>

    <main class="pt-20">
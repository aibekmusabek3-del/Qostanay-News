<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<header class="masthead"><div class="wrap brand-row"><div><a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a><p class="tagline"><?php bloginfo('description'); ?></p></div><?php get_search_form(); ?></div></header>
<nav class="nav" aria-label="Основное меню"><div class="wrap"><?php wp_nav_menu(['theme_location'=>'primary','container'=>false,'fallback_cb'=>'qn_fallback_menu']); ?></div></nav>

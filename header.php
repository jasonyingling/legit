<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package legit
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'legit' ); ?></a>

	<header id="masthead" class="site-header">
		<div class="site-search js-site-search">
			<?php get_search_form(); ?>
			<button class="js-close-site-search"><?php _e( 'Close ', 'legit' ); ?>
				<span class="screen-reader-text"><?php _e( 'Close Search', 'legit' ); ?></span>
				<?php echo legit_get_icon_svg( 'close', 14 ); ?>
			</button>
		</div><!-- .site-search -->

		<div class="site-branding">
			<?php
			the_custom_logo();
			if ( is_front_page() && is_home() ) :
				?>
				<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
				<?php
			else :
				?>
				<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
				<?php
			endif;
			$legit_description = get_bloginfo( 'description', 'display' );
			if ( $legit_description || is_customize_preview() ) :
				?>
				<p class="site-description"><?php echo $legit_description; /* WPCS: xss ok. */ ?></p>
			<?php endif; ?>
		</div><!-- .site-branding -->

		<nav id="site-navigation" class="main-navigation">
			<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"><span></span><?php esc_html_e( 'Primary Menu', 'legit' ); ?></button>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'menu-1',
				'menu_id'        => 'primary-menu',
			) );
			?>
			<button class="js-open-site-search legit-button-white legit-search">
				<span class="screen-reader-text">Search</span><?php echo legit_get_icon_svg( 'search' ); ?>
			</button>
			<button class="js-dark-mode-toggle legit-button-white legit-dark-mode-toggle" aria-label="Toggle dark mode">
				<span class="screen-reader-text">Toggle Dark Mode</span>
				<svg class="dark-mode-icon" width="20" height="20" viewBox="0 0 20 20" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
					<path class="sun-icon" d="M10 13a3 3 0 100-6 3 3 0 000 6zm0 1a4 4 0 110-8 4 4 0 010 8zm0-11a.5.5 0 01.5.5v1a.5.5 0 01-1 0v-1a.5.5 0 01.5-.5zm0 13a.5.5 0 01.5.5v1a.5.5 0 01-1 0v-1a.5.5 0 01.5-.5zm7-7a.5.5 0 010 1h-1a.5.5 0 010-1h1zM4 10a.5.5 0 010-1H3a.5.5 0 010 1h1zm11.364-6.364a.5.5 0 010 .707l-.707.707a.5.5 0 11-.707-.707l.707-.707a.5.5 0 01.707 0zM6.05 14.95a.5.5 0 010 .707l-.707.707a.5.5 0 01-.707-.707l.707-.707a.5.5 0 01.707 0zm9.607 0a.5.5 0 01-.707 0l-.707-.707a.5.5 0 11.707-.707l.707.707a.5.5 0 010 .707zM5.343 5.343a.5.5 0 01-.707 0l-.707-.707a.5.5 0 11.707-.707l.707.707a.5.5 0 010 .707z"/>
					<path class="moon-icon" style="display: none;" d="M10 2a8 8 0 108 8 8.009 8.009 0 00-8-8zm0 14a6 6 0 116-6 6.007 6.007 0 01-6 6zm0-10a4 4 0 00-4 4 .5.5 0 01-1 0 5 5 0 015-5 .5.5 0 010 1z"/>
				</svg>
			</button>

		</nav><!-- #site-navigation -->
	</header><!-- #masthead -->

	<?php 
	
	do_action( 'legit_before_banner_display' );
	
	legit_banner( $post->ID );

	do_action( 'legit_after_banner_display' );
	
	?>

	<div id="content" class="site-content">

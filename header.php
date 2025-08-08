<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package medify
 */

?>
<!DOCTYPE html>
<html lang="ja">

<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width,initial-scale=1" />
	<title>Medify</title>
	<meta name="description" content="ページの説明" />
	<meta name="format-detection" content="telephone=no" />

	<!-- favicon/webclipicon -->
	<!-- <link rel="icon" href="./favicon.ico" />
    <link rel="icon" href="./favicon.svg" type="image/svg+xml" />
    <link rel="apple-touch-icon" href="./webclip.png" /> -->

	<!-- ogp -->
	<meta property="og:site_name" content="サイト名" />
	<meta property="og:url" content="URL" />
	<meta property="og:type" content="website or article" />
	<meta property="og:title" content="ページのタイトル" />
	<meta property="og:description" content="ページの説明" />
	<meta property="og:image" content="URL" />
	<meta property="og:locale" content="ja_JP" />
	<!-- <meta property="fb:app_id" content="AppID"> -->
	<meta name="twitter:card" content="summary_large_image or summary" />
	<!-- <meta name="twitter:site" content="@moshamusha2010" /> -->
	<meta name="twitter:description" content="ページの説明" />
	<meta name="twitter:image:src" content="URL" />

	<!-- fonts -->
	<link rel="preconnect" href="./https://fonts.googleapis.com">
	<link rel="preconnect" href="./https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Nunito:ital@0;1&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">

	<!-- css -->
	<link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/assets/slick/slick.css" />
	<link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/assets/slick/slick-theme.css" />
	<link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/assets/css/import.css" />
</head>

<body>
	<header>
		<div class="header-container">
			<div class="header-container">
				<div class="header">
					<div class="hamburger-menu">
						<span class="hamburger-bar"></span>
						<span class="hamburger-bar"></span>
						<span class="hamburger-bar"></span>
					</div>

					<div class="header-left">
						<a href="<?php echo home_url(); ?>/index.php">
							<img class="logo" src="<?php bloginfo('template_directory'); ?>/assets/images/common/logo.png" />
						</a>
						<img class="sp-logo" src="<?php bloginfo('template_directory'); ?>/assets/images/common/medify-logo sp.png" />
					</div>

					<div class="header-right">
						<a class="home" href="<?php echo home_url(); ?>/index.php">Home</a>
						<div class="pages-container">
							<a class="pages">Pages +</a>
							<div class="pages-dropdown">
								<a class="about-us" href="<?php echo home_url(); ?>/aboutus">About us</a>
								<a class="our-history" href="<?php echo home_url(); ?>/ourhistory">Our History</a>
								<a class="service" href="<?php echo home_url(); ?>/services">Services</a>
								<a class="doctor" href="<?php echo home_url(); ?>/doctor">Doctor</a>
								<a class="faq" href="<?php echo home_url(); ?>/faq">FAQ</a>
							</div>
						</div>
						<a class="blog" href="<?php echo home_url(); ?>/blog">Blog</a>
						<a class="contacts" href="<?php echo home_url(); ?>/contacts">Contacts</a>
					</div>
				</div>
			</div>

			<div class="overlay"></div>
			<div class="sidebar">
				<div class="sidebar-header">
					<a href="<?php echo home_url(); ?>/index.php"><img class="sp-logo" src="<?php bloginfo('template_directory'); ?>/assets/images/common/medify-logo sp.png" /></a>
					<span class="close-button">&times</span>
				</div>
				<div class="sidebar-menu">
					<a id="home" class="tab" href="<?php echo home_url(); ?>/index.php">Home</a>
					<div class="pages-line">
						<a class="sidebar-pages">Pages</a>
						<span class="pages-arrow"></span>
					</div>
					<div class="pages-list">
						<a class="" href="<?php echo home_url(); ?>/aboutus">About us</a>
						<a class="" href="<?php echo home_url(); ?>/our-history">Our History</a>
						<a class="" href="<?php echo home_url(); ?>/services">Services</a>
						<a class="" href="<?php echo home_url(); ?>/doctor">Doctor</a>
						<a class="" href="<?php echo home_url(); ?>/faq">FAQ</a>
					</div>
					<a id="blog" class="tab" href="<?php echo home_url(); ?>/blog-2-columns">Blog</a>
					<a id="contacts" class="tab" href="<?php echo home_url(); ?>/contacts">Contacts</a>
				</div>
			</div>


		</div>

		<div class="overlay"></div>
		<div class="sidebar">
			<div class="sidebar-header">
				<a><img class="sp-logo" src="<?php bloginfo('template_directory'); ?>/assets/images/common/medify-logo sp.png" /></a>
				<span class="close-button">&times</span>
			</div>
			<div class="sidebar-menu">
				<a id="home" class="tab" href="<?php echo home_url(); ?>/index">Home</a>
				<div class="pages-line">
					<a class="sidebar-pages">Pages</a>
					<span class="pages-arrow"></span>
				</div>
				<div class="pages-list">
					<a class="" href="<?php echo home_url(); ?>/aboutus">About us</a>
					<a class="" href="<?php echo home_url(); ?>/ourhistory">Our History</a>
					<a class="" href="<?php echo home_url(); ?>/services">Services</a>
					<a class="" href="<?php echo home_url(); ?>/doctor">Doctor</a>
					<a class="" href="<?php echo home_url(); ?>/faq">FAQ</a>
				</div>
				<a id="blog" class="tab" href="<?php echo home_url(); ?>/blog">Blog</a>
				<a id="contacts" class="tab" href="<?php echo home_url(); ?>/contacts">Contacts</a>
			</div>
		</div>

		<!-- <ul class="pages-container">
			<ul class="dropdown-container">
				<li class="pages">Pages +</li>
				<ul class="pages-dropdown">
				<li class="about-us">About us</li>
				<li class="our-history">Our History</li>
				<li class="service">Services</li>
				<li class="doctor">Doctor</li>
				<li class="faq">FAQ</li>
				</ul>
			</ul>
		</ul> -->
	</header>
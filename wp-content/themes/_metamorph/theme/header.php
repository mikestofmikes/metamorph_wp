<?php
/**
 * The header for our theme
 *
 * This is the template that displays the `head` element and everything up
 * until the `#content` element.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package _metamorph
 */

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Transform your online presence with our comprehensive digital marketing services. Expert SEO, PPC, social media marketing, and content strategies that drive real results and ROI.">
    <meta name="keywords" content="digital marketing, online marketing, internet marketing, digital advertising, marketing service, digital marketing agency, keyword research, google listings">
    <meta name="author" content="Metamorph Digital">
    <title>Metamorph | Supernatural Digital</title>
    <meta property="og:title" content="Metamorph | Supernatural Digital" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://m3ta.co.za/" />
    <meta property="og:image" content="https://m3ta.co.za/butterfly.png" />
    <link rel="icon" href="/favicon.ico" type="image/x-icon" />
    <link rel="stylesheet" href="<?php echo get_template_directory_uri();?>/style.css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

	
</head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-KX6V0EE5YJ"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-KX6V0EE5YJ');
</script>
</head>
<body class="bg-[#333333]  min-h-screen">

<div id="page">

	<?php get_template_part( 'template-parts/layout/header', 'content' ); ?>

	<div id="content">

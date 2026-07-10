<?php
/**
 * Site chrome (TOP) for the Central Blog — header/nav sliced from the site
 * homepage (index.html). Opens <html><head>…</head><body> + header, ending
 * where page content begins (<main id="main">). Closed in _bottom.php.
 */
?><!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<base href="<?= rtrim(SITE_URL, '/') ?>/">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta http-equiv="content-language" content="en">
<meta name="color-scheme" content="light">
<meta name="keywords" content="compare proxy deals, proxy deals, best proxy deals, cheap proxies, cheapest proxies, affordable proxy providers, proxy provider comparison, best value proxy provider, residential proxy deals, mobile proxy deals, datacenter proxy deals">
<meta name="author" content="Compare Proxy Deals">
<meta name="publisher" content="Compare Proxy Deals">
<meta name="copyright" content="Compare Proxy Deals">
<meta name="reply-to" content="info@compareproxydeals.com">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<meta name="googlebot" content="index, follow">
<meta name="bingbot" content="index, follow">
<meta name="rating" content="general">
<meta name="audience" content="all">
<meta name="coverage" content="Worldwide">
<meta name="distribution" content="global">
<meta name="referrer" content="strict-origin-when-cross-origin">
<meta name="format-detection" content="telephone=no">
<meta name="HandheldFriendly" content="true">
<meta name="MobileOptimized" content="width">
<meta name="theme-color" content="#13547a" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#13547a" media="(prefers-color-scheme: dark)">
<meta name="msapplication-TileColor" content="#13547a">
<meta name="msapplication-TileImage" content="favicon.svg">
<meta name="application-name" content="Compare Proxy Deals">
<meta name="apple-mobile-web-app-title" content="Compare Proxy Deals">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="mobile-web-app-capable" content="yes">
<meta name="language" content="English">
<link rel="alternate" hreflang="en" href="https://compareproxydeals.com/">
<link rel="alternate" hreflang="x-default" href="https://compareproxydeals.com/">
<link rel="icon" type="image/svg+xml" href="favicon.svg">
<link rel="mask-icon" href="favicon.svg" color="#13547a">
<link rel="apple-touch-icon" href="favicon.svg">
<link rel="manifest" href="site.webmanifest">
<link rel="sitemap" type="application/xml" href="sitemap.xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="dns-prefetch" href="https://fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<title><?= $hh($page_title) ?> — Compare Proxy Deals</title>
<meta name="description" content="<?= $hh($meta_desc) ?>">
<link rel="canonical" href="<?= $hh($canonical) ?>">
<?= $seo_extra ?>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<div id="progress" class="progress" aria-hidden="true"></div>
<header class="topbar">
  <div class="bar-top">
    <div class="wrap bar-top-in">
      <a class="brand" href="index.html" aria-label="Compare Proxy Deals home">
        <span class="brand-badge" aria-hidden="true">CPD</span>
        <span class="brand-name">Compare<b>Proxy</b>Deals</span>
      </a>
      <div class="bar-actions">
        <span class="bar-note">Independent &middot; Value-first proxy deals</span>
        <a class="btn btn--deal btn--sm nav-cta" href="https://cheapest-proxies.com/" target="_blank" rel="sponsored noopener">Visit Cheapest Proxies →</a>
        <button class="nav-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="site-nav">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </div>
  <nav class="bar-nav" aria-label="Primary">
    <div class="wrap bar-nav-in">
      <a href="index.html" class="nav-link">Home</a><a href="compare-proxy-providers.html" class="nav-link">Compare Providers</a><a href="best-proxy-deals.html" class="nav-link">Best Deals</a><a href="cheap-proxies.html" class="nav-link">Cheap Proxies</a><a href="residential-proxy-deals.html" class="nav-link">Residential</a><a href="isp-proxy-deals.html" class="nav-link">ISP</a><a href="mobile-proxy-deals.html" class="nav-link">Mobile</a><a href="datacenter-proxy-deals.html" class="nav-link">Datacenter</a><a href="proxy-use-cases.html" class="nav-link">Use Cases</a><a href="proxy-buying-guide.html" class="nav-link">Buying Guide</a><a href="deal-directory.html" class="nav-link">Deal Directory</a><a href="faq.html" class="nav-link">FAQ</a><a href="contact.html" class="nav-link">Contact</a><a href="blog/" class="nav-link is-active" aria-current="page">Blog</a>
    </div>
  </nav>
</header>
<aside class="mobile-nav" id="site-nav" aria-label="Mobile menu">
  <span class="m-head">Browse the deal desk</span>
  <a href="index.html" class="m-link">Home</a><a href="compare-proxy-providers.html" class="m-link">Compare Providers</a><a href="best-proxy-deals.html" class="m-link">Best Deals</a><a href="cheap-proxies.html" class="m-link">Cheap Proxies</a><a href="residential-proxy-deals.html" class="m-link">Residential</a><a href="isp-proxy-deals.html" class="m-link">ISP</a><a href="mobile-proxy-deals.html" class="m-link">Mobile</a><a href="datacenter-proxy-deals.html" class="m-link">Datacenter</a><a href="proxy-use-cases.html" class="m-link">Use Cases</a><a href="proxy-buying-guide.html" class="m-link">Buying Guide</a><a href="deal-directory.html" class="m-link">Deal Directory</a><a href="faq.html" class="m-link">FAQ</a><a href="contact.html" class="m-link">Contact</a><a href="blog/" class="m-link is-active" aria-current="page">Blog</a>
  <a class="btn btn--deal m-cta" href="https://cheapest-proxies.com/" target="_blank" rel="sponsored noopener">Visit Cheapest Proxies →</a>
</aside>
<div class="nav-backdrop" aria-hidden="true"></div>
<main id="main">

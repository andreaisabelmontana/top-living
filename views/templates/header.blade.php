<!DOCTYPE html>
<html lang="es-CO" ng-app="app">
<head>

	<title>
		{{ $titulo }}
	</title>

	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<meta name="charset" content="utf-8">
	<meta name="author" content="Calidad digital">
	<meta name="google-site-verification" content="fcwAJCVTpgZlTMse-zWcBWpKLdLVu_gKHXMfo5GatWo" />
	<meta name="keywords" content="inmuebles top, inmuebles de alta gama, asesoría inmobiliaria, inmobiliaria en bogota">
	<meta name="copyright" content="Top Living Inmobiliaria" />
	<meta name="robots" content="index,follow" />
	<meta http-equiv="cache-control" content="no-cache"/>

	@if(isset($detalle) && $detalle == "2")
		@include("templates.meta")
	@else
		<meta content="/assets/img/inicio.png" property="og:image">
		<meta name="description" content="Compara áreas y acabados de inmuebles para venta y arriendo en Bogotá Chicó, Rosales, La Cabrera, Santa Bárbara. Gestionamos todo el proceso de compra, venta y arriendo.">
		<meta property="title" content="{{ $titulo }}" />
	@endif

	<meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=yes">

	<link rel="stylesheet" href="/assets/css/style2.css" media="all">
	<link rel="stylesheet" href="/assets/css/fonts.css" media="all">
	<link rel="stylesheet" id="rabbit_css-css" href="/assets/css/rbt-modules.css" type="text/css" media="all">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" media="all">
	<link rel="stylesheet" href="/assets/css/style3.css" media="all">
	<link rel="stylesheet" href="/assets/css/style4.css" media="all">
	<link rel="stylesheet" href="/assets/css/style5.css" media="all">
	<link rel="stylesheet" href="/assets/css/style6.css" media="all">
	<link rel="stylesheet" href="/assets/css/style1.css" media="all">
	<link rel="stylesheet" href="/assets/css/modal.css" media="all">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/css/lightslider.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/1.3.9/css/lightgallery.min.css">
	<link rel="shortcut icon" href="/assets/img/fav.png">
	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-170081739-1"></script>
	<script>
	window.dataLayer = window.dataLayer || [];
	function gtag(){dataLayer.push(arguments);}
	gtag('js', new Date());

	gtag('config', 'UA-170081739-1');
	</script>

	<script type='text/javascript' src='https://platform-api.sharethis.com/js/sharethis.js#property=5f17645e6925780012922ce0&product=inline-share-buttons' async='async'></script>

</head>

<body class="home page-template page-template-full-width page-template-full-width-php page page-id-34 mkd-core-1.0 mkdf-social-login-1.0 mkd-re-1.1.1 zuhaus child-child-ver-1.0.0 zuhaus-ver-1.1.1 mkdf-grid-1200 mkdf-sticky-header-on-scroll-up mkdf-dropdown-animate-height mkdf-header-standard mkdf-menu-area-shadow-disable mkdf-menu-area-in-grid-shadow-disable mkdf-menu-area-border-disable mkdf-menu-area-in-grid-border-disable mkdf-woocommerce-columns-3 mkdf-woo-normal-space mkdf-woo-pl-info-below-image mkdf-woo-single-thumb-below-image mkdf-woo-single-has-pretty-photo mkdf-default-mobile-header mkdf-sticky-up-mobile-header wpb-js-composer js-comp-ver-6.0.5 vc_responsive" itemscope="" itemtype="http://schema.org/WebPage">
	<div class="mkdf-wrapper">
		<div class="mkdf-cover"></div>
		<div class="mkdf-wrapper-inner">
			<header class="mkdf-page-header">
				<div class="mkdf-menu-area mkdf-menu-left">
					<div class="mkdf-vertical-align-containers">
						<div class="mkdf-position-left">
							<div class="mkdf-position-left-inner">
								<div class="mkdf-logo-wrapper">
									<a itemprop="url" href="/" style="height: 80px;">
										<img itemprop="image" class="mkdf-normal-logo" src="/assets/img/logo2.png" height="80px" alt="logo">
										<img itemprop="image" class="mkdf-dark-logo" src="/assets/img/logo-dark.png" height="80px" alt="dark logo">
										<img itemprop="image" class="mkdf-light-logo" src="/assets/img/logo2.png" height="80px" alt="light logo"> </a>
									</div>
									<nav class="mkdf-main-menu mkdf-drop-down mkdf-default-nav">
										@include("templates.menu")
									</nav>
								</div>
							</div>

							<!--<div class="mkdf-position-right">
							<div class="mkdf-position-right-inner">
							<div class="widget mkdf-add-property-widget">
							<a itemprop="url" href="https://zuhaus.qodeinteractive.com/#" target="_self" class="mkdf-btn mkdf-btn-small mkdf-btn-outline mkdf-btn-icon mkdf-add-property-widget-button mkdf-login-opener"> <span class="mkdf-btn-text">Add Listing</span> <span aria-hidden="true" class="mkdf-icon-font-elegant icon_plus "></span></a> </div>
							<div class="widget mkdf-login-register-widget mkdf-user-not-logged-in"> <a href="https://zuhaus.qodeinteractive.com/#" class="mkdf-login-opener">
							<span aria-hidden="true" class="mkdf-icon-linear-icons lnr lnr-user "></span> <span class="mkdf-login-text">Login / Register</span>
						</a>
					</div> </div>
				</div>-->

			</div>
		</div>
		<div class="mkdf-sticky-header">
			<div class="mkdf-sticky-holder">
				<div class=" mkdf-vertical-align-containers">
					<div class="mkdf-position-left">
						<div class="mkdf-position-left-inner">
							<div class="mkdf-logo-wrapper">
								<a itemprop="url" href="/" style="height: 80px;">
									<img itemprop="image" class="mkdf-normal-logo" src="/assets/img/logo2.png" height="80px" alt="logo">
									<img itemprop="image" class="mkdf-dark-logo" src="/assets/img/logo2.png" height="80px" alt="dark logo">
									<img itemprop="image" class="mkdf-light-logo" src="/assets/img/logo2.png" width="154" height="32" alt="light logo"> </a>
								</div>
							</div>
						</div>
						{{-- <div class="mkdf-position-right"> --}}
						{{-- <div class="mkdf-position-right-inner"> --}}
						<nav class="mkdf-main-menu mkdf-drop-down mkdf-sticky-nav">
							@include("templates.menu")
						</nav>
						{{-- </div> --}}
						{{-- </div> --}}
					</div>
				</div>
			</div>
		</header>

		@php($mobileDetect = new \Mobile_Detect)

		<header class="mkdf-mobile-header {{ !$mobileDetect->isMobile() ? "mkdf-animate-mobile-header" : "" }}">
			<div class="mkdf-mobile-header-inner">
				<div class="mkdf-mobile-header-holder">
					<div class="mkdf-grid">
						<div class="mkdf-vertical-align-containers">
							<div class="mkdf-vertical-align-containers">
								<div class="mkdf-mobile-menu-opener" id="header-mobile-opener">
									<a href="javascript:void(0)">
										<i class="fa fa-bars" style="font-size: 30px; color: white;"></i>
									</a>
								</div>
								<div class="mkdf-position-center">
									<div class="mkdf-position-center-inner">
										<div class="mkdf-mobile-logo-wrapper">
											<a itemprop="url" href="/">
												<img itemprop="image" src="/assets/img/logo2.png" style="height: 80px" alt="Mobile Logo">
											</a>
										</div>
									</div>
								</div>
								<div class="mkdf-position-right">
									<div class="mkdf-position-right-inner">
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<nav class="mkdf-mobile-nav" id="header-mobile">
					<div class="mkdf-grid">
						@include("templates.menu")
					</div>
				</nav>
			</div>
		</header>

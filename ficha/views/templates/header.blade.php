<!DOCTYPE html>
<html ng-app="app" lang="es">
<head>
	<meta charset="utf-8"/>
	<title>{{ $titulo }}</title>
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />

	@if(isset($detalle))
		@include("templates.meta")
	@else
		<meta content="/ficha/assets/img/logo.png" property="og:image">
	@endif

	<link rel="stylesheet" href="/ficha/assets/css/vendors/bootstrap.min.css">
	<!-- Font icons -->
	<link rel="stylesheet" href="/ficha/assets/css/vendors/fontello.css" >
	<link rel="stylesheet" href="/ficha/assets/leaflet/leaflet.css">
	<!--[if IE 7]>
	<link rel="stylesheet" href="css/fontello-ie7.css" ><![endif]-->

	<!-- Owl Carousel -->
	<link rel="stylesheet" href="/ficha/assets/css/vendors/owl.carousel.css" >
	<link rel="stylesheet" href="/ficha/assets/css/vendors/slider.css" >

	<!-- Custom CSS -->
	<link rel="stylesheet" href="/ficha/assets/css/styles.css?v=1.0" />
	<link rel="stylesheet" href="/ficha/assets/css/index.css?v=1.2" />
	<!-- Custom Media-Queties -->
	<link rel="stylesheet" href="/ficha/assets/css/media-queries.css" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/css/lightslider.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/1.3.9/css/lightgallery.min.css">

	<!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
	<!--[if lt IE 9]>
	<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
	<![endif]-->

	<!-- Media queries -->
	<!--[if lt IE 9]>
	<script src="http://css3-mediaqueries-js.googlecode.com/svn/trunk/css3-mediaqueries.js"></script>
	<![endif]-->

	<script type='text/javascript' src='https://platform-api.sharethis.com/js/sharethis.js#property=5f17645e6925780012922ce0&product=inline-share-buttons' async='async'></script>
</head>
<body>
	<!-- begin Header -->
	<header>

		<div class="header-top">
			<div class="container">
				<div class="row">
					<div class="col-md-12 contact">
						<a href="{{ $asesor["inmo"]["url"] }}" target="_blank">
							<i class="icon-home"></i>
							{{ $asesor["branch"]["name"] }}
						</a>
					</div>
				</div>
			</div>
		</div>

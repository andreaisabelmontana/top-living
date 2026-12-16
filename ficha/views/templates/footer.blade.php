<!-- Footer -->
<footer>

	<div class="footer-top">
		<div class="container">

			<div class="row">
				<div class="col-md-6">
					<h4>Sobre {{ $asesor["inmo"]["name"] }}</h4>
					<address>
						<i class="icon-address"></i>{{ $asesor["branch"]["address"] }} <br />
						<i class="icon-phone"></i>{{ $asesor["inmo"]["phone"] }}<br />
						<i class="icon-mail"></i>
						<a href="{!! explode(",", $asesor["inmo"]["email"])[0] !!}">
							{!! explode(",", $asesor["inmo"]["email"])[0] !!}
						</a>
						<br />
					</address>
				</div>
				<div class="col-md-6">
					<h4>Información de contacto</h4>
					<address>
						<i class="icon-phone"></i>Teléfonos: {{ $asesor["branch"]["phone"] }} <br />
						<i class="icon-address"></i>Dirección: {{ $asesor["branch"]["address"] }} <br />
						<i class="icon-mail"></i>
						<a href="{!! explode(",", $asesor["inmo"]["email"])[0] !!}">
							{!! explode(",", $asesor["inmo"]["email"])[0] !!}
						</a> <br />
						<i class="icon-monitor"></i>
						<a href="{{ $asesor["inmo"]["url"] }}">
							{{ $asesor["inmo"]["url"] }}
						</a> <br />
					</address>
				</div>
				<div class="clearfix visible-sm"></div>
			</div>
		</div>
	</div>


	<div class="footer-bottom">
		<div class="container">

			<div class="row">
				<div class="col-md-12 copy">
					<p>Documento generado por - <strong>
						<a href="https://domus.la">Domus - Software Comercial Inmobiliario</a>
					</strong>
					<a href="#" class="to-top"><i class="icon-up-circled"></i></a></p>
				</div>
			</div>

		</div>
	</div>

</footer>
<!-- end Footer -->

<!-- ******************************************************************** -->
<!-- ************************* Javascript Files ************************* -->
<!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script>window.jQuery || document.write("<script src=\"/ficha/assets/js/vendors/jquery-1.9.1.min.js\"")</script>
	<script src="/ficha/assets/js/vendors/respond.min.js"></script>
	<script src="/ficha/assets/js/vendors/bootstrap.min.js" ></script>
	<script src="/ficha/assets/js/vendors/retina.js" ></script>
	<!-- Placeholder.js -->
	<!--[if lte IE 9]> <script src="/ficha/assets/js/vendors/placeholder.js" ></script> <script>Placeholder.init();</script> <![endif]-->
	<script src="/ficha/assets/js/vendors/owl.carousel.min.js" ></script>
	<script src="/ficha/assets/js/vendors/bootstrap-slider.js" ></script>
	<script src="/ficha/assets/js/vendors/jquery/jquery.galleriffic.js" ></script>
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/angular.js/1.6.1/angular.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/js/lightslider.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/1.3.9/js/lightgallery.min.js"></script>
	<script src="/ficha/assets/leaflet/leaflet.js" type="text/javascript"></script>
	<script src="/ficha/assets/js/angular.js?v=1.2" ></script>
	<script src="/ficha/assets/js/script.js?v=1.0" ></script>

</body>
</html>

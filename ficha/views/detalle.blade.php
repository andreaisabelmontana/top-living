<div class="header-bottom">
    <div class="container">

        <div class="row">
            <div class="col-md-3">
                <img src="{{ $asesor["inmo"]["logo"] }}" alt="{{ $asesor["inmo"]["name"] }}" class="logo-inmobiliaria pull-left">
            </div>

            <div class="col-sm-9">
                <h1 class="text-right">
                    {{ $clase->cletter($inmueble["type"]) }} en {{ strtolower($inmueble["biz"]) }} en {{ $clase->cletter($inmueble["city"]) }}
                    <br>
                    {{ $inmueble["codpro"] }}
                </h1>
            </div>
        </div>

    </div>
</div>
</header>
<!-- end Header -->


<!-- begin Content -->
<section>

    <div class="container">
        <div class="row">

            <div class="col-md-9 col-md-push-3">
                <div class="boxes single-property">
                    <div class="row">
                        <div class="col-md-12">

                            <div class="boxes-title">
                                <span><i class="icon-location"></i></span>
                                <h4>{{ $clase->cletter($inmueble["neighborhood"]) }}, {{ $inmueble["city"] }}</h4>
                            </div>

                            <div class="slide">
                                <div id="cover-photos">

                                    <ul id="imageGallery">
                                        @foreach($imagenes as $image)
                                            <li class="black-background" data-thumb="{{ $image }}" data-src="{{ $image }}">
                                                <img src="{{ $image }}" class="image-slider" />
                                            </li>
                                        @endforeach
                                    </ul>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">

                            <h2 id="price-tag">{{ $inmueble["price_format"] }}</h2>

                            <h5>Detalles</h5>
                            <ul class="details">
                                <li>
                                    <i class="icon-check"></i> Gestión: {{ $clase->cletter($inmueble["biz"]) }}
                                </li>
                                @if ($inmueble["administration"] > 0)
                                    <li>
                                        <i class="icon-check"></i> Administración: $ {{ number_format($inmueble["administration"], 0, '', '.') }}
                                    </li>
                                @endif
                                <li>
                                    <i class="icon-check"></i> Tipo: {{ $clase->cletter($inmueble["type"]) }}
                                </li>
                                <li>
                                    <i class="icon-check"></i> Barrio: {{ $clase->cletter($inmueble["neighborhood"]) }}
                                </li>
                                <li>
                                    <i class="icon-check"></i> Ciudad: {{ $clase->cletter($inmueble["city"]) }}
                                </li>
                                @if ($inmueble["bathrooms"] > 0)
                                    <li>
                                        <i class="icon-check"></i> Baños: {{ $inmueble["bathrooms"] }}
                                    </li>
                                @endif
                                @if ($inmueble["bedrooms"] > 0)
                                    <li>
                                        <i class="icon-check"></i> Habitaciones: {{ $inmueble["bedrooms"] }}
                                    </li>
                                @endif
                                @if ($inmueble["parking"] > 0)
                                    <li>
                                        <i class="icon-check"></i> Parqueaderos: {{ $inmueble["parking"] }}
                                    </li>
                                @endif
                                @if ($inmueble["area_cons"] > 0)
                                    <li>
                                        <i class="icon-check"></i> Área construida: {{ $inmueble["area_cons"] }} m<sup>2</sup>
                                    </li>
                                @endif
                                @if ($inmueble["area_lot"] > 0)
                                    <li>
                                        <i class="icon-check"></i> Área lote: {{ $inmueble["area_lot"] }} m<sup>2</sup>
                                    </li>
                                @endif
                                @if ($inmueble["build_year"] > 0)
                                    <li>
                                        <i class="icon-check"></i> Año construido: {{ $inmueble["build_year"] }}
                                    </li>
                                @endif

                                @if ($inmueble["rent"] != 0 && $inmueble["iva"] != 0)
                                    <li>
                                        <i class="icon-check"></i> IVA: {{ number_format((( $inmueble["iva"] / 100) * ( $inmueble["rent"] * 0.19)), 0, ",", ".") }}
                                    </li>
                                @endif

                            </ul>
                        </div>
                        <div class="col-md-8">

                            <h5>Descripción</h5>
                            <p>
                                {{ $inmueble["description"] }}
                            </p>

                            <p>
                                <div class="sharethis-inline-share-buttons"></div>
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="boxes-title">
                                <span><i class="icon-location"></i></span>
                                <h5>Mapa</h5>
                            </div>
                            <input id="latitude" type="hidden" value="{{ $inmueble["latitude"] }}">
                            <input id="longitude" type="hidden" value="{{ $inmueble["longitude"] }}">
                            <div ng-controller="Detalle" ng-init="detalle()">
                                <div id="map" style="height: 500px; width: 100%;"></div>
                            </div>
                            <p class="share hidden">
                                Comparte este inmueble:
                                <a href="http://facebook.com/sharer.php?u={{ $meta_url }}" onclick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=400,width=700');return false;" target="_blank" class="btn btn-social btn-social-facebook">Facebook</a>
                                <a href="http://twitter.com/home?status={{ strtolower($inmueble["type"]) }}%20en%20{{ strtolower($inmueble["biz"]) }}%20en%20{{ strtolower($inmueble["city"]) }}%20{{ $meta_url }}" onclick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=400,width=700');return false;" target="_blank" class="btn btn-social btn-social-twitter">Twitter</a>
                            </p>
                        </div>
                    </div>

                    @if ($inmueble["video"] != "")

                        <div class="row">
                            <div class="col-md-12">
                                <div class="boxes-title">
                                    <span><i class="icon-video"></i></span>
                                    <h5>Video</h5>
                                </div>
                                <div class="tab-pane" id="tab-video">
                                    <iframe src="<% '{!! $inmueble["video"] !!}' | trusurl %>" class="video" allowfullscreen="allowfullscreen"></iframe>
                                </div>
                            </div>
                        </div>

                    @endif

                </div>
            </div>
            <aside class="col-md-3 col-md-pull-9">

                <form class="filters">

                    <div class="panel-group boxes" id="accordion">

                        @if ($interiores == 1)
                            <div class="panel">
                                <div class="panel-heading">
                                    <div class="boxes-title">
                                        <span><i class="icon-resize-full"></i></span>
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" href="#collapseAmenities1">
                                                Características Interiores <i class="icon-down-open-mini"></i>
                                            </a>
                                        </h4>
                                    </div>
                                </div>
                                <div id="collapseAmenities1" class="panel-collapse collapse in">
                                    <div class="panel-body">
                                        @foreach($inmueble["amenities"] as $carac)
                                            @if ($carac["type"] == "1")
                                                <i class="icon-check"></i>
                                                {{ $carac["name"] }} <br>
                                            @endif
                                        @endforeach()
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($exteriores == 1)
                            <div class="panel">
                                <div class="panel-heading">
                                    <div class="boxes-title">
                                        <span><i class="icon-resize-full"></i></span>
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" href="#collapseAmenities2">
                                                Características Exteriores <i class="icon-down-open-mini"></i>
                                            </a>
                                        </h4>
                                    </div>
                                </div>
                                <div id="collapseAmenities2" class="panel-collapse collapse in">
                                    <div class="panel-body">
                                        @foreach($inmueble["amenities"] as $carac)
                                            @if ($carac["type"] == "2")
                                                <i class="icon-check"></i>
                                                {{ $carac["name"] }} <br>
                                            @endif
                                        @endforeach()
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($sector == 1)
                            <div class="panel">
                                <div class="panel-heading">
                                    <div class="boxes-title">
                                        <span><i class="icon-resize-full"></i></span>
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" href="#collapseAmenities3">
                                                Características del sector <i class="icon-down-open-mini"></i>
                                            </a>
                                        </h4>
                                    </div>
                                </div>
                                <div id="collapseAmenities3" class="panel-collapse collapse in">
                                    <div class="panel-body">
                                        @foreach($inmueble["amenities"] as $carac)
                                            @if ($carac["type"] == "3")
                                                <i class="icon-check"></i>
                                                {{ $carac["name"] }} <br>
                                            @endif
                                        @endforeach()
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($generales == 1)
                            <div class="panel">
                                <div class="panel-heading">
                                    <div class="boxes-title">
                                        <span><i class="icon-resize-full"></i></span>
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" href="#collapseAmenities4">
                                                Características generales <i class="icon-down-open-mini"></i>
                                            </a>
                                        </h4>
                                    </div>
                                </div>
                                <div id="collapseAmenities4" class="panel-collapse collapse in">
                                    <div class="panel-body">
                                        @foreach($inmueble["amenities"] as $carac)
                                            @if ($carac["type"] == "4")
                                                <i class="icon-check"></i>
                                                {{ $carac["name"] }} <br>
                                            @endif
                                        @endforeach()
                                    </div>
                                </div>
                            </div>
                        @endif



                        <div class="panel">
                            <div class="panel-heading">
                                <div class="boxes-title">
                                    <span><i class="icon-user"></i></span>
                                    <h4 class="panel-title">
                                        <a data-toggle="collapse" href="#collapseAgent">
                                            Agente <i class="icon-down-open-mini"></i>
                                        </a>
                                    </h4>
                                </div>
                            </div>
                            <div id="collapseAgent" class="panel-collapse collapse in">
                                <div class="panel-body">

                                    <img src="{{ $asesor["picture"] != null ? $asesor["picture"] : "/assets/img/asesor.png" }}" alt="{{ $asesor["name"] }} {{ $asesor["last_name"] }}" class="asesor-image">
                                    <h3 class="text-center">{{ $asesor["name"] }} {{ $asesor["last_name"] }}</h3> <br>
                                    <div class="text-center">
                                        @php($emails = explode("@", $asesor["email"]))
                                        @if (isset($asesor["email"]))
                                            {{ isset($emails[0]) ? $emails[0] : "" }} <br>
                                            {{ isset($emails[1]) ? "@" . $emails[1] : "" }} <br>
                                        @endif
                                    </div>
                                    <br>
                                    <i class="icon-phone"></i> {{ $asesor["phone"] }} <br>
                                    <i class="icon-mobile"></i> {{ $asesor["cell_phone"] }} <br>

                                </div>
                            </div>
                        </div>

                    </div>

                </form>

            </aside>
        </div>
    </div>

</section>
<!-- end Content -->

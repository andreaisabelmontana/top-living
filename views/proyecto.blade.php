<div class="gallery">
    <div id="cover-photos">

        <ul id="imageGallery">
            @foreach ($imagenes as $image)
                <li class="black-background" data-thumb="{{ $image }}" data-src="{{ $image }}">
                    <img src="{{ $image }}" style="max-width:100%; height:400px; border: 3px solid #fff;" class="object-fit-cover" />
                </li>
            @endforeach
        </ul>

    </div>
</div><!-- /.gallery -->


<div class="mkdf-container">
    <div class="mkdf-container-inner clearfix">
        <div class="mkdf-grid-row">
            <div class="mkdf-page-content-holder mkdf-grid-col-9">
                <div class="mkdf-property-single-outer">
                    <div class="mkdf-property-title-section">
                        <div class="mkdf-property-title-outer">
                            <div class="mkdf-property-title-inner">
                                <div class="mkdf-title-top">
                                    <div class="mkdf-property-title-left">
                                        <h2 style="font-size: 26px;">
                                            {{ $proyecto["name"] }}
                                        </h2>
                                        <h5 class="f24">
                                            {{ $proyecto["slogan"] }}
                                        </h5>

                                    </div>
                                    <div class="mkdf-property-title-right">
                                        <span class="referencia">
                                            <span class="">
                                                <b>Cod.</b> {{ $proyecto["code"] }}
                                            </span>
                                        </span>
                                    </div>
                                </div>
                                <div class="mkdf-title-bottom">

                                    <div class="carac-inm">
                                        <p>
                                            {!! $proyecto["description"] !!}
                                        </p>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mkdf-property-map mkdf-property-label-items-holder">
                        <div class="mkdf-property-map-label mkdf-property-label-style">
                            <h5 class="rojo">{{ $proyecto["neighborhood"] }} en {{ $clase->cletter($proyecto["city"]["name"]) }}</h5>
                        </div>
                        <div class="mkdf-property-map-items mkdf-property-items-style clearfix">
                            <div class="mkdf-property-map-object" ng-controller="Detalle" ng-init="detalle()">
                                <input type="hidden" id="latitude" value="{{ $proyecto["latitude"] }}">
                                <input type="hidden" id="longitude" value="{{ $proyecto["longitude"] }}">

                                <div id="mapa-detalle"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mkdf-property-features mkdf-property-label-items-holder">
                        <div class="mkdf-property-features-label mkdf-property-label-style">
                            <h5 class="rojo">
                                Tipos de inmueble
                            </h5>
                        </div>

                        @foreach ($proyecto["types"] as $type)
                            <div class="property_sidebar mt-5">
                                <div class="contact_agent sidebar-widget">
                                    <div class="agent_info">
                                        <h5 class="author_name">
                                            {{ $type["name"] }}
                                        </h5>
                                    </div>

                                    <p>
                                    <div class="row">
                                        <p>
                                            {!! $type["description"] !!}
                                        </p>
                                        <div class="col-md-6">
                                            <strong>Área</strong> {{ $type["area_cons"] }} m<sup>2</sup> - <strong>Área Privada</strong> {{ $type["private_area"] }} m<sup>2</sup>
                                        </div>
                                        <div class="col-md-6">

                                        </div>
                                        <div class="col-md-6">
                                            <strong>Precio mínimo</strong> $ {{ number_format($type["min_price"], 0, ",", ".") }} - <strong>Precio máximo</strong> $ {{ number_format($type["max_price"], 0, ",", ".") }}
                                        </div>
                                        <div class="col-md-6">

                                        </div>
                                    </div>
                                    </p>
                                </div>
                            </div>
                        @endforeach

                    </div>

                </div>
            </div>

            <div class="mkdf-sidebar-holder mkdf-grid-col-3" style="width:25%">
                <aside class="mkdf-sidebar">


                    <div class="widget mkdf-contact-property-widget">
                        <div class="mkdf-contact-holder">
                            <img src="/assets/img/inicio.png" width="100%">
                            <div class="mkdf-widget-title-holder">
                                <div class="atributos-broker azul">
                                    Contacto:
                                </div>
                                <span class="azul">+57 310 889 1989 </span>
                                <span class="azul">comercial@topliving.com.co</span><br><br>
                                <div class="derecha">
                                    <a href="/proyectos" class="rojo">
                                        Ver más proyectos
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="widget mkdf-contact-property-widget">
                        <div class="mkdf-contact-holder">
                            <div class="atributos-inm">
                                <b>Precio desde: </b> <span>${{ number_format($proyecto["min_price"], 0, ",", ".") }} </span>
                            </div>
                            <div class="atributos-inm">
                                <b>Precio hasta: </b><span>${{ number_format($proyecto["max_price"], 0, ",", ".") }} </span>
                            </div>
                            <div class="atributos-inm">
                                <b>Área desde: </b><span>{{ $proyecto["min_area"] }} m<sup>2</sup> </span>
                            </div>
                            <div class="atributos-inm">
                                <b>Área hasta: </b><span>{{ $proyecto["max_area"] }} m<sup>2</sup> </span>
                            </div>
                            <div class="atributos-inm">
                                <b>Estrato: </b><span>{{ $proyecto["stratum"] }}</span>
                            </div>
                            <div class="atributos-inm">
                                <b>Dirección: </b><span>{{ $proyecto["address"] }}</span>
                            </div>
                        </div>

                    </div>

                </aside>
            </div>

        </div>
    </div>
</div>

<!-- Modal -->
<div id="modalAgendar" class="modalDialog" role="dialog">
    <div>
        <a href="#close" title="Close" class="close">X</a>
        <h2>Agendar visita</h2>
        <p>
        <div role="form" class="wpcf7" id="wpcf7-f4-p117-o2" lang="en-US" dir="ltr">
            <div class="screen-reader-response"></div>
            <form id="form-contacto" method="post" class="wpcf7-form">

                <input type="hidden" name="category" value="3">
                <input type="hidden" name="codpro" value="{{ $proyecto["code"] }}">
                <input type="hidden" name="remoteip" value="{!! $_SERVER["REMOTE_ADDR"] !!}">
                <input type="hidden" name="remoteurl" value="{!! (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] === "on" ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]" !!}">

                <p>
                    <label> Nombre*<br>
                        <span class="wpcf7-form-control-wrap your-name">
                            <input type="text" name="name" value="" size="40" class="wpcf7-form-control wpcf7-text" required>
                        </span>
                    </label>
                </p>
                <p>
                    <label> Email*
                        <br>
                        <span class="wpcf7-form-control-wrap your-email">
                            <input type="email" name="email" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-email" required>
                        </span>
                    </label>
                </p>
                <p>
                    <label> Teléfono<br>
                        <span class="wpcf7-form-control-wrap your-subject">
                            <input type="text" name="phone" value="" size="40" class="wpcf7-form-control wpcf7-text">
                        </span>
                    </label>
                </p>
                <p>
                    <label> Mensaje<br>
                        <span class="wpcf7-form-control-wrap your-message">
                            <textarea name="message" cols="40" rows="10" class="wpcf7-form-control wpcf7-textarea" required></textarea>
                        </span>
                    </label>
                </p>
                <p>
                    <input type="submit" value="Agendar visita" class="wpcf7-form-control wpcf7-submit">
                </p>
                <p>
                <h4 class="enviando">Enviando...</h4>
                <h4 class="enviado">Mensaje enviado exitosamente.</h4>
                </p>
            </form>
        </div>
        </p>
    </div>
</div>

<pre>
    {{-- {!! print_r($proyecto) !!} --}}
</pre>

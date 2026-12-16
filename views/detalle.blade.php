<div class="gallery">
    <div id="cover-photos">

        <ul id="imageGallery">
            @foreach($imagenes as $image)
                <li class="black-background" data-thumb="{{ $image }}" data-src="{{ $image }}">
                    <img src="{{ $image }}" style="max-width:100%; height:400px; border: 3px solid #fff;" class="object-fit-cover"/>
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
                                            {{ $clase->cletter($inmueble["type"]) }} en {{ $clase->cletter($inmueble["biz"]) }} en {{ $clase->cletter($inmueble["neighborhood"]) }}, {{ $clase->cletter($inmueble["city"]) }}
                                        </h2>
                                    </div>
                                    <div class="mkdf-property-title-right">
                                        <span class="referencia">
                                            <span class="">
                                                <b>Cod.</b> {{ $inmueble["codpro"] }}
                                            </span>
                                        </span>
                                    </div>
                                </div>
                                <div class="mkdf-title-bottom">

                                    <div class="carac-inm">
                                        <img src="/assets/img/casa-detalle.png" width="35px">&nbsp; {{ $inmueble["bedrooms"] }} &nbsp;
                                        <img src="/assets/img/area.png" width="35px"> &nbsp; {{ $inmueble["area_cons"] }}m&sup2; &nbsp;
                                        <img src="/assets/img/parqueadero.png" width="35px"> &nbsp; {{ $inmueble["parking"] }} &nbsp;
                                    </div>
                                    <h5 class="rojo f24">
                                        {{ $inmueble["price_format"] }}
                                    </h5>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mkdf-property-description mkdf-property-label-items-holder">
                        <div class="mkdf-property-description-label mkdf-property-label-style">

                            <h5 class="rojo">
                                Descripción del inmueble
                            </h5>
                        </div>
                        <div class="mkdf-property-description-items mkdf-property-items-style clearfix">
                            {!! $inmueble["description"] !!}
                        </div>
                    </div>


                    <div class="mkdf-property-features mkdf-property-label-items-holder">
                        <div class="mkdf-property-features-label mkdf-property-label-style">
                            <h5 class="rojo">
                                Características
                            </h5>
                        </div>
                        <div class="mkdf-property-feature-items mkdf-property-items-style clearfix">
                            <div class="mkdf-grid-row">

                                @php($amoblado = "No")

                                @foreach ($inmueble["amenities"] as $caract)
                                    <div class="mkdf-grid-col-4">
                                        <div class="mkdf-feature mkdf-feature-active">
                                            <i class="fa fa-check rojo" aria-hidden="true"></i>
                                            <span class="mkdf-feature-name">
                                                {{ $caract["name"] }}
                                            </span>
                                        </div>
                                    </div>

                                    @if ($caract["id"] == 19)
                                        @php($amoblado = "Si")
                                    @endif
                                @endforeach

                            </div>
                        </div>
                    </div>
                    <div class="mkdf-property-map mkdf-property-label-items-holder">
                        <div class="mkdf-property-map-label mkdf-property-label-style">
                            <h5 class="rojo">Ubicación</h5>
                        </div>
                        <div class="mkdf-property-map-items mkdf-property-items-style clearfix">
                            <div class="mkdf-property-map-object" ng-controller="Detalle" ng-init="detalle()">
                                <input type="hidden" id="latitude" value="{{ $inmueble["latitude"] }}">
                                <input type="hidden" id="longitude" value="{{ $inmueble["longitude"] }}">
                                {{-- <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d15959.183312968535!2d-78.48655964999999!3d-0.19238725!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1ses-419!2sec!4v1590503215765!5m2!1ses-419!2sec" width="100%" height="350" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe> --}}
                                <div id="mapa-detalle"></div>
                            </div>

                        </div>
                    </div>

                    @if ($inmueble["video"] != "")
                        <div class="mkdf-property-video mkdf-property-label-items-holder">
                            <div class="mkdf-property-video-label mkdf-property-label-style">
                                <h5 class="rojo">Video</h5>
                            </div>
                            <div class="mkdf-property-video-items mkdf-property-items-style clearfix">
                                <iframe width="100%" height="315" src="<% '{{ $inmueble["video"] }}' | trusurl %>" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                        </div>
                    @endif


                    <div class="mkdf-property-related-posts-holder">
                        <div class="mkdf-property-related-posts-title">
                            <h5 class="rojo">
                                También te puede interesar
                            </h5>
                        </div>
                        <div class="mkdf-property-related-posts">
                            <div class="mkdf-property-list-holder mkdf-pl-gallery mkdf-pl-layout-standard  mkdf-tiny-space mkdf-pl-no-map      mkdf-pl-active-filter-hidden mkdf-pl-properties-found mkdf-pl-four-columns mkdf-pl-pag-no-pagination">
                                <div class="mkdf-property-list-items-part">
                                    <div class="mkdf-pl-inner mkdf-outer-space  clearfix">

                                        @foreach ($similares["data"] as $similar)

                                            @if ($similar["codpro"] != $inmueble["codpro"])
                                                <article class="mkdf-pl-item mkdf-item-space property type-property status-publish has-post-thumbnail hentry property-type-building property-feature-ac-heating property-feature-balcony property-feature-dishwasher property-feature-elevator property-feature-fitness-center property-feature-granite-countertops property-feature-laundry-facilities property-feature-modern-kitchen property-feature-pool property-feature-storage-units property-feature-walk-in-closets property-feature-washerdryer property-status-for-rent property-county-california property-city-san-diego property-neighborhood-mid-city property-tag-colorful property-tag-comfortable property-tag-cost-effective property-tag-design property-tag-interior property-tag-listing property-tag-modern property-tag-spacious mkdf-init">
                                                    <div class="mkdf-pl-item-inner">
                                                        <div class="mkdf-item-top-section">
                                                            <div class="mkdf-pli-image">
                                                                <img height="250px" src="{{ $similar["image"] != "" ? $similar["image"] : "/assets/img/sinfoto.png" }}" class="attachment-full size-full wp-post-image object-fit-cover" alt="{{ $similar["type"] }} en {{ $similar["biz"] }}">
                                                            </div>
                                                            <div class="mkdf-item-top-section-content">
                                                                <div class="mkdf-item-top-section-content-inner">

                                                                    <div class="mkdf-item-info-bottom">

                                                                        <div class="mkdf-item-info-bottom-right">
                                                                            <span class="mkdf-property-price">
                                                                                <span class="mkdf-property-price-label">$</span><span class="mkdf-property-price-value">{{ str_replace("$ ", "", $similar["price_format"]) }}</span>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="mkdf-item-bottom-section">
                                                            <div class="mkdf-item-bottom-section-content">
                                                                <h5 itemprop="name" class="mkdf-pli-title entry-title">
                                                                </h5>
                                                                <div class="mkdf-item-address">
                                                                    <span class="mkdf-item-city">{{ $similar["neighborhood"] }}</span>
                                                                    <span class="mkdf-item-dash">–</span>
                                                                    <span class="mkdf-item-city">{{ $clase->cletter($similar["city"]) }}</span>
                                                                    <span class="mkdf-item-city"></span>
                                                                </div>
                                                                <div class="mkdf-item-info">
                                                                    <span class="mkdf-item-size">{{ $similar["area_cons"] }} m<sup>2</sup></span>
                                                                    &nbsp;
                                                                    <span class="mkdf-item-icon"><i class="fa fa-bed"></i></span>
                                                                    <span class="mkdf-item-structure">{{ $similar["bedrooms"] }}</span>
                                                                    &nbsp;
                                                                    <span class="mkdf-item-icon"><i class="fa fa-bath"></i></span>
                                                                    <span class="mkdf-item-structure">{{ $similar["bathrooms"] }}</span>
                                                                    &nbsp;
                                                                    <span class="mkdf-item-icon"><i class="fa fa-car"></i></span>
                                                                    <span class="mkdf-item-structure">{{ $similar["bedrooms"] }}</span>
                                                                    &nbsp;Cod. {{ $similar["codpro"] }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <a itemprop="url" class="mkdf-pli-link mkdf-block-drag-link" href="/inmuebles/{{ $clase->replacespacios($similar["type"]) }}-en-{{ $clase->replacespacios($similar["biz"]) }}-en-{{ $clase->replacespacios($similar["neighborhood"]) }}/{{ $similar["codpro"] }}" target="_self"></a>
                                                    </div>
                                                </article>
                                            @endif
                                        @endforeach


                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @php($asesor = $inmueble["broker"][0])
            <div class="colagendar mkdf-sidebar-holder mkdf-grid-col-3">
                <aside class="mkdf-sidebar">
                    <br>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         <center>
                        <a href="#modalAgendar" class="btnagendar openModal mkdf-btn mkdf-btn-solid">
                            Agendar visita
                        </a>
                        <br><br>
                        <a href="{{ $meta_url2 }}" class="btnagendar openModal mkdf-btn mkdf-btn-solid" target="_blank">
                            Ficha inmueble
                        </a>
                    </center>
                    <br>
                    <div class="sharethis-inline-share-buttons"></div>
                    <br>
                    <div class="widget mkdf-contact-property-widget">
                        <div class="mkdf-contact-holder">
                            <img src="{{ $asesor["picture"] != "" ? $asesor["picture"] : "/assets/img/sinfoto.png" }}" width="100%">
                            <div class="mkdf-widget-title-holder">

                                <div class="atributos-broker azul">
                                    {{ $asesor["name"] }} {{ $asesor["last_name"] }}
                                </div>
                                <span class="azul">
                                    {{ $asesor["department"] }}
                                </span><br><br>
                                <div class="atributos-broker azul">
                                    Contacto:
                                </div>
                                <span class="azul">+57 {{ $asesor["movil_phone"] }}</span>
                                <span class="azul">{{ $asesor["email"] }}</span><br><br>
                                <div class="derecha">
                                    <a href="/busqueda/pagina/1/agente/{{ $asesor["code"] }}" class="rojo">
                                        Ver más propiedades de {{ $asesor["name"] }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </aside>
            </div>

            <div class="mkdf-sidebar-holder mkdf-grid-col-3">
                <aside class="mkdf-sidebar">

                    <div class="widget mkdf-contact-property-widget">
                        <div class="mkdf-contact-holder">
                            <div class="atributos-inm">
                                <b>Amoblamiento:</b><span> {{ $amoblado }}</span>
                            </div>
                            <div class="atributos-inm">
                                <b>Habitaciones:</b><span> {{ $inmueble["bedrooms"] }}</span>
                            </div>
                            <div class="atributos-inm">
                                <b>Baños:</b><span> {{ $inmueble["bathrooms"] }}</span>
                            </div>
                            <div class="atributos-inm">
                                <b>Parqueadero:</b><span> {{ $inmueble["parking"] }}</span>
                            </div>
                            <div class="atributos-inm">
                                <b>Área:</b><span> {{ $inmueble["area_cons"] }}m&sup2;</span>
                            </div>
                            <div class="atributos-inm">
                                <b>Año construido:</b><span> {{ $inmueble["build_year"] }}</span>
                            </div>
                            <div class="atributos-inm">
                                <b>Administración:</b><span> $ {{ number_format($inmueble["administration"], 0, ",", ".") }}</span>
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
                    <input type="hidden" name="codpro" value="{{ $inmueble["codpro"] }}">
                    <input type="hidden" name="remoteip" value="{!! $_SERVER["REMOTE_ADDR"] !!}">
                    <input type="hidden" name="remoteurl" value="{!! (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]" !!}">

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

<div class="mkdf-content">
    <div class="mkdf-content-inner">
        <div class="mkdf-full-width">
            <div class="mkdf-full-width-inner">
                <div class="mkdf-grid-row">
                    <div class="mkdf-page-content-holder mkdf-grid-col-12">
                        <div class="vc_row wpb_row vc_row-fluid">
                            <div class="wpb_column vc_column_container vc_col-sm-12">
                                <div class="vc_column-inner">
                                    <div class="wpb_wrapper">
                                        <div class="mkdf-property-list-holder mkdf-pl-gallery mkdf-pl-layout-standard  mkdf-small-space mkdf-pl-with-map mkdf-pl-with-filter mkdf-pl-active-filter-hidden mkdf-pl-properties-found mkdf-pl-four-columns mkdf-pl-pag-no-pagination" data-type="gallery" data-item-layout="standard" data-number-of-columns="4" data-space-between-items="small" data-number-of-items="20" data-enable-fixed-proportions="no" data-image-proportions="full" data-hide-active-filter="yes" data-order-by="menu_order" data-order="ASC" data-title-tag="h5" data-pagination-type="no-pagination" data-property-slider-on="no" data-enable-loop="yes" data-enable-autoplay="yes" data-slider-speed="5000" data-slider-speed-animation="600" data-enable-navigation="no" data-enable-map="yes" data-enable-filter="yes" data-enable-pagination="no" data-max-num-pages="2" data-next-page="2">
                                            <div class="mkdf-property-list-map-part" ng-controller="Filtro">
                                                <div class="" ng-init="filtrados(50, '{{ $filtro }}')">
                                                    <div id="mapa"></div>
                                                </div>
                                            </div>
                                            <div class="mkdf-property-list-items-part" ng-controller="Filtro">
                                                <div class="mkdf-property-list-filter-part">
                                                    <div class="mkdf-filter-row mkdf-filter-section-st">
                                                        <div class="mkdf-filter-section mkdf-filter-section-3 mkdf-section-status">
                                                            <select id="gestionfiltro" class="selectr">
                                                                <option value="">Todas las propiedades</option>
                                                                <option value="arriendo" {{ $gestion == 1 ? "selected" : "" }}>Arriendo</option>
                                                                <option value="venta" {{ $gestion == 2 ? "selected" : "" }}>Venta</option>
                                                            </select>
                                                        </div>

                                                        <input type="hidden" id="tipofiltro" value="{{ $clase->replacespacios($tiposs) }}">
                                                        <input type="hidden" id="agente" value="{{ $agente }}">

                                                        <div class="mkdf-filter-section mkdf-filter-section-9 mkdf-section-type">
                                                            <div class="mkdf-filter-type-holder" data-default-type="" data-type="">
                                                                <div class="mkdf-property-type-list-holder mkdf-tiny-space  mkdf-ptl-six-columns">
                                                                    <ul class="mkdf-ptl-inner mkdf-outer-space clearfix">
                                                                        <li class="mkdf-ptl-item mkdf-item-space" data-id="19">
                                                                            <div class="mkdf-ptl-item-inner">
                                                                                <div class="mkdf-ptl-item-image">
                                                                                    <span class="mkdf-taxonomy-image">
                                                                                        <img src="/assets/img/apartamento2.png" alt="Taxonomy Custom Icon">
                                                                                    </span>
                                                                                </div>
                                                                                <div class="mkdf-ptl-item-title" id="resaltaapt">
                                                                                    Apartamento
                                                                                </div>
                                                                                <a itemprop="url" class="mkdf-ptl-item-link" id="apartamento" target="_self"></a>
                                                                            </div>
                                                                        </li>
                                                                        <li class="mkdf-ptl-item mkdf-item-space" data-id="20">
                                                                            <div class="mkdf-ptl-item-inner">
                                                                                <div class="mkdf-ptl-item-image">
                                                                                    <span class="mkdf-taxonomy-image">
                                                                                        <img src="/assets/img/casa.png" alt="Taxonomy Custom Icon">
                                                                                    </span>
                                                                                </div>
                                                                                <div class="mkdf-ptl-item-title" id="resaltacasa">
                                                                                    Casa
                                                                                </div>
                                                                                <a itemprop="url" class="mkdf-ptl-item-link" id="casa" target="_self"></a>
                                                                            </div>
                                                                        </li>
                                                                        <li class="mkdf-ptl-item mkdf-item-space" data-id="21">
                                                                            <div class="mkdf-ptl-item-inner">
                                                                                <div class="mkdf-ptl-item-image">
                                                                                    <span class="mkdf-taxonomy-image">
                                                                                        <img src="/assets/img/local.png" alt="Taxonomy Custom Icon">
                                                                                    </span>
                                                                                </div>
                                                                                <div class="mkdf-ptl-item-title" id="resaltalocal">
                                                                                    Local
                                                                                </div>
                                                                                <a itemprop="url" class="mkdf-ptl-item-link" id="local" target="_self"></a>
                                                                            </div>
                                                                        </li>
                                                                        <li class="mkdf-ptl-item mkdf-item-space" data-id="22">
                                                                            <div class="mkdf-ptl-item-inner">
                                                                                <div class="mkdf-ptl-item-image">
                                                                                    <span class="mkdf-taxonomy-image">
                                                                                        <img src="/assets/img/oficina.png" alt="Taxonomy Custom Icon"></span>
                                                                                </div>
                                                                                <div class="mkdf-ptl-item-title" id="resaltaofi">
                                                                                    Oficina
                                                                                </div>
                                                                                <a itemprop="url" class="mkdf-ptl-item-link" id="oficina" target="_self"></a>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="mkdf-filter-row mkdf-filter-section-csp">
                                                        <div class="mkdf-filter-section mkdf-filter-section-3 mkdf-section-city">
                                                            <div class="mkdf-filter-city-holder" data-default-city="" data-city="">
                                                                <label for="mkdf-filter-city">Seleccionar ciudad</label>
                                                                <select id="ciudadfiltro" class="selectr" tabindex="-1" aria-hidden="true">

                                                                    <option value="">Seleccionar ciudad</option>

                                                                    @if ($ciudades != null)
                                                                        @foreach ($ciudades["data"] as $ciudad)
                                                                            <option value="{{ $clase->replacespacios($ciudad["name"]) }}" {{ isset($ciudads) && $ciudads == $ciudad["code"] ? "selected" : "" }}>
                                                                                {{ $clase->cletter($ciudad["name"]) }}
                                                                            </option>
                                                                        @endforeach
                                                                    @endif

                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="mkdf-filter-section mkdf-filter-section-45 mkdf-section-size">
                                                            <div class="mkdf-filter-size-holder">
                                                                <label>Área</label>
                                                                <div class="mkdf-inputs-holder clearfix">
                                                                    <span class="mkdf-input-min-size">
                                                                        <input type="text" class="mkdf-min-size" id="areamin" placeholder="Min" value="{{ $areamin }}">
                                                                    </span>
                                                                    <span class="mkdf-input-max-size">
                                                                        <input type="text" class="mkdf-max-size" id="areamax" placeholder="Max" value="{{ $areamax }}">
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="mkdf-filter-section mkdf-filter-section-45 mkdf-section-size">
                                                            <div class="mkdf-filter-size-holder">
                                                                <label>Precio</label>
                                                                <div class="mkdf-inputs-holder clearfix">
                                                                    <span class="mkdf-input-min-size">
                                                                        <input type="text" class="mkdf-min-size price_input" id="preciomin" placeholder="Min $" value="{{ $preciomin }}">
                                                                    </span>
                                                                    <span class="mkdf-input-max-size">
                                                                        <input type="text" class="mkdf-max-size price_input" id="preciomax" placeholder="Max $" value="{{ $preciomax }}">
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="mkdf-filter-row mkdf-filter-section-sf">
                                                        <div class="mkdf-filter-section mkdf-filter-section-3 mkdf-section-spec">
                                                            <div class="mkdf-filter-specification-holder">
                                                                <div class="mkdf-quantity-buttons quantity">
                                                                    <label for="mkdf-specification-bedrooms">Habitaciones</label>
                                                                    <span class="mkdf-quantity-wrapper">
                                                                        <i class="mkdf-spec-quantity-minus fa fa-minus" id="less_bedrooms"></i>
                                                                        <input type="number" id="habitacionesfiltro" class="input-text qty text mkdf-spec-quantity-input" step="1" min="0" max="10" size="2" value="{{ $minhabitaciones != null ? $minhabitaciones : 0 }}">
                                                                        <i class="mkdf-spec-quantity-plus fa fa-plus" id="more_bedrooms"></i>
                                                                    </span>
                                                                </div>
                                                                <div class="mkdf-quantity-buttons quantity">
                                                                    <label for="mkdf-specification-bathrooms">Baños</label>
                                                                    <span class="mkdf-quantity-wrapper">
                                                                        <i class="mkdf-spec-quantity-minus fa fa-minus" id="less_bathrooms"></i>
                                                                        <input id="banosfiltro" type="number" class="input-text qty text mkdf-spec-quantity-input" step="1" min="0" max="10" size="2" value="{{ $minbanos != null ? $minbanos : 0 }}">
                                                                        <i class="mkdf-spec-quantity-plus fa fa-plus" id="more_bathrooms"></i>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="mkdf-filter-section mkdf-filter-section-9 mkdf-section-features" ng-init=addAmenities(0)>
                                                            <input type="hidden" id="amenities" value="{{ $amenities }}">
                                                            <div class="mkdf-filter-features-holder">
                                                                <div class="mkdf-filter-features-wrapper clearfix">
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("1", explode(",", $amenities)) ? "checked" : "" }} value="1" ng-click="addAmenities(1)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-33">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Aire Acondicionado
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("327", explode(",", $amenities)) ? "checked" : "" }} value="327" ng-click="addAmenities(327)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-37">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Remodelado
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("282", explode(",", $amenities)) ? "checked" : "" }} value="282" ng-click="addAmenities(282)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-109">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Iluminación natural
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("19", explode(",", $amenities)) ? "checked" : "" }} value="19" ng-click="addAmenities(19)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-109">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Amoblado
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("164", explode(",", $amenities)) ? "checked" : "" }} value="164" ng-click="addAmenities(164)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-44">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Parqueadrero
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("129", explode(",", $amenities)) ? "checked" : "" }} value="129" ng-click="addAmenities(129)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-34">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Chimenea
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("180", explode(",", $amenities)) ? "checked" : "" }} value="180" ng-click="addAmenities(180)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-28">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Closet
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("32", explode(",", $amenities)) ? "checked" : "" }} value="32" ng-click="addAmenities(32)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-45">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Balcón
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("13", explode(",", $amenities)) ? "checked" : "" }} value="13" ng-click="addAmenities(13)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-30">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Asensor
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("178", explode(",", $amenities)) ? "checked" : "" }} value="178" ng-click="addAmenities(178)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-38">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Servicio de Lavandería
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("17", explode(",", $amenities)) ? "checked" : "" }} value="17" ng-click="addAmenities(17)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-40">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Piscina
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("101", explode(",", $amenities)) ? "checked" : "" }} value="101" ng-click="addAmenities(101)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-27">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Cancha de tenis
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("283", explode(",", $amenities)) ? "checked" : "" }} value="283" ng-click="addAmenities(283)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-29">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Salón de Reuniones
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("10", explode(",", $amenities)) ? "checked" : "" }} value="10" ng-click="addAmenities(10)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-32">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Terraza
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("11", explode(",", $amenities)) ? "checked" : "" }} value="11" ng-click="addAmenities(11)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-110">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Depósito
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("103", explode(",", $amenities)) ? "checked" : "" }} value="103" ng-click="addAmenities(103)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-31">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Gym
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("243", explode(",", $amenities)) ? "checked" : "" }} value="243" ng-click="addAmenities(243)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-35">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Valet Parking
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("269", explode(",", $amenities)) ? "checked" : "" }} value="269" ng-click="addAmenities(269)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-36">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Wifi en áreas comunes
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                    <div class="mkdf-feature-item">
                                                                        <input type="checkbox" class="mkdf-feature-cb" name="amenities[]" {{ in_array("115", explode(",", $amenities)) ? "checked" : "" }} value="115" ng-click="addAmenities(115)">
                                                                        <label class="mkdf-checkbox-label" for="mkdf-feature-43">
                                                                            <span class="mkdf-label-view"></span>
                                                                            <span class="mkdf-label-text">
                                                                                Portería
                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="mkdf-filter-row mkdf-filter-section-action">
                                                        <button type="submit" class="mkdf-btn mkdf-btn-medium mkdf-btn-solid mkdf-property-filter-button" ng-click="cambiozona()">
                                                            <span class="mkdf-btn-text">Filtros</span>
                                                        </button>
                                                        <button type="submit" class="mkdf-btn mkdf-btn-medium mkdf-btn-solid2 mkdf-property-filter-button">
                                                            <span class="mkdf-btn-text">limpiar</span>
                                                        </button>

                                                    </div>
                                                </div>
                                                <div class="mkdf-pl-filter-loading">
                                                    <div class="mkdf-pl-loading-bounce1"></div>
                                                    <div class="mkdf-pl-loading-bounce2"></div>
                                                    <div class="mkdf-pl-loading-bounce3"></div>
                                                </div>
                                                <div class="mkdf-pl-inner mkdf-outer-space  clearfix">

                                                    @if ($inmuebles != null && isset($inmuebles["data"]))
                                                        @foreach ($inmuebles["data"] as $inmueble)
                                                            <article class="mkdf-pl-item mkdf-item-space property type-property status-publish has-post-thumbnail hentry property-type-building property-feature-ac-heating property-feature-balcony property-feature-dishwasher property-feature-elevator property-feature-fitness-center property-feature-granite-countertops property-feature-laundry-facilities property-feature-modern-kitchen property-feature-pool property-feature-storage-units property-feature-walk-in-closets property-feature-washerdryer property-status-for-rent property-county-california property-city-san-diego property-neighborhood-mid-city property-tag-colorful property-tag-comfortable property-tag-cost-effective property-tag-design property-tag-interior property-tag-listing property-tag-modern property-tag-spacious mkdf-init" id="394">
                                                                <div class="mkdf-pl-item-inner">
                                                                    <div class="mkdf-item-top-section">
                                                                        <div class="mkdf-pli-image">
                                                                            <img height="250px" src="{{ $inmueble["image1"] != "" ? $inmueble["image1"] : "/assets/img/sinfoto.png" }}" class="attachment-full size-full wp-post-image object-fit-cover" alt="{{ $inmueble["type"] }} en {{ $inmueble["biz"] }}">
                                                                        </div>
                                                                        <div class="mkdf-item-top-section-content">
                                                                            <div class="mkdf-item-top-section-content-inner">

                                                                                <div class="mkdf-item-info-bottom">

                                                                                    <div class="mkdf-item-info-bottom-right">
                                                                                        <span class="mkdf-property-price">
                                                                                            <span class="mkdf-property-price-label">$</span><span class="mkdf-property-price-value">{{ str_replace("$ ", "", $inmueble["price_format"]) }}</span>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="mkdf-item-bottom-section">
                                                                        <div class="mkdf-item-bottom-section-content">
                                                                            <h5 itemprop="name" class="mkdf-pli-title entry-title">
                                                                                <!--<a itemprop="url" href="" target="_self">
                     {{ $inmueble["type"] }}
                    </a>-->
                                                                            </h5>
                                                                            <div class="mkdf-item-address">
                                                                                <span class="mkdf-item-city">{{ $inmueble["neighborhood"] }}</span>
                                                                                <span class="mkdf-item-dash">–</span>
                                                                                <span class="mkdf-item-city">{{ $clase->cletter($inmueble["city"]) }}</span>
                                                                                <span class="mkdf-item-city"></span>
                                                                            </div>
                                                                            <div class="mkdf-item-info">
                                                                                <span class="mkdf-item-size">{{ $inmueble["area_cons"] }} m<sup>2</sup></span>
                                                                                &nbsp;
                                                                                <span class="mkdf-item-icon"><i class="fa fa-bed"></i></span>
                                                                                <span class="mkdf-item-structure">{{ $inmueble["bedrooms"] }}</span>
                                                                                &nbsp;
                                                                                <span class="mkdf-item-icon"><i class="fa fa-bath"></i></span>
                                                                                <span class="mkdf-item-structure">{{ $inmueble["bathrooms"] }}</span>
                                                                                &nbsp;
                                                                                <span class="mkdf-item-icon"><i class="fa fa-car"></i></span>
                                                                                <span class="mkdf-item-structure">{{ $inmueble["bedrooms"] }}</span>
                                                                                &nbsp;Cod. {{ $inmueble["codpro"] }}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <a itemprop="url" class="mkdf-pli-link mkdf-block-drag-link" href="/inmuebles/{{ $clase->replacespacios($inmueble["type"]) }}-en-{{ $clase->replacespacios($inmueble["biz"]) }}-en-{{ $clase->replacespacios($inmueble["neighborhood"]) }}/{{ $inmueble["codpro"] }}" target="_self"></a>
                                                                </div>
                                                            </article>
                                                        @endforeach
                                                    @endif

                                                </div>
                                                <br><br>

                                                @if ($inmuebles != null && isset($inmuebles["data"]))
                                                    @if ($inmuebles["current_page"] > 1)
                                                        <a href="" ng-click="cambiozona({{ $inmuebles["current_page"] - 1 }})">
                                                            <span class="paginador">
                                                                < Anterior</span>
                                                        </a>

                                                        <a href="" ng-click="cambiozona({{ $inmuebles["current_page"] - 1 }})">
                                                            <span class="paginador"> {{ $inmuebles["current_page"] - 1 }} </span>
                                                        </a>
                                                    @endif

                                                    <a href="#">
                                                        <span class="paginador"> {{ $inmuebles["current_page"] }} </span>
                                                    </a>

                                                    @if ($inmuebles["current_page"] != $inmuebles["last_page"])
                                                        <a href="" ng-click="cambiozona({{ $inmuebles["current_page"] + 1 }})">
                                                            <span class="paginador"> {{ $inmuebles["current_page"] + 1 }} </span>
                                                        </a>

                                                        <a href="" ng-click="cambiozona({{ $inmuebles["current_page"] + 1 }})">
                                                            <span class="paginador">Siguiente > </span>
                                                        </a>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

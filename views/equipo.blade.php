<div class="mkdf-content bggray">
    <div class="mkdf-content-inner">
        <div class="mkdf-full-width">
            <div class="mkdf-full-width-inner">
                <div class="mkdf-grid-row">
                    <div class="mkdf-page-content-holder mkdf-grid-col-12">
                        <div class="vc_row wpb_row vc_row-fluid">
                            <div class="wpb_column vc_column_container vc_col-sm-12">
                                <div class="vc_column-inner">
                                    <div class="wpb_wrapper">
                                        <img src="/assets/img/topequipo.jpg">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="mkdf-row-grid-section2">
                    <div class="vc_row wpb_row vc_row-fluid vc_custom_1510663890975">
                        <div class="wpb_column vc_column_container vc_col-sm-12">
                            <div class="equipomg vc_column-inner vc_custom_1510059191758">
                                <div class="wpb_wrapper">
                                    <br><br><br><br>
                                    <div class="mkdf-property-list-holder mkdf-pl-gallery mkdf-pl-layout-standard  mkdf-normal-space mkdf-pl-no-map mkdf-pl-active-filter-hidden mkdf-pl-properties-found mkdf-pl-four-columns2 mkdf-pl-pag-no-pagination" data-type="gallery" data-item-layout="standard" data-number-of-columns="3" data-space-between-items="normal" data-number-of-items="12" data-enable-fixed-proportions="no" data-image-proportions="square" data-hide-active-filter="yes" data-order-by="date" data-order="ASC" data-title-tag="h5" data-pagination-type="no-pagination" data-property-slider-on="no" data-enable-loop="yes" data-enable-autoplay="yes" data-slider-speed="5000" data-slider-speed-animation="600" data-enable-navigation="no" data-enable-map="no" data-enable-filter="no" data-enable-pagination="no" data-max-num-pages="2" data-next-page="2">
                                        <div class="equipor mkdf-property-list-items-part" id="equipoc">

                                            <div class="equipo40 mkdf-pl-inner mkdf-outer-space  clearfix">

                                                <article style="width: 100%; padding-right:25px;" class="mkdf-pl-item mkdf-item-space  post-901 property type-property status-publish has-post-thumbnail hentry property-type-shop property-feature-ac-heating property-feature-dishwasher property-feature-elevator property-feature-granite-countertops property-feature-modern-kitchen property-feature-pet-friendly property-feature-storage-units property-feature-valet-parking property-feature-wi-fi-in-common-areas property-status-for-rent property-county-california property-city-san-francisco property-tag-bright property-tag-colorful property-tag-comfortable property-tag-cost-effective property-tag-housing property-tag-listing property-tag-renovated property-tag-traditional" id="901">
                                                    <div class="mkdf-pl-item-inner">
                                                        <div class="mkdf-sidebar-holder mkdf-grid-col-3">
                                                            <aside class="mkdfsidebar">
                                                                <a href="#" class="rojo">
                                                                    <img src="/assets/img/equipo2.jpg" class="equipoph object-fit-cover" height="320px">
                                                                </a>
                                                                <div class="widget mkdf-contact-property-widget">
                                                                    <div class="mkdf-contact-holder">
                                                                        <div class="mkdf-widget-title-holder">
                                                                            <div class=" griso">
                                                                                <h1 class="rojo">Conoce nuestro <br>equipo.</h1>
                                                                                <p>Contamos con un equipo especializado dispuesto siempre
                                                                                    a darte la mejor atención y soporte en todo el proceso.
                                                                                    La atención y acompañamiento a nuestros
                                                                                    clientes es nuestra prioridad.</p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </aside>
                                                        </div>
                                                    </div>
                                                </article>



                                            </div>

                                            <div class="equipo60 mkdf-pl-inner mkdf-outer-space clearfix">
                                                @if ($brokers != null && isset($brokers["data"]))
                                                    @foreach ($brokers["data"] as $asesor)
                                                        <article class="mkdf-pl-item mkdf-item-space  post-901 property type-property status-publish has-post-thumbnail hentry property-type-shop property-feature-ac-heating property-feature-dishwasher property-feature-elevator property-feature-granite-countertops property-feature-modern-kitchen property-feature-pet-friendly property-feature-storage-units property-feature-valet-parking property-feature-wi-fi-in-common-areas property-status-for-rent property-county-california property-city-san-francisco property-tag-bright property-tag-colorful property-tag-comfortable property-tag-cost-effective property-tag-housing property-tag-listing property-tag-renovated property-tag-traditional" id="901">
                                                            <div class="mkdf-pl-item-inner">
                                                                <div class="mkdf-sidebar-holder mkdf-grid-col-3 bgwhite nopadding">
                                                                    <aside class="mkdfsidebar">
                                                                        <a href="/busqueda/pagina/1/agente/{{ $asesor["code"] }}" class="rojo">
                                                                            <img src="{{ $asesor["picture"] != "?" && $asesor["picture"] != "" ? $asesor["picture"] : "/assets/img/sinfoto.png" }}" width="100%" class="equipoph object-fit-cover">
                                                                        </a>
                                                                        <div class="widget mkdf-contact-property-widget">
                                                                            <div class="mkdf-contact-holder">
                                                                                <div class="mkdf-widget-title-holder">
                                                                                    <div class="atributos-broker griso">
                                                                                        {{ $asesor["name"] }} {{ $asesor["last_name"] }}
                                                                                    </div>
                                                                                    <span class="griso">
                                                                                        {{ $asesor["department"] }}
                                                                                    </span>
                                                                                    <br><br>
                                                                                    <div class="atributos-broker griso">
                                                                                        Contacto:
                                                                                    </div>
                                                                                    <span class="griso">{{ $asesor["phone"] }}</span><br>
                                                                                    <span class="griso">{{ substr($asesor["email"], 0, 33) }}</span><br><br>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </aside>
                                                                </div>
                                                            </div>
                                                        </article>
                                                    @endforeach
                                                @endif

                                            </div><!--row fin -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br><br>
                <div style="background-color:#fff;"><br><br></div>
                <div class="mkdf-row-grid-section-wrapper" style="background-color:#B2B2B2;">
                    <div class="mkdf-row-grid-section">
                        <div class="vc_row wpb_row vc_row-fluid vc_custom_1509547893196">
                            <div class="wpb_column vc_column_container vc_col-sm-12">
                                <div class="vc_column-inner">
                                    <div class="wpb_wrapper">
                                        <div class="mkdf-elements-holder   mkdf-one-column  mkdf-responsive-mode-768 ">
                                            <div class="mkdf-eh-item    " data-item-class="mkdf-eh-custom-9309" data-768-1024="37px 0 0" data-680-768="12px 0 10px">
                                                <div class="mkdf-eh-item-inner">
                                                    <div class="mkdf-eh-item-content mkdf-eh-custom-9309">
                                                        <div class="mkdf-call-to-action-holder  mkdf-normal-layout  mkdf-two-thirds-columns">
                                                            <div class="mkdf-cta-inner ">
                                                                <div class="mkdf-cta-text-holder">
                                                                    <div class="mkdf-cta-text">
                                                                        <h3>
                                                                            ¿Necesitas ayuda? <span style="font-siza:10px;">Comunícate con uno de nuestros asesores</span>
                                                                        </h3>
                                                                    </div>
                                                                </div>
                                                                <div class="mkdf-cta-button-holder">
                                                                    <div class="mkdf-cta-button">
                                                                        <a itemprop="url" href="/contacto" target="_self" style="color: #055778;background-color: #ffffff" class="mkdf-btn mkdf-btn-medium mkdf-btn-solid mkdf-btn-custom-border-hover mkdf-btn-custom-hover-color" data-hover-color="#fff" data-hover-border-color="#fff">
                                                                            <span class="mkdf-btn-text f22">Contáctanos.</span>
                                                                        </a>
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
                    </div>
                </div>
                <div style="background-color:#fff;"><br><br></div>

            </div>
        </div>
    </div>
</div>

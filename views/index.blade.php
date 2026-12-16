<a id="mkdf-back-to-top" href="#" class="on">
    <span class="mkdf-icon-stack">
        <i class="mkdf-icon-font-awesome fa fa-angle-up "></i>
    </span>
</a>
<div class="mkdf-content" style="margin-top: -60px">
    <div class="mkdf-content-inner">
        <div class="mkdf-full-width">
            <div class="mkdf-full-width-inner">
                <div class="mkdf-grid-row">
                    <div class="mkdf-page-content-holder mkdf-grid-col-12">
                        <div class="mkdf-row-grid-section-wrapper mkdf-parallax-row-holder" data-parallax-bg-image="/assets/img/banner3.jpg" data-parallax-bg-speed="1" style="background-image: url(/assets/img/banner3.jpg); background-position: 50% 100%;">
                            <div class="mkdf-row-grid-section">
                                <div class="vc_row wpb_row vc_row-fluid vc_custom_1510303832584">
                                    <div class="wpb_column vc_column_container vc_col-sm-4">
                                        <img src="/assets/img/logo2.png" width="300px" align="right">
                                    </div>
                                    <form>
                                        <input type="hidden" id="gestionfiltro" value="arriendo">
                                        <div class="wpb_column vc_column_container vc_col-sm-8" style="padding: 35px 15% 0 0;">
                                            <br>
                                            <a class="non_selected_biz_index" href="" id="index_comprar">
                                                Compra.
                                            </a>
                                            <a class="non_selected_biz_index" href="/publica" id="index_vender">
                                                Vende.
                                            </a>
                                            <a class="selected_biz_index" href="" id="index_arrendar">
                                                Arrienda.
                                            </a>
                                            <div class="buscador" ng-controller="Filtro">
                                                <input type="text" id="barriofiltro" size="25" class="wpcf7-text buscar" aria-required="true" aria-invalid="false" placeholder="Buscar por barrio o código" width="60%">
                                                <input type="image" src="./assets/img/search.png" class="image_buscar" ng-click="filtrar()">
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="mkdf-row-grid-section-wrapper mkdf-content-aligment-center">
                            <div class="mkdf-row-grid-section">
                                <div class="vc_row wpb_row vc_row-fluid vc_custom_1510575941789">
                                    <div class="wpb_column vc_column_container vc_col-sm-12">
                                        <div class="vc_column-inner">
                                            <div class="wpb_wrapper">
                                                <div class="mkdf-section-title-holder  mkdf-st-standard mkdf-st-title-center mkdf-st-normal-space ">
                                                    <div class="mkdf-st-inner">
                                                        <h2 class="mkdf-st-title" style="color:#E74B3F;">Últimos inmuebles publicados</h2>
                                                    </div>
                                                </div>
                                                @if ($recientes != null && count($recientes) > 0)
                                                @php($recientes = $recientes["data"])
                                                    @if (!$detect->isMobile())
                                                        <div class="vc_row wpb_row vc_inner vc_row-fluid vc_custom_1510653670605 mkdf-content-aligment-left">
                                                            <div class="wpb_column vc_column_container vc_col-sm-12">
                                                                <div class="vc_column-inner">
                                                                    <div class="wpb_wrapper">
                                                                        <div class="mkdf-property-list-holder mkdf-pl-masonry mkdf-pl-layout-info-over mkdf-pl-images-fixed mkdf-tiny-space mkdf-pl-no-map  mkdf-pl-type-set    mkdf-pl-active-filter-hidden mkdf-pl-properties-found mkdf-pl-four-columns mkdf-pl-pag-no-pagination   " data-type="masonry" data-item-layout="info-over" data-number-of-columns="4" data-space-between-items="tiny" data-number-of-items="5" data-enable-fixed-proportions="yes" data-image-proportions="full" data-property-type="20" data-hide-active-filter="yes" data-order-by="menu_order" data-order="ASC" data-title-tag="h5" data-pagination-type="no-pagination" data-property-slider-on="no" data-enable-loop="yes" data-enable-autoplay="yes" data-slider-speed="5000" data-slider-speed-animation="600" data-enable-navigation="no" data-enable-map="no" data-enable-filter="no" data-enable-pagination="no" data-max-num-pages="1" data-next-page="2">
                                                                            <div class="mkdf-property-list-items-part">
                                                                                <div class="mkdf-pl-inner mkdf-outer-space clearfix ultimos" style="position: relative; height: 604px; opacity: 1;">

                                                                                    <div class="mkdf-pl-grid-sizer"></div>
                                                                                    <div class="mkdf-pl-grid-gutter"></div>

                                                                                    <article class="mkdf-pl-item mkdf-item-space mkdf-pl-masonry-large-width mkdf-item-featured post-220 property type-property status-publish has-post-thumbnail hentry property-type-building property-feature-ac-heating property-feature-balcony property-feature-dishwasher property-feature-laundry-facilities property-feature-modern-kitchen property-feature-pet-friendly property-feature-storage-units property-feature-walk-in-closets property-feature-washerdryer property-status-just-sold property-county-california property-city-san-francisco property-neighborhood-chinatown property-tag-bright property-tag-comfortable property-tag-cost-effective property-tag-design property-tag-interior property-tag-listing property-tag-property property-tag-traditional" id="220" style="height: 292px; position: absolute; left: 0%; top: 0px;">
                                                                                        <div class="mkdf-pl-item-inner" id="efecto10">
                                                                                            <div class="mkdf-item-top-section">
                                                                                                <span class="ver1 ocultover1">
                                                                                                    <span class="f30">Ver.</span><br><br>
                                                                                                    <span class="tl1">$&nbsp;{{ str_replace("$ ", "", $recientes[0]["price_format"]) }}</span>
                                                                                                </span>
                                                                                                <div class="mkdf-pli-image">
                                                                                                    <img itemprop="image" src="{{ $recientes[0]["image1"] != "" ? $recientes[0]["image1"] : "/assets/img/1.jpg" }}" class="object-fit-cover" alt="En {{ $recientes[0]["biz"] }}">
                                                                                                </div>
                                                                                                <div class="mkdf-item-top-section-content ">
                                                                                                    <div class="mkdf-item-top-section-content-inner oculto10">
                                                                                                        <div class="mkdf-item-info-top">
                                                                                                            <span class="mkdf-property-statuses">
                                                                                                                <span class="mkdf-property-status">
                                                                                                                    En {{ mb_strtolower($recientes[0]["biz"]) }}
                                                                                                                </span>
                                                                                                            </span>
                                                                                                        </div>
                                                                                                        <div class="mkdf-item-info-bottom">
                                                                                                            <div class="mkdf-item-info-bottom-left">
                                                                                                                <h5 itemprop="name" class="mkdf-pli-title entry-title">
                                                                                                                    <a itemprop="url" href="#" target="_self">
                                                                                                                        {{ $clase->cletter($recientes[0]["type"]) }} en {{ $recientes[0]["neighborhood"] }}
                                                                                                                    </a>
                                                                                                                </h5>
                                                                                                                <div class="mkdf-item-address">
                                                                                                                    <span class="mkdf-item-city">
                                                                                                                        {{ $recientes[0]["bedrooms"] }} Habs {{ $recientes[0]["bathrooms"] }} baños {{ $recientes[0]["parking"] }} parq
                                                                                                                    </span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="mkdf-item-info-bottom-right">
                                                                                                                <span class="mkdf-property-price">
                                                                                                                    <span class="mkdf-property-price-label">$</span><span class="mkdf-property-price-value">{{ str_replace("$ ", "", $recientes[0]["price_format"]) }}</span>
                                                                                                                </span>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <a itemprop="url" class="mkdf-pli-link mkdf-block-drag-link efecto20" href="/inmuebles/{{ $clase->replacespacios($recientes[0]["type"]) }}-en-{{ $clase->replacespacios($recientes[0]["biz"]) }}-en-{{ $clase->replacespacios($recientes[0]["neighborhood"]) }}/{{ $recientes[0]["codpro"] }}" target="_self"></a>
                                                                                        </div>
                                                                                    </article>
                                                                                    <article class="mkdf-pl-item mkdf-item-space mkdf-pl-masonry-default mkdf-item-featured post-304 property type-property status-publish has-post-thumbnail hentry property-type-building property-feature-ac-heating property-feature-balcony property-feature-dishwasher property-feature-elevator property-feature-pet-friendly property-feature-storage-units property-feature-walk-in-closets property-feature-washerdryer property-status-for-sale property-county-new-york property-city-new-york property-neighborhood-astoria property-tag-colorful property-tag-comfortable property-tag-design property-tag-interior property-tag-listing property-tag-property property-tag-renovated property-tag-traditional" id="304" style="height: 292px; position: absolute; left: 50%; top: 0px;">
                                                                                        <div class="mkdf-pl-item-inner" id="efecto20">
                                                                                            <div class="mkdf-item-top-section">
                                                                                                <span class="ver2 ocultover2">
                                                                                                    <span class="f30">Ver.</span><br><br>
                                                                                                    <span class="tl1">$&nbsp;{{ str_replace("$ ", "", $recientes[1]["price_format"]) }}</span>
                                                                                                </span>
                                                                                                <div class="mkdf-pli-image">
                                                                                                    <img itemprop="image" src="{{ $recientes[1]["image1"] != "" ? $recientes[1]["image1"] : "/assets/img/2.jpg" }}" class="object-fit-cover" alt="En {{ $recientes[1]["biz"] }}">
                                                                                                </div>
                                                                                                <div class="mkdf-item-top-section-content oculto20">
                                                                                                    <div class="mkdf-item-top-section-content-inner">

                                                                                                        <div class="mkdf-item-info-top">
                                                                                                            <span class="mkdf-property-statuses">
                                                                                                                <span class="mkdf-property-status">
                                                                                                                    En {{ mb_strtolower($recientes[1]["biz"]) }}
                                                                                                                </span>
                                                                                                            </span>
                                                                                                        </div>
                                                                                                        <div class="mkdf-item-info-bottom">
                                                                                                            <div class="mkdf-item-info-bottom-left">
                                                                                                                <h5 itemprop="name" class="mkdf-pli-title entry-title">
                                                                                                                    <a itemprop="url" href="/assets/img/2.jpg" target="_self">
                                                                                                                        {{ $clase->cletter($recientes[1]["type"]) }} en {{ $recientes[1]["neighborhood"] }}
                                                                                                                    </a>
                                                                                                                </h5>
                                                                                                                <div class="mkdf-item-address">
                                                                                                                    <span class="mkdf-item-city">
                                                                                                                        {{ $recientes[1]["bedrooms"] }} Habs {{ $recientes[1]["bathrooms"] }} baños {{ $recientes[1]["parking"] }} parq
                                                                                                                    </span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="mkdf-item-info-bottom-right">
                                                                                                                <span class="mkdf-property-price">
                                                                                                                    <span class="mkdf-property-price-label">$</span><span class="mkdf-property-price-value">{{ str_replace("$ ", "", $recientes[1]["price_format"]) }}</span>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <a itemprop="url" class="mkdf-pli-link mkdf-block-drag-link efecto20" href="/inmuebles/{{ $clase->replacespacios($recientes[1]["type"]) }}-en-{{ $clase->replacespacios($recientes[1]["biz"]) }}-en-{{ $clase->replacespacios($recientes[1]["neighborhood"]) }}/{{ $recientes[1]["codpro"] }}" target="_self"></a>
                                                                                        </div>
                                                                                    </article>
                                                                                    <article class="mkdf-pl-item mkdf-item-space mkdf-pl-masonry-large-height mkdf-item-featured post-350 property type-property status-publish has-post-thumbnail hentry property-type-building property-feature-ac-heating property-feature-balcony property-feature-dishwasher property-feature-elevator property-feature-fitness-center property-feature-granite-countertops property-feature-laundry-facilities property-feature-modern-kitchen property-feature-pet-friendly property-feature-storage-units property-feature-walk-in-closets property-feature-washerdryer property-status-for-sale property-county-california property-city-san-diego property-neighborhood-mid-city property-tag-colorful property-tag-comfortable property-tag-design property-tag-housing property-tag-interior property-tag-listing property-tag-modern property-tag-renovated property-tag-traditional" id="350" style="height: 594px; position: absolute; left: 74.9587%; top: 0px;">
                                                                                        <div class="mkdf-pl-item-inner" id="efecto30">
                                                                                            <div class="mkdf-item-top-section">
                                                                                                <span class="ver3 ocultover3">
                                                                                                    <span class="f30">Ver.</span><br><br>
                                                                                                    <span class="tl1">$&nbsp;{{ str_replace("$ ", "", $recientes[2]["price_format"]) }}</span>
                                                                                                </span>
                                                                                                <div class="mkdf-pli-image">
                                                                                                    <img itemprop="image" src="{{ $recientes[2]["image1"] != "" ? $recientes[2]["image1"] : "/assets/img/3.jpg" }}" class="object-fit-cover" alt="En {{ $recientes[2]["biz"] }}">
                                                                                                </div>
                                                                                                <div class="mkdf-item-top-section-content oculto30">
                                                                                                    <div class="mkdf-item-top-section-content-inner">
                                                                                                        <div class="mkdf-item-info-top">
                                                                                                            <span class="mkdf-property-statuses">
                                                                                                                <span class="mkdf-property-status">
                                                                                                                    En {{ mb_strtolower($recientes[2]["biz"]) }}
                                                                                                                </span>
                                                                                                            </span>
                                                                                                        </div>
                                                                                                        <div class="mkdf-item-info-bottom">
                                                                                                            <div class="mkdf-item-info-bottom-left">
                                                                                                                <h5 itemprop="name" class="mkdf-pli-title entry-title">
                                                                                                                    <a itemprop="url" href="/assets/img/3.jpg" target="_self">
                                                                                                                        {{ $clase->cletter($recientes[2]["type"]) }} en {{ $recientes[2]["neighborhood"] }}
                                                                                                                    </a>
                                                                                                                </h5>
                                                                                                                <div class="mkdf-item-address">
                                                                                                                    <span class="mkdf-item-city">
                                                                                                                        {{ $recientes[2]["bedrooms"] }} Habs {{ $recientes[2]["bathrooms"] }} baños {{ $recientes[2]["parking"] }} parq
                                                                                                                    </span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="mkdf-item-info-bottom-right">
                                                                                                                <span class="mkdf-property-price">
                                                                                                                    <span class="mkdf-property-price-label">$</span><span class="mkdf-property-price-value">{{ str_replace("$ ", "", $recientes[2]["price_format"]) }}</span>
                                                                                                                </span>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <a itemprop="url" class="mkdf-pli-link mkdf-block-drag-link efecto20" href="/inmuebles/{{ $clase->replacespacios($recientes[2]["type"]) }}-en-{{ $clase->replacespacios($recientes[2]["biz"]) }}-en-{{ $clase->replacespacios($recientes[2]["neighborhood"]) }}/{{ $recientes[2]["codpro"] }}" target="_self"></a>
                                                                                        </div>
                                                                                    </article>
                                                                                    <article class="mkdf-pl-item mkdf-item-space mkdf-pl-masonry-default mkdf-item-featured post-394 property type-property status-publish has-post-thumbnail hentry property-type-building property-feature-ac-heating property-feature-balcony property-feature-dishwasher property-feature-elevator property-feature-fitness-center property-feature-granite-countertops property-feature-laundry-facilities property-feature-modern-kitchen property-feature-pool property-feature-storage-units property-feature-walk-in-closets property-feature-washerdryer property-status-for-rent property-county-california property-city-san-diego property-neighborhood-mid-city property-tag-colorful property-tag-comfortable property-tag-cost-effective property-tag-design property-tag-interior property-tag-listing property-tag-modern property-tag-spacious" id="394" style="height: 292px; position: absolute; left: 0%; top: 302px;">
                                                                                        <div class="mkdf-pl-item-inner" id="efecto40">
                                                                                            <div class="mkdf-item-top-section">
                                                                                                <span class="ver4 ocultover4">
                                                                                                    <span class="f30">Ver.</span><br><br>
                                                                                                    <span class="tl1">$&nbsp;{{ str_replace("$ ", "", $recientes[3]["price_format"]) }}</span>
                                                                                                </span>
                                                                                                <div class="mkdf-pli-image">
                                                                                                    <img itemprop="image" src="{{ $recientes[3]["image1"] != "" ? $recientes[3]["image1"] : "/assets/img/4.jpg" }}" class="object-fit-cover" alt="En {{ $recientes[3]["biz"] }}">
                                                                                                </div>
                                                                                                <div class="mkdf-item-top-section-content oculto40">
                                                                                                    <div class="mkdf-item-top-section-content-inner">
                                                                                                        <div class="mkdf-item-info-top">
                                                                                                            <span class="mkdf-property-statuses">
                                                                                                                <span class="mkdf-property-status">
                                                                                                                    En {{ mb_strtolower($recientes[3]["biz"]) }}
                                                                                                                </span>
                                                                                                            </span>
                                                                                                        </div>
                                                                                                        <div class="mkdf-item-info-bottom">
                                                                                                            <div class="mkdf-item-info-bottom-left">
                                                                                                                <h5 itemprop="name" class="mkdf-pli-title entry-title">
                                                                                                                    <a itemprop="url" href="/assets/img/4.jpg" target="_self">
                                                                                                                        {{ $clase->cletter($recientes[3]["type"]) }} en {{ $recientes[3]["neighborhood"] }}
                                                                                                                    </a>
                                                                                                                </h5>
                                                                                                                <div class="mkdf-item-address">
                                                                                                                    <span class="mkdf-item-city">
                                                                                                                        {{ $recientes[3]["bedrooms"] }} Habs {{ $recientes[3]["bathrooms"] }} baños {{ $recientes[3]["parking"] }} parq
                                                                                                                    </span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="mkdf-item-info-bottom-right">
                                                                                                                <span class="mkdf-property-price">
                                                                                                                    <span class="mkdf-property-price-label">$</span><span class="mkdf-property-price-value">{{ str_replace("$ ", "", $recientes[3]["price_format"]) }}</span>
                                                                                                                </span>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <a itemprop="url" class="mkdf-pli-link mkdf-block-drag-link efecto20" href="/inmuebles/{{ $clase->replacespacios($recientes[3]["type"]) }}-en-{{ $clase->replacespacios($recientes[3]["biz"]) }}-en-{{ $clase->replacespacios($recientes[3]["neighborhood"]) }}/{{ $recientes[3]["codpro"] }}" target="_self"></a>
                                                                                        </div>
                                                                                    </article>
                                                                                    <article class="mkdf-pl-item mkdf-item-space mkdf-pl-masonry-large-width mkdf-item-featured post-431 property type-property status-publish has-post-thumbnail hentry property-type-building property-feature-ac-heating property-feature-balcony property-feature-dishwasher property-feature-elevator property-feature-fitness-center property-feature-granite-countertops property-feature-laundry-facilities property-feature-modern-kitchen property-feature-pet-friendly property-feature-storage-units property-feature-valet-parking property-feature-walk-in-closets property-feature-washerdryer property-status-for-rent property-county-florida property-city-miami property-neighborhood-brickell property-tag-colorful property-tag-comfortable property-tag-cost-effective property-tag-design property-tag-interior property-tag-listing property-tag-modern property-tag-property" id="431" style="height: 292px; position: absolute; left: 24.9587%; top: 302px;">
                                                                                        <div class="mkdf-pl-item-inner" id="efecto50">
                                                                                            <div class="mkdf-item-top-section">
                                                                                                <span class="ver5 ocultover5">
                                                                                                    <span class="f30">Ver.</span><br><br>
                                                                                                    <span class="tl1">$&nbsp;{{ str_replace("$ ", "", $recientes[4]["price_format"]) }}</span>
                                                                                                </span>
                                                                                                <div class="mkdf-pli-image">
                                                                                                    <img itemprop="image" src="{{ $recientes[4]["image1"] != "" ? $recientes[4]["image1"] : "/assets/img/5.jpg" }}" class="object-fit-cover" alt="En {{ $recientes[4]["biz"] }}">
                                                                                                </div>
                                                                                                <div class="mkdf-item-top-section-content oculto50">
                                                                                                    <div class="mkdf-item-top-section-content-inner">
                                                                                                        <div class="mkdf-item-info-top">
                                                                                                            <span class="mkdf-property-statuses">
                                                                                                                <span class="mkdf-property-status">
                                                                                                                    En {{ mb_strtolower($recientes[4]["biz"]) }}
                                                                                                                </span>
                                                                                                            </span>
                                                                                                        </div>
                                                                                                        <div class="mkdf-item-info-bottom">
                                                                                                            <div class="mkdf-item-info-bottom-left">
                                                                                                                <h5 itemprop="name" class="mkdf-pli-title entry-title">
                                                                                                                    <a itemprop="url" href="/assets/img/5.jpg" target="_self">
                                                                                                                        {{ $clase->cletter($recientes[4]["type"]) }} en {{ $recientes[4]["neighborhood"] }}
                                                                                                                    </a>
                                                                                                                </h5>
                                                                                                                <div class="mkdf-item-address">
                                                                                                                    <span class="mkdf-item-city">
                                                                                                                        {{ $recientes[4]["bedrooms"] }} Habs {{ $recientes[4]["bathrooms"] }} baños {{ $recientes[4]["parking"] }} parq
                                                                                                                    </span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="mkdf-item-info-bottom-right">
                                                                                                                <span class="mkdf-property-price">
                                                                                                                    <span class="mkdf-property-price-label">$</span><span class="mkdf-property-price-value">{{ str_replace("$ ", "", $recientes[4]["price_format"]) }}</span>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <a itemprop="url" class="mkdf-pli-link mkdf-block-drag-link efecto20" href="/inmuebles/{{ $clase->replacespacios($recientes[4]["type"]) }}-en-{{ $clase->replacespacios($recientes[4]["biz"]) }}-en-{{ $clase->replacespacios($recientes[4]["neighborhood"]) }}/{{ $recientes[4]["codpro"] }}" target="_self"></a>
                                                                                        </div>
                                                                                    </article>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif

                                                    @if ($detect->isMobile())
                                                        <!--version movil últimos inm-->
                                                        <div class="vc_row wpb_row vc_inner vc_row-fluid vc_custom_1510653670605 mkdf-content-aligment-left">
                                                            <div class="wpb_column vc_column_container vc_col-sm-12">
                                                                <div class="vc_column-inner">
                                                                    <div class="wpb_wrapper">
                                                                        <div class="mkdf-property-list-holder mkdf-pl-masonry mkdf-pl-layout-info-over mkdf-pl-images-fixed mkdf-tiny-space mkdf-pl-no-map  mkdf-pl-type-set    mkdf-pl-active-filter-hidden mkdf-pl-properties-found mkdf-pl-four-columns mkdf-pl-pag-no-pagination   " data-type="masonry" data-item-layout="info-over" data-number-of-columns="4" data-space-between-items="tiny" data-number-of-items="5" data-enable-fixed-proportions="yes" data-image-proportions="full" data-property-type="20" data-hide-active-filter="yes" data-order-by="menu_order" data-order="ASC" data-title-tag="h5" data-pagination-type="no-pagination" data-property-slider-on="no" data-enable-loop="yes" data-enable-autoplay="yes" data-slider-speed="5000" data-slider-speed-animation="600" data-enable-navigation="no" data-enable-map="no" data-enable-filter="no" data-enable-pagination="no" data-max-num-pages="1" data-next-page="2">
                                                                            <div class="mkdf-property-list-items-part">
                                                                                <div class="mkdf-pl-inner mkdf-outer-space clearfix" style="position: relative; height: 1770px; opacity: 1;">
                                                                                    <div class="mkdf-pl-grid-sizer"></div>
                                                                                    <div class="mkdf-pl-grid-gutter"></div>
                                                                                    <article class="mkdf-pl-item mkdf-item-space mkdf-pl-masonry-large-width mkdf-item-featured post-220 property type-property status-publish has-post-thumbnail hentry property-type-building property-feature-ac-heating property-feature-balcony property-feature-dishwasher property-feature-laundry-facilities property-feature-modern-kitchen property-feature-pet-friendly property-feature-storage-units property-feature-walk-in-closets property-feature-washerdryer property-status-just-sold property-county-california property-city-san-francisco property-neighborhood-chinatown property-tag-bright property-tag-comfortable property-tag-cost-effective property-tag-design property-tag-interior property-tag-listing property-tag-property property-tag-traditional" id="220" style="height: 215px; position: absolute; left: 0%; top: 0px;">
                                                                                        <div class="mkdf-pl-item-inner">
                                                                                            <div class="mkdf-item-top-section">
                                                                                                <div class="mkdf-pli-image">
                                                                                                    <img itemprop="image"src="{{ $recientes[0]["image1"] != "" ? $recientes[0]["image1"] : "/assets/img/1.jpg" }}" class="object-fit-cover" alt="En {{ $recientes[0]["biz"] }}">
                                                                                                </div>
                                                                                                <div class="mkdf-item-top-section-content">
                                                                                                    <div class="mkdf-item-top-section-content-inner">
                                                                                                        <div class="mkdf-item-info-top">
                                                                                                            <span class="mkdf-property-statuses">
                                                                                                                <span class="mkdf-property-status">
                                                                                                                    En {{ mb_strtolower($recientes[0]["biz"]) }} </span>
                                                                                                            </span>
                                                                                                        </div>
                                                                                                        <div class="mkdf-item-info-bottom">
                                                                                                            <div class="mkdf-item-info-bottom-left">
                                                                                                                <h5 itemprop="name" class="mkdf-pli-title entry-title">
                                                                                                                    <a itemprop="url" href="#" target="_self">
                                                                                                                        {{ $clase->cletter($recientes[0]["type"]) }} en {{ $recientes[0]["neighborhood"] }}
                                                                                                                    </a>
                                                                                                                </h5>
                                                                                                                <div class="mkdf-item-address">
                                                                                                                    <span class="mkdf-item-city">
                                                                                                                        {{ $recientes[0]["bedrooms"] }} Habs {{ $recientes[0]["bathrooms"] }} baños {{ $recientes[0]["parking"] }} parq
                                                                                                                    </span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="mkdf-item-info-bottom-right">
                                                                                                                <span class="mkdf-property-price">
                                                                                                                    <span class="mkdf-property-price-label">$</span><span class="mkdf-property-price-value">{{ str_replace("$ ", "", $recientes[0]["price_format"]) }}</span>
                                                                                                                </span>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <a itemprop="url" class="mkdf-pli-link mkdf-block-drag-link" href="/inmuebles/{{ $clase->replacespacios($recientes[0]["type"]) }}-en-{{ $clase->replacespacios($recientes[0]["biz"]) }}-en-{{ $clase->replacespacios($recientes[0]["neighborhood"]) }}/{{ $recientes[0]["codpro"] }}" target="_self"></a>
                                                                                            </div>
                                                                                    </article>
                                                                                    <article class="mkdf-pl-item mkdf-item-space mkdf-pl-masonry-default mkdf-item-featured post-304 property type-property status-publish has-post-thumbnail hentry property-type-building property-feature-ac-heating property-feature-balcony property-feature-dishwasher property-feature-elevator property-feature-pet-friendly property-feature-storage-units property-feature-walk-in-closets property-feature-washerdryer property-status-for-sale property-county-new-york property-city-new-york property-neighborhood-astoria property-tag-colorful property-tag-comfortable property-tag-design property-tag-interior property-tag-listing property-tag-property property-tag-renovated property-tag-traditional" id="304" style="height: 430px; position: absolute; left: 0%; top: 225px;">
                                                                                        <div class="mkdf-pl-item-inner">
                                                                                            <div class="mkdf-item-top-section">
                                                                                                <div class="mkdf-pli-image">
                                                                                                    <img itemprop="image" src="{{ $recientes[1]["image1"] != "" ? $recientes[1]["image1"] : "/assets/img/1.jpg" }}" class="object-fit-cover" alt="En {{ $recientes[1]["biz"] }}">
                                                                                                </div>
                                                                                                <div class="mkdf-item-top-section-content">
                                                                                                    <div class="mkdf-item-top-section-content-inner">
                                                                                                        <div class="mkdf-item-info-top">
                                                                                                            <span class="mkdf-property-statuses">
                                                                                                                <span class="mkdf-property-status">
                                                                                                                    En {{ mb_strtolower($recientes[1]["biz"]) }}
                                                                                                                </span>
                                                                                                            </span>
                                                                                                        </div>
                                                                                                        <div class="mkdf-item-info-bottom">
                                                                                                            <div class="mkdf-item-info-bottom-left">
                                                                                                                <h5 itemprop="name" class="mkdf-pli-title entry-title">
                                                                                                                    <a itemprop="url" href="#" target="_self">
                                                                                                                        {{ $clase->cletter($recientes[1]["type"]) }} en {{ $recientes[1]["neighborhood"] }}
                                                                                                                    </a>
                                                                                                                </h5>
                                                                                                                <div class="mkdf-item-address">
                                                                                                                    <span class="mkdf-item-city">
                                                                                                                        {{ $recientes[1]["bedrooms"] }} Habs {{ $recientes[1]["bathrooms"] }} baños {{ $recientes[1]["parking"] }} parq
                                                                                                                    </span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="mkdf-item-info-bottom-right">
                                                                                                                <span class="mkdf-property-price">
                                                                                                                    <span class="mkdf-property-price-label">$</span><span class="mkdf-property-price-value">{{ str_replace("$ ", "", $recientes[1]["price_format"]) }}</span></span>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <a itemprop="url" class="mkdf-pli-link mkdf-block-drag-link" href="/inmuebles/{{ $clase->replacespacios($recientes[1]["type"]) }}-en-{{ $clase->replacespacios($recientes[1]["biz"]) }}-en-{{ $clase->replacespacios($recientes[1]["neighborhood"]) }}/{{ $recientes[1]["codpro"] }}" target="_self"></a>
                                                                                        </div>
                                                                                    </article>
                                                                                    <article class="mkdf-pl-item mkdf-item-space mkdf-pl-masonry-large-height mkdf-item-featured post-350 property type-property status-publish has-post-thumbnail hentry property-type-building property-feature-ac-heating property-feature-balcony property-feature-dishwasher property-feature-elevator property-feature-fitness-center property-feature-granite-countertops property-feature-laundry-facilities property-feature-modern-kitchen property-feature-pet-friendly property-feature-storage-units property-feature-walk-in-closets property-feature-washerdryer property-status-for-sale property-county-california property-city-san-diego property-neighborhood-mid-city property-tag-colorful property-tag-comfortable property-tag-design property-tag-housing property-tag-interior property-tag-listing property-tag-modern property-tag-renovated property-tag-traditional" id="350" style="height: 430px; position: absolute; left: 0%; top: 665px;">
                                                                                        <div class="mkdf-pl-item-inner">
                                                                                            <div class="mkdf-item-top-section">
                                                                                                <div class="mkdf-pli-image">
                                                                                                    <img itemprop="image" src="{{ $recientes[2]["image1"] != "" ? $recientes[2]["image1"] : "/assets/img/1.jpg" }}" class="object-fit-cover" alt="En {{ $recientes[2]["biz"] }}">
                                                                                                </div>
                                                                                                <div class="mkdf-item-top-section-content">
                                                                                                    <div class="mkdf-item-top-section-content-inner">
                                                                                                        <div class="mkdf-item-info-top">
                                                                                                            <span class="mkdf-property-statuses">
                                                                                                                <span class="mkdf-property-status">
                                                                                                                    En {{ mb_strtolower($recientes[2]["biz"]) }}
                                                                                                                </span>
                                                                                                            </span>
                                                                                                        </div>
                                                                                                        <div class="mkdf-item-info-bottom">
                                                                                                            <div class="mkdf-item-info-bottom-left">
                                                                                                                <h5 itemprop="name" class="mkdf-pli-title entry-title">
                                                                                                                    <a itemprop="url" href="#" target="_self">
                                                                                                                        {{ $clase->cletter($recientes[2]["type"]) }} en {{ $recientes[2]["neighborhood"] }}
                                                                                                                    </a>
                                                                                                                </h5>
                                                                                                                <div class="mkdf-item-address">
                                                                                                                    <span class="mkdf-item-city">
                                                                                                                        {{ $recientes[2]["bedrooms"] }} Habs {{ $recientes[2]["bathrooms"] }} baños {{ $recientes[2]["parking"] }} parq
                                                                                                                    </span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="mkdf-item-info-bottom-right">
                                                                                                                <span class="mkdf-property-price">
                                                                                                                    <span class="mkdf-property-price-label">$</span><span class="mkdf-property-price-value">{{ str_replace("$ ", "", $recientes[2]["price_format"]) }}</span></span>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <a itemprop="url" class="mkdf-pli-link mkdf-block-drag-link" href="/inmuebles/{{ $clase->replacespacios($recientes[2]["type"]) }}-en-{{ $clase->replacespacios($recientes[2]["biz"]) }}-en-{{ $clase->replacespacios($recientes[2]["neighborhood"]) }}/{{ $recientes[2]["codpro"] }}" target="_self"></a>
                                                                                        </div>
                                                                                    </article>
                                                                                    <article class="mkdf-pl-item mkdf-item-space mkdf-pl-masonry-default mkdf-item-featured post-394 property type-property status-publish has-post-thumbnail hentry property-type-building property-feature-ac-heating property-feature-balcony property-feature-dishwasher property-feature-elevator property-feature-fitness-center property-feature-granite-countertops property-feature-laundry-facilities property-feature-modern-kitchen property-feature-pool property-feature-storage-units property-feature-walk-in-closets property-feature-washerdryer property-status-for-rent property-county-california property-city-san-diego property-neighborhood-mid-city property-tag-colorful property-tag-comfortable property-tag-cost-effective property-tag-design property-tag-interior property-tag-listing property-tag-modern property-tag-spacious" id="394" style="height: 430px; position: absolute; left: 0%; top: 1105px;">
                                                                                        <div class="mkdf-pl-item-inner">
                                                                                            <div class="mkdf-item-top-section">
                                                                                                <div class="mkdf-pli-image">
                                                                                                    <img itemprop="image" src="{{ $recientes[3]["image1"] != "" ? $recientes[3]["image1"] : "/assets/img/1.jpg" }}" class="object-fit-cover" alt="En {{ $recientes[3]["biz"] }}">
                                                                                                </div>
                                                                                                <div class="mkdf-item-top-section-content">
                                                                                                    <div class="mkdf-item-top-section-content-inner">
                                                                                                        <div class="mkdf-item-info-top">
                                                                                                            <span class="mkdf-property-statuses">
                                                                                                                <span class="mkdf-property-status">
                                                                                                                    En {{ mb_strtolower($recientes[3]["biz"]) }}
                                                                                                                </span>
                                                                                                            </span>
                                                                                                        </div>
                                                                                                        <div class="mkdf-item-info-bottom">
                                                                                                            <div class="mkdf-item-info-bottom-left">
                                                                                                                <h5 itemprop="name" class="mkdf-pli-title entry-title">
                                                                                                                    <a itemprop="url" href="#" target="_self">
                                                                                                                        {{ $clase->cletter($recientes[3]["type"]) }} en {{ $recientes[3]["neighborhood"] }}
                                                                                                                    </a>
                                                                                                                </h5>
                                                                                                                <div class="mkdf-item-address">
                                                                                                                    <span class="mkdf-item-city">
                                                                                                                        {{ $recientes[3]["bedrooms"] }} Habs {{ $recientes[3]["bathrooms"] }} baños {{ $recientes[3]["parking"] }} parq
                                                                                                                    </span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="mkdf-item-info-bottom-right">
                                                                                                                <span class="mkdf-property-price">
                                                                                                                    <span class="mkdf-property-price-label">$</span><span class="mkdf-property-price-value">{{ str_replace("$ ", "", $recientes[3]["price_format"]) }}</span></span>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <a itemprop="url" class="mkdf-pli-link mkdf-block-drag-link" href="/inmuebles/{{ $clase->replacespacios($recientes[3]["type"]) }}-en-{{ $clase->replacespacios($recientes[3]["biz"]) }}-en-{{ $clase->replacespacios($recientes[3]["neighborhood"]) }}/{{ $recientes[3]["codpro"] }}" target="_self"></a>
                                                                                        </div>
                                                                                    </article>
                                                                                    <article class="mkdf-pl-item mkdf-item-space mkdf-pl-masonry-large-width mkdf-item-featured post-431 property type-property status-publish has-post-thumbnail hentry property-type-building property-feature-ac-heating property-feature-balcony property-feature-dishwasher property-feature-elevator property-feature-fitness-center property-feature-granite-countertops property-feature-laundry-facilities property-feature-modern-kitchen property-feature-pet-friendly property-feature-storage-units property-feature-valet-parking property-feature-walk-in-closets property-feature-washerdryer property-status-for-rent property-county-florida property-city-miami property-neighborhood-brickell property-tag-colorful property-tag-comfortable property-tag-cost-effective property-tag-design property-tag-interior property-tag-listing property-tag-modern property-tag-property" id="431" style="height: 215px; position: absolute; left: 0%; top: 1545px;">
                                                                                        <div class="mkdf-pl-item-inner">
                                                                                            <div class="mkdf-item-top-section">
                                                                                                <div class="mkdf-pli-image">
                                                                                                    <img itemprop="image"src="{{ $recientes[4]["image1"] != "" ? $recientes[4]["image1"] : "/assets/img/1.jpg" }}" class="object-fit-cover" alt="En {{ $recientes[4]["biz"] }}">
                                                                                                </div>
                                                                                                <div class="mkdf-item-top-section-content">
                                                                                                    <div class="mkdf-item-top-section-content-inner">
                                                                                                        <div class="mkdf-item-info-top">
                                                                                                            <span class="mkdf-property-statuses">
                                                                                                                <span class="mkdf-property-status">
                                                                                                                    En {{ mb_strtolower($recientes[4]["biz"]) }} </span>
                                                                                                            </span>
                                                                                                        </div>
                                                                                                        <div class="mkdf-item-info-bottom">
                                                                                                            <div class="mkdf-item-info-bottom-left">
                                                                                                                <h5 itemprop="name" class="mkdf-pli-title entry-title">
                                                                                                                    <a itemprop="url" href="#" target="_self">
                                                                                                                        {{ $clase->cletter($recientes[4]["type"]) }} en {{ $recientes[4]["neighborhood"] }}
                                                                                                                    </a>
                                                                                                                </h5>
                                                                                                                <div class="mkdf-item-address">
                                                                                                                    <span class="mkdf-item-city">
                                                                                                                        {{ $recientes[4]["bedrooms"] }} Habs {{ $recientes[4]["bathrooms"] }} baños {{ $recientes[4]["parking"] }} parq
                                                                                                                    </span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="mkdf-item-info-bottom-right">
                                                                                                                <span class="mkdf-property-price">
                                                                                                                    <span class="mkdf-property-price-label">$</span><span class="mkdf-property-price-value">{{ str_replace("$ ", "", $recientes[4]["price_format"]) }}</span>
                                                                                                                </span>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <a itemprop="url" class="mkdf-pli-link mkdf-block-drag-link" href="/inmuebles/{{ $clase->replacespacios($recientes[4]["type"]) }}-en-{{ $clase->replacespacios($recientes[4]["biz"]) }}-en-{{ $clase->replacespacios($recientes[4]["neighborhood"]) }}/{{ $recientes[4]["codpro"] }}" target="_self"></a>
                                                                                            </div>
                                                                                            <a itemprop="url" class="mkdf-pli-link mkdf-block-drag-link" href="/inmuebles/{{ $clase->replacespacios($recientes[4]["type"]) }}-en-{{ $clase->replacespacios($recientes[4]["biz"]) }}-en-{{ $clase->replacespacios($recientes[4]["neighborhood"]) }}/{{ $recientes[4]["codpro"] }}" target="_self"></a>
                                                                                        </div>
                                                                                    </article>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--version movil últimos inm-->
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mkdf-row-grid-section-wrapper mkdf-content-aligment-center" style="background-color:#f9f7f6">
                            <div class="mkdf-row-grid-section">
                                <div class="vc_row wpb_row vc_row-fluid vc_custom_1510575966468">
                                    <div class="wpb_column vc_column_container vc_col-sm-12">
                                        <div class="vc_column-inner">
                                            <div class="wpb_wrapper">
                                                <div class="mkdf-section-title-holder  mkdf-st-standard mkdf-st-title-center mkdf-st-normal-space ">
                                                    <div class="mkdf-st-inner">
                                                        <h2 class="mkdf-st-title" style="color:#055778">
                                                            ¿Cómo funciona Top Living?
                                                        </h2>
                                                    </div>
                                                </div>
                                                <div class="mkdf-elements-holder   mkdf-three-columns  mkdf-responsive-mode-768 ">
                                                    <div class="mkdf-eh-item   mkdf-horizontal-alignment-center " data-item-class="mkdf-eh-custom-9291">
                                                        <div class="mkdf-eh-item-inner">
                                                            <div class="mkdf-eh-item-content mkdf-eh-custom-9291" style="padding: 63px 7% 0">
                                                                <div class="mkdf-process-holder ">
                                                                    <div class="mkdf-process-image">
                                                                        <img width="200px" src="/assets/img/s1.png" class="attachment-full size-full">
                                                                    </div>
                                                                    <div class="mkdf-process-text-inner al180">
                                                                        <div class="mkdf-process-text">
                                                                            Te brindamos el mejor acompañamiento en el proceso de compra, venta y arriendo
                                                                            de inmuebles. Contamos con plataforma digital, fotografías profesionales y todas
                                                                            las herramientas necesarias para que encuentres tu lugar soñado.
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="mkdf-eh-item   mkdf-horizontal-alignment-center " data-item-class="mkdf-eh-custom-1911">
                                                        <div class="mkdf-eh-item-inner">
                                                            <div class="mkdf-eh-item-content mkdf-eh-custom-1911" style="padding: 63px 7% 0">
                                                                <div class="mkdf-process-holder ">
                                                                    <div class="mkdf-process-image">
                                                                        <img width="200px" src="/assets/img/s2.png" class="attachment-full size-full">
                                                                    </div>
                                                                    <div class="mkdf-process-text-inner al180">
                                                                        <div class="mkdf-process-text">
                                                                            Nuestro equipo te asesorará en el cierre de tu negocio, te ayudamos a pactar el
                                                                            mejor precio de acuerdo a el valor del mercado, estaremos para aclarar las dudas,
                                                                            preguntas e inquietudes que puedan surgir en el proceso.
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="mkdf-eh-item   mkdf-horizontal-alignment-center " data-item-class="mkdf-eh-custom-5749">
                                                        <div class="mkdf-eh-item-inner">
                                                            <div class="mkdf-eh-item-content mkdf-eh-custom-5749" style="padding: 63px 7% 0">
                                                                <div class="mkdf-process-holder ">
                                                                    <div class="mkdf-process-image">
                                                                        <img width="200px" src="/assets/img/s3.png" class="attachment-full size-full">
                                                                    </div>
                                                                    <div class="mkdf-process-text-inner al180">
                                                                        <div class="mkdf-process-text">
                                                                            Entregarte las llaves de tu nuevo hogar es nuestra misión. La comercialización de
                                                                            sus propiedades nuestro gran reto el cual aceptamos con gran responsabilidad y la
                                                                            mejor disposición.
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
                        <div class="mkdf-row-grid-section-wrapper" style="background-color:#E74B3F;">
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
                                                                                <a itemprop="url" href="/contacto" target="_self" style="color: #E74B3F;background-color: #ffffff" class="mkdf-btn mkdf-btn-medium mkdf-btn-solid mkdf-btn-custom-border-hover mkdf-btn-custom-hover-color" data-hover-color="#fff" data-hover-border-color="#fff">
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
                        <div class="mkdf-row-grid-section-wrapper mkdf-content-aligment-center">
                            <div class="mkdf-row-grid-section">
                                <div class="vc_row wpb_row vc_row-fluid vc_custom_1509613558086">
                                    <div class="wpb_column vc_column_container vc_col-sm-12">
                                        <div class="vc_column-inner">
                                            <div class="wpb_wrapper">
                                                <div class="mkdf-section-title-holder  mkdf-st-standard mkdf-st-title-center mkdf-st-normal-space ">
                                                    <div class="mkdf-st-inner">
                                                        <h2 class="mkdf-st-title" style="color:#414142">
                                                            Inmuebles destacados Top Living.
                                                        </h2>
                                                        <br>
                                                    </div>
                                                </div>
                                                <div class="vc_empty_space" style="height: 63px"><span class="vc_empty_space_inner"></span></div>

                                                @if ($destacados != null && count($destacados) > 0)
                                                    <div class="mkdf-property-city-list-holder mkdf-normal-space mkdf-pcl-five-columns">
                                                        <ul class="mkdf-pcl-inner mkdf-outer-space clearfix">
                                                            @php($i = 1)
                                                            @foreach ($destacados["data"] as $destacado)
                                                                <li class="mkdf-pcl-item mkdf-item-space" id="efecto{{ $i }}">
                                                                    <div class="mkdf-pcl-item-inner">
                                                                        <div class="">
                                                                            <span class="mkdf-taxonomy-image">
                                                                                <!--<span class="efecto"></span>-->
                                                                                <img src="{{ $destacado["image1"] != "" ? $destacado["image1"] : "/assets/img/p1.jpg" }}" alt="{{ $destacado["type"] }} en {{ $destacado["biz"] }}" class="image-destacado-index object-fit-cover" height="300px">
                                                                            </span>
                                                                        </div>
                                                                        <div class="mkdf-pcl-item-content oculto{{ $i }}">
                                                                            <div class="mkdf-pcl-item-content-outer">
                                                                                <div class="mkdf-pcl-item-content-inner">
                                                                                    <h5 class="mkdf-pcl-item-title">
                                                                                        Ver.
                                                                                    </h5>
                                                                                    <p class="sobretext">
                                                                                        {{ $clase->cletter($destacado["type"]) }} en {{ $clase->cletter($destacado["neighborhood"]) }}
                                                                                        <!--{{ $destacado["city"] }} -
                                                                                                                {{ $destacado["biz"] }} -
                                                                                                                {{ $destacado["area_cons"] }} -
                                                                                                                {{ $destacado["bedrooms"] }} -
                                                                                                                {{ $destacado["bathrooms"] }} -
                                                                                                                {{ $destacado["parking"] }}-->
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <a itemprop="url" class="mkdf-pcl-item-link efecto" href="/inmuebles/{{ $clase->replacespacios($destacado["type"]) }}-en-{{ $clase->replacespacios($destacado["biz"]) }}-en-{{ $clase->replacespacios($destacado["neighborhood"]) }}/{{ $destacado["codpro"] }}" target="_self"></a>
                                                                    </div>
                                                                </li>
                                                                @php($i++)
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mkdf-row-grid-section-wrapper mkdf-content-aligment-center" style="background-image: url(/assets/img/plano2.png);background-repeat: no-repeat;background-position: bottom; background-position-x: left;">
                            <div class="mkdf-row-grid-section">
                                <div class="vc_row wpb_row vc_row-fluid vc_custom_1510575966468">
                                    <div class="wpb_column vc_column_container vc_col-sm-12">
                                        <div class="vc_column-inner">
                                            <div class="wpb_wrapper">
                                                <div class="mkdf-section-title-holder  mkdf-st-standard mkdf-st-title-center mkdf-st-normal-space ">
                                                    <div class="mkdf-st-inner">
                                                        <div class="mkdf-process-holder ">
                                                            <div class="mkdf-process-image">
                                                                <img width="200px" src="/assets/img/reforma.png" class="attachment-full size-full" alt="a">
                                                            </div>
                                                        </div>
                                                        <h2 class="mkdf-st-title">
                                                            ¡Renueva o rediseña tu espacio!
                                                        </h2>
                                                        <p class="mkdf-process-text" style="font-size: 14px;">
                                                            Te ayudamos a darle un nuevo aire a tu hogar para que vivas en el<br>
                                                            lugar de tus sueños. Contamos con arquitectos y diseñadores que pueden darte la<br>
                                                            mejor asesoría, ajustándose a tu presupuesto.
                                                        </p>
                                                        <br>
                                                        <a itemprop="url" href="/diseno" target="_blank" class="mkdf-btn mkdf-btn-medium mkdf-btn-solid bazul">
                                                            <span class="mkdf-btn-text f22">Leer más</span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="mkdf-elements-holder   mkdf-three-columns  mkdf-responsive-mode-768 ">
                                                    <div class="mkdf-eh-item   mkdf-horizontal-alignment-center " data-item-class="mkdf-eh-custom-9291">
                                                        <div class="mkdf-eh-item-inner">
                                                            <div class="mkdf-eh-item-content mkdf-eh-custom-9291" style="padding: 63px 7% 0">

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
                        <div class="vc_row wpb_row vc_row-fluid vc_custom_1510053207637 mkdf-content-aligment-center" style="background-image: url(/assets/img/plano.png);background-repeat: no-repeat;background-position: center; background-color: #E74B3F; background-position-x: right;">
                            <div class="wpb_column vc_column_container vc_col-sm-12">
                                <div class="vc_column-inner vc_custom_1509972218609">
                                    <div class="wpb_wrapper">
                                        <div class="mkdf-row-grid-section-wrapper ">
                                            <div class="mkdf-row-grid-section">
                                                <div class="vc_row wpb_row vc_inner vc_row-fluid vc_custom_1510822082335">
                                                    <div class="wpb_column vc_column_container vc_col-sm-12">
                                                        <div class="vc_column-inner">
                                                            <div class="wpb_wrapper">
                                                                <div class="mkdf-section-title-holder  mkdf-st-standard mkdf-st-title-center mkdf-st-normal-space ">
                                                                    <div class="mkdf-st-inner">
                                                                        <h2 class="mkdf-st-title" style="color:#fff;">
                                                                            ¿Buscas vivienda fuera de Colombia?
                                                                        </h2>
                                                                        <br><br>
                                                                        <div class="vc_col-sm-5">
                                                                            <img src="/assets/img/logo21.png" width="250px">
                                                                        </div>
                                                                        <div class="vc_col-sm-7">
                                                                            <p style="text-align: left; color:#fff; margin: 0px 0px;">
                                                                                La oferta de inmuebles para inversión en el exterior crece día a día. Te ofrecemos
                                                                                planes y proyectos en otros países, junto a nuestras inmobiliarias aliadas tendrás la
                                                                                mejor guía y buscaremos alternativas para que hagas una excelente inversión.
                                                                                Contarás con un abogado quien dará la mejor asesoría legal y contable en el país
                                                                                donde vayas a invertir, así podrás evitar sanciones o multas por desconocimiento
                                                                                de las leyes.
                                                                            </p>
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
                        <div class="mkdf-row-grid-section-wrapper mkdf-parallax-row-holder mkdf-content-aligment-left">
                            <div class="mkdf-row-grid-section">
                                <div class="vc_row wpb_row vc_row-fluid vc_custom_1510566085927">
                                    <div class="wpb_column vc_column_container vc_col-sm-12">
                                        <div class="vc_column-inner">
                                            <div class="wpb_wrapper">
                                                <div class="mkdf-elements-holder mkdf-one-column mkdf-responsive-mode-768 ">
                                                    <div class="mkdf-eh-item" data-item-class="mkdf-eh-custom-5409" data-768-1024="37px 0 0" data-680-768="12px 0 10px">
                                                        <div class="mkdf-eh-item-inner">
                                                            <div class="mkdf-eh-item-content mkdf-eh-custom-5409">
                                                                <div class="mkdf-call-to-action-holder  mkdf-normal-layout mkdf-content-in-grid mkdf-two-thirds-columns">
                                                                    <div class="mkdf-cta-inner mkdf-grid">
                                                                        <div class="mkdf-cta-text-holder">
                                                                            <div class="mkdf-cta-text">
                                                                                <h4 style="color:#414142">
                                                                                    ¿Necesitas asesoría? estamos para ayudarte, conoce nuestro equipo.
                                                                                </h4>
                                                                            </div>
                                                                        </div>
                                                                        <div class="mkdf-cta-button-holder">
                                                                            <div class="mkdf-cta-button"><a itemprop="url" href="/equipo" target="_self" class="mkdf-btn mkdf-btn-medium mkdf-btn-solid">
                                                                                    <span class="mkdf-btn-text f22">Leer más</span>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mkdf-row-grid-section">
    <div class="vc_row wpb_row vc_row-fluid vc_custom_1510756575991" style="padding-top: 65px;">
    </div>

    @if ($proyectos != null && isset($proyectos["data"]))
        @foreach ($proyectos["data"] as $proyecto)
            <div class="vc_row wpb_row vc_row-fluid vc_custom_1510756575991">
                <div class="wpb_column vc_column_container vc_col-sm-12 vc_col-lg-6">
                    <div class="vc_column-inner">
                        <div class="wpb_wrapper">
                            <div class="mkdf-elements-holder   mkdf-one-column  mkdf-responsive-mode-768 ">
                                <div class="mkdf-eh-item    " data-item-class="mkdf-eh-custom-6284" data-768-1024="0px 0px 0px 0%" data-680-768="0px 0px 0px 0%" data-680="0px 0px 0px 0%">
                                    <div class="mkdf-eh-item-inner">
                                        <div class="mkdf-eh-item-content mkdf-eh-custom-6284" style="padding: 0px 20px 0px 0px">
                                            <img src="{{ count($proyecto["pictures"]) > 0 ? $proyecto["pictures"][0]["url"] : "/assets/img/logo.jpg" }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="wpb_column vc_column_container vc_col-sm-12 vc_col-lg-6">
                    <div class="vc_column-inner">
                        <div class="wpb_wrapper">
                            <div class="mkdf-elements-holder   mkdf-one-column  mkdf-responsive-mode-768 ">
                                <div class="mkdf-eh-item" data-item-class="mkdf-eh-custom-6284" data-768-1024="0px 0px 0px 0%" data-680-768="0px 0px 0px 0%" data-680="0px 0px 0px 0%">
                                    <div class="mkdf-eh-item-inner">
                                        <div class="mkdf-eh-item-content mkdf-eh-custom-6284" style="padding: 0px 20px 0px 0px">
                                            <div class="mkdf-section-title-holder  mkdf-st-standard mkdf-st-title-center mkdf-st-normal-space ">
                                                <div class="mkdf-st-inner">
                                                    <h3 class="mkdf-st-title griso">
                                                        {{ $proyecto["name"] }}
                                                    </h3>
                                                </div>
                                            </div>
                                            <div class="vc_empty_space" style="height: 13px">
                                                <span class="vc_empty_space_inner"></span>
                                            </div>
                                            <div class="wpb_text_column wpb_content_element ">
                                                <div class="wpb_wrapper">
                                                    <p class="just publicat1">
                                                        {{ substr(strip_tags($proyecto["description"], ""), 0, 200) }}...
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="vc_empty_space" style="height: 65px"></div>
                                            <div class="derecha">
                                                <a itemprop="url" href="/proyecto/{{ $clase->replacespacios($proyecto["name"]) }}/{{ $proyecto["code"] }}" target="_self" class="mkdf-btn mkdf-btn-medium mkdf-btn-solid">
                                                    <span class="mkdf-btn-text f20">
                                                        Ver proyecto
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div><br>
        @endforeach
    @endif


</div>
<br><br>

var tipofiltro = $("#tipofiltro");

$("#apartamento").click(function() {
    tipofiltro.val("apartamento");
    //$(this).css("border", "#e64a3f 2px solid");
    $("#resaltaapt").css("color", "#E74B3F");
    $("#resaltacasa").css("color", "#5b5a5a");
    $("#resaltalocal").css("color", "#5b5a5a");
    $("#resaltaofi").css("color", "#5b5a5a");
    //$("#casa").css("border", "none");
    //$("#local").css("border", "none");
    //$("#oficina").css("border", "none");
});

$("#casa").click(function() {
    tipofiltro.val("casa");
    $("#resaltacasa").css("color", "#E74B3F");
    $("#resaltaapt").css("color", "#5b5a5a");
    $("#resaltalocal").css("color", "#5b5a5a");
    $("#resaltaofi").css("color", "#5b5a5a");
    //$(this).css("border", "#e64a3f 2px solid");
    //$("#apartamento").css("border", "none");
    //$("#local").css("border", "none");
    //$("#oficina").css("border", "none");
});

$("#local").click(function() {
    tipofiltro.val("local");
    $("#resaltalocal").css("color", "#E74B3F");
    $("#resaltaapt").css("color", "#5b5a5a");
    $("#resaltacasa").css("color", "#5b5a5a");
    $("#resaltaofi").css("color", "#5b5a5a");
    //$(this).css("border", "#e64a3f 2px solid");5b5a5a
    //$("#casa").css("border", "none");
    //$("#apartamento").css("border", "none");
    //$("#oficina").css("border", "none");
});

$("#oficina").click(function() {
    tipofiltro.val("oficina");
    $("#resaltaofi").css("color", "#E74B3F");
    $("#resaltaapt").css("color", "#5b5a5a");
    $("#resaltacasa").css("color", "#5b5a5a");
    $("#resaltalocal").css("color", "#5b5a5a");
    //$(this).css("border", "#e64a3f 2px solid");
    //$("#casa").css("border", "none");
    //$("#local").css("border", "none");
    //$("#apartamento").css("border", "none");
});

switch (tipofiltro.val()) {
    case "apartamento":
    $("#resaltaapt").css("color", "#E74B3F");
    //$("#apartamento").css("border", "#e64a3f 2px solid");
    break;
    case "casa":
    $("#resaltacasa").css("color", "#E74B3F");
    //$("#casa").css("border", "#e64a3f 2px solid");
    break;
    case "local":
    $("#resaltalocal").css("color", "#E74B3F");
    //$("#local").css("border", "#e64a3f 2px solid");
    break;
    case "oficina":
    $("#resaltaofi").css("color", "#E74B3F");
    //$("#oficina").css("border", "#e64a3f 2px solid");
    break;
}

$(".price_input").on({
    "focus": function (event) {
        $(event.target).select();
    },
    "keyup": function (event) {
        $(event.target).val(function (index, value ) {
            return value.replace(/\D/g, "")
            // .replace(/([0-9])([0-9]{2})$/, "$1.$2")
            .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ",");
        });
    }
});

$("#imageGallery").lightSlider({
    gallery:false,
    item:3,
    loop:true,
    thumbItem:6,
    slideMargin:0,
    enableDrag: false,
    pager: false,
    currentPagerPosition:"left",
    selector: ".item",
    responsive : [
        {
            breakpoint: 800,
            settings: {
                item: 1
            }
        }
    ],
    onSliderLoad: function(el) {
        el.lightGallery({
            selector: "#imageGallery .lslide"
        });
    }
});

//Control de arriendo y venta del index
$("#index_comprar").click(function() {
    $(this).addClass("selected_biz_index");

    $(this).removeClass("non_selected_biz_index");
    $("#index_arrendar").removeClass("selected_biz_index");
    $("#index_arrendar").addClass("non_selected_biz_index");

    $("#gestionfiltro").val("venta");
});

$("#index_arrendar").click(function() {
    $(this).addClass("selected_biz_index");

    $(this).removeClass("non_selected_biz_index");
    $("#index_comprar").removeClass("selected_biz_index");
    $("#index_comprar").addClass("non_selected_biz_index");

    $("#gestionfiltro").val("arriendo");
});
//Final del control de arriendo y venta del index

//Función de modales
$(".openModal").on("click", function() {
    var href = $(this).attr("href");
    $(href).css({"opacity":"1", "pointer-events":"auto"});
});

$(".close").on("click",function() {
    $(".modalDialog").css({"opacity":"0","pointer-events":"none"});
});
//Final de modal function

//Función para abrir y cerrar el menu
$("#header-mobile-opener").on("click", function() {
    if ($("#header-mobile").is(":visible")) {
        $("#header-mobile").css({"display": "none"});
    } else {
        $("#header-mobile").css({"display": "block"});
    }
});

//Filtros de cantidad de baños y habitaciones
$("#more_bathrooms").on("click", function() {
    var baths = $("#banosfiltro").val();
    if (parseInt(baths) < 10) {
        $("#banosfiltro").val(parseInt(baths)+1);
    }
});

$("#less_bathrooms").on("click", function() {
    var baths = $("#banosfiltro").val();
    if (parseInt(baths) > 0) {
        $("#banosfiltro").val(parseInt(baths)-1);
    }
});

$("#more_bedrooms").on("click", function() {
    var habs = $("#habitacionesfiltro").val();
    if (parseInt(habs) < 10) {
        $("#habitacionesfiltro").val(parseInt(habs)+1);
    }
});

$("#less_bedrooms").on("click", function() {
    var habs = $("#habitacionesfiltro").val();
    if (parseInt(habs) > 0) {
        $("#habitacionesfiltro").val(parseInt(habs)-1);
    }
});

$(".enviando").hide();
$(".enviado").hide();
$("#form-contacto").submit(function( event ) {
    $(".enviando").show();
    $.post("/svr/form", $("#form-contacto").serialize(), function(data) {
        if (data.status == 1) {
            $(".enviando").hide();
            $(".enviado").show();
            $("#form-contacto").trigger("reset");
        } else {
            alert("El mensaje no ha podido enviarse, por favor intente nuevamente");
        }
    }, "json");
    //alert("Se envio el formulario");
    event.preventDefault();
});

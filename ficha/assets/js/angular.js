(function(){

    var app = angular.module('app', [], function($interpolateProvider) {
        $interpolateProvider.startSymbol('<%');
        $interpolateProvider.endSymbol('%>');
    });

    app.filter('cletter', function() {
        return function(input, scope) {
            if (input!=null){
                input = input.toLowerCase();
                return input.substring(0,1).toUpperCase() + input.substring(1);
            } else {
                return input
            }
        }
    });

    app.filter('replace', function() {
        return function(input, simbol1, simbol) {
            if (input!=null){
                if (((input.indexOf(simbol1)) >=0) || ( (input.search(" ")) >=0 ) ) {
                    input = input.replace((simbol1 ? simbol1 : " "), (simbol ? simbol : "-") );
                    return input
                };
                return input;
            }

        }
    });

    app.filter('removeHTMLTags', function() {
        return function(text) {
            return  text ? String(text).replace(/<[^>]+>/gm, '') : '';
        };
    });

    app.filter('validateURL', function() {
        return function(input) {
            if (input != null){
                var cadena = input;
                var siesweb = /http:\/\//g.exec(cadena);
                if (!siesweb) {
                    input = "http://" + input;
                } else {
                    input = input;
                }
                return input;
            }
        }
    });

    app.filter('trim', function() {
        return function(input, simbol1, simbol) {
            if (input!=null){
                return input.trim();
            }

        }
    });

    app.filter('trusurl', ['$sce', function($sce) {
        return function(val,scope) {
            if (val != null) {
                var val2 = val;
                var arraytube = val2.split("/");

                if (arraytube['0'] != 'https:') {
                    var condicionwa = arraytube['1'];
                } else {
                    var condicionwa = arraytube['3'];
                }

                var validationtime = condicionwa.split("&");
                var condicionwa = validationtime['0'];
                if (condicionwa!= null) {
                    var condicionwa2 = condicionwa.replace("watch?v=","" );
                    var urlready = "https://youtube.com/embed/" + condicionwa2;
                    return $sce.trustAsResourceUrl(urlready);
                } else {
                    return val;
                }
            } else {
                return val;
            };
        }
    }]);

    app.filter('unsafe', function($sce) {
        return $sce.trustAsHtml;
    });

    app.filter('replacespacios', function() {
        return function(input) {
            if (input!=null){
                input = input.replace(/\s/g,'-');
                return input;
            }
        }
    });

    app.factory("MyService", function() {
        return {
            data: {}
        };
    });
    app.service('serveData', [function () {
        return {
            qty : 0
        };
    }])

    app.controller('Ctrl1', ['$scope', 'serveData', function ($scope, serveData) {
        $scope.obj = serveData;
    }]);

    app.controller('Ctrl2', ['$scope', 'serveData', function ($scope, serveData) {
        $scope.obj = serveData;
    }]);

    app.directive("repeatEnd", function() {
        return {
            restrict: "A",
            link: function (scope, element, attrs) {
                if (scope.$last) {
                    scope.$eval(attrs.repeatEnd);
                }
            }
        };
    });

    //Inmuebles Destacados
    app.controller('MainDestacados', function($scope, $http, $timeout) {
        $scope.destacados = function(limite) {
            $http.get('/svr/inmuebles/destacados/'+ limite)
            .then(function(response) {
                $scope.inmueblesDestacados = response.data.data;
                // console.log(response.data);
                $scope.onEnd = function() {
                    $timeout(function() {
                        //alert('all done');
                        $('#owl-home-properties').owlCarousel({
                            loop: true,
                            margin: 30,
                            nav: true,
                            navText: ["<i class='fa fa-angle-left'></i>","<i class='fa fa-angle-right'></i>"],
                            autoplay: true,
                            dots: false,
                            autoplayTimeout: 2500,
                            autoplayHoverPause: true,
                            responsive:{
                                0:{
                                    items: 1,
                                    nav: true
                                },
                                600:{
                                    items: 2,
                                    nav: false
                                },
                                1000:{
                                    items: 4,
                                    nav: true,
                                    loop: false
                                }
                            }
                        });
                    });
                };
            })
            .catch(function(response) {
                // console.error('Gists error', response.status, response.data);
            });
        }
    });

    //Inmuebles Destacados en Venta
    app.controller('VentaDestacados', function($scope, $http, $timeout) {
        $scope.destacados = function(limite) {
            $http.get('/svr/inmuebles/destacados/venta/' + limite)
            .then(function(response) {
                $scope.inmueblesDestacadosVenta = response.data.data;
                // console.log(response.data);
                $scope.onEnd = function() {
                    $timeout(function() {
                        //alert('all done');
                        $('#owl-properties').owlCarousel({
                            loop: true,
                            margin: 15,
                            nav: true,
                            navText: ["<i class='fa fa-angle-left'></i>","<i class='fa fa-angle-right'></i>"],
                            autoplay: true,
                            dots: false,
                            autoplayTimeout: 2500,
                            autoplayHoverPause: true,
                            responsive:{
                                0:{
                                    items: 1,
                                    nav: true
                                },
                                600:{
                                    items: 2,
                                    nav: false
                                },
                                1000:{
                                    items: 3,
                                    nav: true,
                                    loop: false
                                }
                            }
                        });
                    });
                };
            })
            .catch(function(response) {
                // console.error('Gists error', response.status, response.data);
            });
        }
    });

    //Inmuebles Destacados en Arriendo
    app.controller('ArriendoDestacados', function($scope, $http, $timeout) {
        $scope.destacados = function(limite) {
            $http.get('/svr/inmuebles/destacados/arriendo/' + limite)
            .then(function(response) {
                $scope.inmueblesDestacadosArriendo = response.data.data;
                // console.log(response.data);
                $scope.onEnd = function() {
                    $timeout(function() {
                        //alert('all done');
                        $('#owl-properties').owlCarousel({
                            loop: true,
                            margin: 15,
                            nav: true,
                            navText: ["<i class='fa fa-angle-left'></i>","<i class='fa fa-angle-right'></i>"],
                            autoplay: true,
                            dots: false,
                            autoplayTimeout: 2500,
                            autoplayHoverPause: true,
                            responsive:{
                                0:{
                                    items: 1,
                                    nav: true
                                },
                                600:{
                                    items: 2,
                                    nav: false
                                },
                                1000:{
                                    items: 3,
                                    nav: true,
                                    loop: false
                                }
                            }
                        });
                    });
                };
            })
            .catch(function(response) {
                // console.error('Gists error', response.status, response.data);
            });
        }
    });

    //Aliados de la Inmobiliaria
    app.controller('Aliadas', function($scope, $http, $timeout) {
        $scope.aliadas = function(limite) {
            $http.get('/svr/inmobiliaria/aliadas/' + limite)
            .then(function(response) {
                $scope.aliados = response.data.data;
                // console.log(response.data);
                $scope.onEnd = function() {
                    $timeout(function() {

                    });
                };
            })
            .catch(function(response) {
                // console.error('Gists error', response.status, response.data);
            });
        }
    });

    //Noticias de la Inmobiliaria
    app.controller('Novedades', function($scope, $http, $timeout) {
        $scope.noticias = function(limite, tipo) {
            $http.get('/svr/inmobiliaria/noticias/' + limite + '/' + tipo)
            .then(function(response) {
                $scope.noticias = response.data.data;
                // console.log(response.data);
                $scope.onEnd = function() {
                    $timeout(function() {
                        //alert('all done');
                        $('#owl-testimonial').owlCarousel({
                            loop: true,
                            margin: 15,
                            nav: true,
                            navText: ["<i class='fa fa-angle-left'></i>","<i class='fa fa-angle-right'></i>"],
                            autoplay: true,
                            dots: false,
                            autoplayTimeout: 2500,
                            autoplayHoverPause: true,
                            responsive:{
                                0:{
                                    items: 1,
                                    nav: true
                                },
                                600:{
                                    items: 2,
                                    nav: false
                                },
                                1000:{
                                    items: 3,
                                    nav: true,
                                    loop: false
                                }
                            }
                        });
                    });
                };
            })
            .catch(function(response) {
                // console.error('Gists error', response.status, response.data);
            });
        }
    });

    //Inmuebles recientes
    app.controller('Maininmuebles', function($scope,$http, $timeout, generalfactory) {
        $scope.inmuebles = function(limite, filtro) {
            $http.get('/svr/inmuebles/' + limite + "/" + filtro)
            .then(function(response) {
                $scope.inmueblesRecientes = response.data.data;
            })
            .catch(function(response) {
                // console.error('Gists error', response.status, response.data);
            });
        }
    });

    //Comparar Inmuebles
    app.controller('ComparativoInmuebles', function($scope,$http, $timeout) {

        $scope.inmuebles = function() {
            var compare = $("#comparativo").val();

            $('#modalInmuebles').modal('show');

            $http.get("/svr/comparativo/inmuebles/" + compare)
            .then(function(response) {
                $scope.comparativo = response.data.data;
            })
            .catch(function(response) {
                // console.error('Gists error', response.status, response.data);
            });
        }

        //var codigos = [];
        $scope.quitar = function(codigo) {
            var compare = $("#comparativo").val();
            var valores_predefinidos = compare.split(",");

            $(valores_predefinidos).each(function(i, val) {
                if (val != 0) {
                    //codigos.push(parseInt(val));

                    $("#comparativoInmuebles" + codigo).addClass("hidden");
                    $("#comparar" + codigo).removeClass("hidden");
                    $("#comparando" + codigo).addClass("hidden");
                }
            });
            codigos.splice($.inArray(codigo, codigos), 1);

            console.log(codigos);

            $("#comparativo").val(codigos);
        }
    });

    //Inmuebles Similares
    app.controller('Similares', function($scope,$http, $timeout, generalfactory) {
        $scope.inmuebles = function(inmueble, cantidad) {
            $http.get("/svr/similares/" + inmueble + "/" + cantidad)
            .then(function(response) {
                $scope.inmueblesSimilares = response.data.data;
                console.log(response.data);
            })
            .catch(function(response) {
                // console.error('Gists error', response.status, response.data);
            });
        }
    });

    //Biz
    app.controller('Gestiones', function($scope, $http, $timeout, generalfactory) {
        $scope.generalfactory = generalfactory;
        $scope.gestiones = function(gestion) {
            $http.get('/svr/gestionesApi')
            .then(function(response) {
                $scope.gestiones = response.data;
                var log = [];
                angular.forEach($scope.gestiones, function(value, key) {
                    this.push(value);
                }, log);
                $scope.gestioness = log;

                gestion != "" ? generalfactory.biz = gestion : "";
                //console.log(log);

            })
            .catch(function(response, status) {
                // error
                // console.log('error!'+status)
                // console.log(response.data)
            })
        }
    });

    //Ciudades
    app.controller('Ciudades', function($scope, $http, $timeout, generalfactory) {
        $scope.generalfactory = generalfactory;
        $scope.ciudades = function(ciudad) {
            $http.get('/svr/ciudadesApi')
            .then(function(response) {
                $scope.ciudades = response.data;
                var log = [];
                angular.forEach($scope.ciudades, function(value, key) {
                    this.push(value);
                }, log);

                if (log.length > 1) {
                    $scope.ciudadess = log;
                } else {
                    $scope.ciudadess = $scope.ciudades["data"];
                    var ciudades = $scope.ciudades["data"];
                }

                ciudad != "" ? generalfactory.city = ciudad : "";
                // console.log(ciudades);
            })
            .catch(function(response) {
                // error
                // console.log('error!',status)
                // console.log(response.data)
            })
        }
    });

    //Types
    app.controller('Tipos', function($scope, $http, $timeout, generalfactory) {
        $scope.generalfactory = generalfactory;
        $scope.tipos = function(tipo) {
            $http.get('/svr/tiposApi')
            .then(function(response){
                $scope.tipos = response.data;
                // console.log(response.data);
                var log = [];
                angular.forEach($scope.tipos, function(value, key) {
                    this.push(value);
                }, log);
                $scope.tiposs = log;

                // tipo != "" ? generalfactory.tipo = tipo : "";
                // console.log(log);

            })
            .catch(function(response,status) {
                // error
                // console.log('error!'+status)
                // console.log(resonse.data)
            })
        }
    });

    //Zone
    app.controller('Zonas', function($scope, $http, $timeout, generalfactory) {
        $scope.generalfactory = generalfactory;
        $scope.zonas = function(zonas) {
            $http.get('/svr/ZonasApi')
            .then(function(response) {
                $scope.zonas = response.data;
                var log = [];
                angular.forEach($scope.zonas, function(value, key) {
                    this.push(value);
                }, log);
                $scope.zonass = log;
                // console.log(log);
                zonas != "" ? generalfactory.zone = zonas : "";
            })
            .catch(function(response, status) {
                // error
                // console.log('error!'+status)
                // console.log(data)
            })
        }
    });

    //Asesores
    app.controller('Agentes', function($scope, $http, $timeout) {
        $scope.agentes = function() {
            $http.get('/svr/agentesApi/30')
            .then(function(response) {
                $scope.agentess = response.data;
            })
            .catch(function(response, status) {

            })
        }
    });

    //Habitaciones
    app.controller('Habitaciones', function($scope, $http, $timeout, generalfactory) {
        $scope.generalfactory = generalfactory;
        $scope.habitaciones = function(bedrooms) {
            $scope.habitacioness = [
            { name: '1 Habitacion', value: '1'},
            { name: '2 Habitaciones', value: '2'},
            { name: '3 Habitaciones', value: '3'},
            { name: '4 Habitaciones', value: '4'},
            { name: '5 Habitaciones o mas', value: '5'}
            ];

            bedrooms != "" ? generalfactory.bedrooms = bedrooms : "";
        }
    });

    //Baños
    app.controller('Bathrooms', function($scope, $http, $timeout, generalfactory) {
        $scope.generalfactory = generalfactory;
        $scope.bathrooms = function(bathroom) {
            $scope.banoss = [
            { name: '1 Baño', value: '1'},
            { name: '2 Baños', value: '2'},
            { name: '3 Baños', value: '3'},
            { name: '4 Baños', value: '4'},
            { name: '5 Baños o mas', value: '5'}
            ];

            bathroom != "" ? generalfactory.bathroom = bathroom : "";
        }
    });

    //Consulta de grupos de la inmobiliaria
    app.controller("Menu", function ($scope, $http, $timeout) {
        $scope.grupos = function() {
            $http.get("/svr/grupos")
            .then(function(response) {
                $scope.grupos = response.data
                var log = [];
                angular.forEach($scope.grupos, function(value, key) {
                    this.push(value);
                }, log);
                $scope.grupos = log[0];
            })
            .catch(function(response, status){
            })
        }
    });

    // Mapa de la sección del Contacto del Inmueble
    app.controller('Web', function($scope, $http, $timeout) {
        $scope.web = function(){
            $http.get('/site.json?V.2')
            .then(function(response){
                $scope.web = response.data[0];
                $scope.nosotros = response.data[0].wpnosotros;
                $scope.servicios = response.data[0].wpservicios;
                $scope.contactos = response.data[0].wpcontactos;
                $scope.redes = response.data[0].wpredes;
                $scope.wpdocumentos = response.data[0].wpdocumentos;
                var lat = $scope.contactos[0].latitud;
                var longi = $scope.contactos[0].longitud;
                // console.log(lat + "" + longi)
                var map = L.map('map2', { zoomControl:true }).setView([lat,longi], 16);
                //
                //L.tileLayer('http://66.228.45.167/osm_tiles/{z}/{x}/{y}.png', {
                    L.tileLayer('http://maps.domus.la/osm/{z}/{x}/{y}.png', {
                        maxZoom: 18,
                        attribution: 'Map data &copy; <a href="http://openstreetmap.org">OpenStreetMap</a> contributors, ' +
                        '<a href="http://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>'
                    }).addTo(map);
                    L.marker([lat,longi]).addTo(map);

                    $scope.acordion = function(){
                        $timeout(function(){
                            $('.panel-heading a[data-toggle="collapse"]').on('click', function () {
                                if ($(this).closest('.panel-heading').hasClass('active')) {
                                    $(this).closest('.panel-heading').removeClass('active');
                                } else {
                                    $('.panel-heading a[data-toggle="collapse"]').closest('.panel-heading').removeClass('active');
                                    $(this).closest('.panel-heading').addClass('active');
                                }
                            });
                        }, 1);
                    };

                })
            .catch(function(response, status){
                // console(response+status);
            })
        }
    });


    app.controller('Mapacontacto', function($scope){
    });

    // Mapa del Detalle del Inmueble
    app.controller('Detalle', function($scope, $http, $timeout) {
        $scope.detalle = function() {

            var latx = $("#latitude").val();
            var longx = $("#longitude").val();

            var myIcon = L.icon({
                iconUrl: '/assets/img/map2.png'
            });

            var map = L.map('map', { zoomControl:true }).setView([latx,longx], 12);
            L.tileLayer('https://maps.domus.la/osm/{z}/{x}/{y}.png', {
                maxZoom: 15,
                attribution: 'Map data &copy; <a href="https://openstreetmap.org">OpenStreetMap</a> contributors, ' +
                '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>'
            }).addTo(map);

            L.marker([latx,longx]).addTo(map);

        }
    });

    // Detalle de un proyecto
    app.controller('DetalleProyecto', function($scope, $http, $timeout) {
        $scope.detalle = function(id) {
            $http.get('/svr/detalle/proyecto/' + id)
            .then(function(response) {
                $scope.inmueble = response.data[0];
                $scope.imagenes = response.data[0].images;
                $scope.amenities = response.data[0].amenities;
                // console.log(response.data.data[0].images);+

                $scope.onEnd = function() {
                    $timeout(function() {
                        //alert('all done');

                        $('#imageGallery').lightSlider({
                            gallery:true,
                            item:1,
                            loop:true,
                            thumbItem:6,
                            slideMargin:0,
                            enableDrag: false,
                            currentPagerPosition:'left',
                            selector: '.item',
                            onSliderLoad: function(el) {
                                el.lightGallery({
                                    selector: '#imageGallery .lslide'
                                });
                            }
                        });

                    }, 1);
                };

                var inmueble = response.data;

                var latx = inmueble[0].latitude;
                var longx = inmueble[0].longitude;

                var latitude = parseFloat(latx);
                var longitude = parseFloat(longx);

                var uluru = {lat: latitude, lng: longitude};

                var map = new google.maps.Map(document.getElementById('mapa'), {
                    zoom: 18,
                    center: uluru
                });
                var marker = new google.maps.Marker({
                    position: uluru,
                    map: map
                });
            })
            .catch(function(response) {
                // console.error('Gists error', response.status, response.data);
            });
        }
    });

    // Detalle de la noticia
    app.controller('Noticia', function($scope, $http, $timeout) {
        $scope.noticia = function(id) {
            $http.get('/svr/inmobiliaria/noticia/' + id)
            .then(function(response) {
                $scope.noticia = response.data.data[0];
                var noticia = response.data.data;
                console.log(noticia);
            })
            .catch(function(response) {
                // console.error('Gists error', response.status, response.data);
            });
        }
    });

    // Detalle de Empresa
    app.controller('Empresa', function($scope, $http, $timeout) {
        $scope.empresa = function() {
            $http.get('/svr/inmobiliaria/empresa')
            .then(function(response) {
                $scope.empresa = response.data;
                var empresa = response.data;
                console.log(empresa);
            })
            .catch(function(response) {
                // console.error('Gists error', response.status, response.data);
            });
        }
    });

    //Inmuebles Filtro
    app.factory('generalfactory', function($http, $timeout){
        var generalfactory = function(){};
        return generalfactory;
    });

    app.controller("AgendarController", function($scope) {

        $scope.horas = [];

        $scope.changeDate = function() {
            var fecha = $("#datepicker").val();
            var momentico = moment(fecha, "YYYY-MM-DD HH:mm:ss").day();
            var tomorrow = moment().add(1, "days").day();

            var now = moment().hour();

            if (momentico == tomorrow && momentico != 6 && momentico != 0) {
                if (now < 12) {
                    $scope.horas = [
                    { name: "8:00 am", value: "08:00:00"},
                    { name: "8:30 am", value: "08:30:00"},
                    { name: "9:00 am", value: "09:00:00"},
                    { name: "9:30 am", value: "09:30:00"},
                    { name: "10:00 am", value: "10:00:00"},
                    { name: "10:30 am", value: "10:30:00"},
                    { name: "11:00 am", value: "11:00:00"},
                    { name: "11:30 am", value: "11:30:00"},
                    { name: "2:00 pm", value: "14:00:00"},
                    { name: "2:30 pm", value: "14:30:00"},
                    { name: "3:00 pm", value: "15:00:00"},
                    { name: "3:30 pm", value: "15:30:00"},
                    { name: "4:00 pm", value: "16:00:00"},
                    { name: "4:30 pm", value: "16:30:00"}
                    ];
                } else {
                    $scope.horas = [
                    { name: "2:00 pm", value: "14:00:00"},
                    { name: "2:30 pm", value: "14:30:00"},
                    { name: "3:00 pm", value: "15:00:00"},
                    { name: "3:30 pm", value: "15:30:00"},
                    { name: "4:00 pm", value: "16:00:00"},
                    { name: "4:30 pm", value: "16:30:00"}
                    ];
                }
            } else if (momentico == 6 && now < 12) {
                $scope.horas = [
                { name: "8:00 am", value: "08:00:00"},
                { name: "8:30 am", value: "08:30:00"},
                { name: "9:00 am", value: "09:00:00"},
                { name: "9:30 am", value: "09:30:00"},
                { name: "10:00 am", value: "10:00:00"},
                { name: "10:30 am", value: "10:30:00"},
                { name: "11:00 am", value: "11:00:00"},
                { name: "11:30 am", value: "11:30:00"},
                { name: "12:00 m", value: "12:00:00"}
                ];
            } else if (momentico == 0) {
                $scope.horas = [
                { name: "No es posible agendar el domingo", value: ""}
                ];
            } else {
                if (fecha != "") {
                    $scope.horas = [
                    { name: "8:00 am", value: "08:00:00"},
                    { name: "8:30 am", value: "08:30:00"},
                    { name: "9:00 am", value: "09:00:00"},
                    { name: "9:30 am", value: "09:30:00"},
                    { name: "10:00 am", value: "10:00:00"},
                    { name: "10:30 am", value: "10:30:00"},
                    { name: "11:00 am", value: "11:00:00"},
                    { name: "11:30 am", value: "11:30:00"},
                    { name: "2:00 pm", value: "14:00:00"},
                    { name: "2:30 pm", value: "14:30:00"},
                    { name: "3:00 pm", value: "15:00:00"},
                    { name: "3:30 pm", value: "15:30:00"},
                    { name: "4:00 pm", value: "16:00:00"},
                    { name: "4:30 pm", value: "16:30:00"}
                    ];
                } else {
                    $scope.horas = [];
                }
            }
        }

    });

    var codigos = [];

    app.controller('Filtro', function($scope,$http, $timeout, generalfactory, $filter) {
        $scope.generalfactory = generalfactory;

        $scope.filtrar = function() {
            console.log(generalfactory.tipo);
        }

        $scope.comparar = function(codigo) {

            if (codigo == 0) {

                codigos = [];

                var compare = $("#comparativo").val();
                var valores_predefinidos = compare.split(",");

                $(valores_predefinidos).each(function(i, val) {
                    if (val != 0) {
                        codigos.push(parseInt(val));
                        $("#comparar" + val).addClass("hidden");
                        $("#comparando" + val).removeClass("hidden");
                    }
                });

            } else {

                if (codigos.includes(codigo)) {
                    codigos.splice($.inArray(codigo, codigos), 1);
                    $("#comparar" + codigo).removeClass("hidden");
                    $("#comparando" + codigo).addClass("hidden");
                } else {
                    codigos.push(codigo);
                    $("#comparar" + codigo).addClass("hidden");
                    $("#comparando" + codigo).removeClass("hidden");
                }

                $("#comparativo").val(codigos);
            }

            if (codigos.length > 0) {
                $("#comparar-inmuebles").fadeIn("slow");
            } else {
                $("#comparar-inmuebles").fadeOut("slow");
            }

            console.log(codigos);

        }

        $scope.filtrados = function(cantidad, filtros, locationUser = 0) {
            // console.log('entro a filtrados');
            $http.get('/svr/filtroApi/'+ cantidad +"/"+ filtros)
            .then(function(response) {

                var map = L.map("mapa", { zoomControl:true });

                var filtrin = response.data.data;

                markers = [];

                if (locationUser == 0) {
                    if (filtrin.length != 0 ) {
                        var lati = filtrin[0].latitude.toString();
                        var long = filtrin[0].longitude.toString();
                    } else {
                        var lati = "4.709876";
                        var long = "-74.071423";
                    }
                    console.log("funciona");
                } else {
                    console.log("Funciona");
                    //map.locate({setView: true, maxZoom: 12});
                }

                map.setView([lati, long], 12);

                var myIcon = L.icon({
                    iconUrl: '/assets/img/map.png'
                });

                L.tileLayer('https://maps.domus.la/osm/{z}/{x}/{y}.png', {
                    maxZoom: 17,
                    attribution: 'Map data &copy; <a href="https://openstreetmap.org">OpenStreetMap</a> contributors, ' +
                    '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a> | ' +
                    '<a href="https://domus.la">Domus CRM inmobiliario</a>'
                }).addTo(map);

                for(i in filtrin) {

                    var latx = filtrin[i].latitude;
                    var longx = filtrin[i].longitude;

                    var aurl_in = '/inmuebles/'+ filtrin[i]["type"].toLowerCase() +'-en-'+filtrin[i]["biz"].toLowerCase() +  '-en-' + filtrin[i]["neighborhood"].toLowerCase() + '/' + filtrin[i]["codpro"];

                    var redir = '/inmuebles/'+ filtrin[i]["type"].toLowerCase() +'-en-'+ filtrin[i]["biz"].toLowerCase() + '-en-' + filtrin[i]["neighborhood"].toLowerCase() + '/' + filtrin[i]["codpro"];

                    var urlinspacios = redir.replace(/\s/g,'-');

                    var contentString = '<div id="content" class="map-content">'+
                    '<div class="row">'+
                    '<div class="col-md-6">'+
                    '<a href="' + urlinspacios + '"><img src="' + filtrin[i]["image"] + '" alt="" width="100%" />' +
                    '</a>'+
                    '</div>'+
                    '<div class="col-md-6">'+
                    '<strong class="capitalized">' +
                    filtrin[i]["type"].toLowerCase() +
                    ' en '+ filtrin[i]["biz"].toLowerCase() +
                    ' en ' + filtrin[i]["neighborhood"].toLowerCase() +
                    '</strong>'+
                    '<p> Precio '+ filtrin[i]["price_format"] +'<br />'+
                    'Ciudad '+ filtrin[i]["city"] + '<br />'+
                    'Área '+ filtrin[i]["area_cons"] +'</p>'+
                    '<a role="button" href="' + urlinspacios +
                    '" class="btn btn-default">Ver más</a>' +
                    '</div>'+
                    '</div>'+
                    '</div>'+
                    '</div>';

                    L.marker([latx, longx], {icon: myIcon}).addTo(map).bindPopup(contentString);
                }
            })
            .catch(function(response) {
                // console.error('Gists error', response.status, response.data);
            });

        };

        $scope.ejecutar = function(pagei) {
            // console.log(pagei);
            $.post("lista.php", { page: pagei } );
            $(location).attr('href', 'lista.php');
        }

        $scope.limpiar = function() {
            var strlista = "/busqueda/pagina/1";
            $('.loader-bg-inm').fadeIn();
            window.location.href = strlista;
        }

        $scope.cambiozona = function (page, busquedaUrl) {

            if (typeof busquedaUrl == "undefined") {
                busquedaUrl = "/busqueda";
            }

            //Validamos el código del inmueble
            var codigo = null;

            if (typeof($('#codigo').val()) != "undefined" && $('#codigo').val() != "") {
                codigo = $('#codigo').val();
            }
            //Listo el código del inmueble

            //Gestión del inmueble
            var gestion = null;

            if ($('#gestionfiltro') != undefined && $('#gestionfiltro option:selected').val() != "") {
                gestion = $('#gestionfiltro').val().toLowerCase().trim().replace('/','-');
            }
            //Lista la gestión del inmueble

            //Seguimos con la ciudad del inmueble
            var ciudad = null;

            if (typeof($('#ciudadfiltro').val()) != "undefined" && $('#ciudadfiltro option:selected').val() != "") {
                ciudad = $('#ciudadfiltro').val().toLowerCase().trim().replace(/\s/g,'-');
            } else {
                //alert("Debe seleccionar una ciudad para continuar");
                //return false;
            }
            //Final de la ciudad

            //Seguimos con la zona del inmueble
            var zona = null;

            if (typeof($('#zonafiltro').val()) != "undefined" && $('#zonafiltro option:selected').val() != "") {
                zona = $('#zonafiltro').val().toLowerCase().trim().replace(/\s/g,'-');
            }
            //Final de la zona

            //Seguimos con el tipo del inmueble
            var tipo = null;

            if ($('#tipofiltro') != undefined && $('#tipofiltro option:selected').val() != "") {
                tipo = $('#tipofiltro').val();
            }
            //Final de el tipo del inmueble

            //Seguimos con el barrio del inmueble
            var barrio = null;

            if ($('#barriofiltro') != undefined && $('#barriofiltro option:selected').val() != "") {
                var barrio = $("#barriofiltro").val().toLowerCase().trim().replace(/\s/g,'-');
            }
            //Final de el barrio del inmueble

            var areamin = $("#areaslider").val().toString().split(";")[0];
            var areamax = $("#areaslider").val().toString().split(";")[1];
            var minbedroom = $("#habitacioneslider").val().toString().split(";")[0];
            var maxbedroom = $("#habitacioneslider").val().toString().split(";")[1];
            var minbathroom = $("#banioslider").val().toString().split(";")[0];
            var maxbathroom = $("#banioslider").val().toString().split(";")[1];
            var minparking = $("#parqueaderoslider").val().toString().split(";")[0];
            var maxparking = $("#parqueaderoslider").val().toString().split(";")[1];
            var orden = $("#ordenfiltro").val();
            var arrmin = null
            var arrmax = null
            var preciomin = null;
            var preciomax = null;
            var comparativo = $("#comparativo").val();
            var sede = $("#sede").val();

            var precioarriendo = $("#precioarriendo").val().toString().split(";");
            var precioventa = $("#precioventa").val().toString().split(";");

            if (gestion == "arriendo") {
                arrmin = precioarriendo[0];
                arrmax = precioarriendo[1];
            } else if (gestion == "venta") {
                preciomin = precioventa[0];
                preciomax = precioventa[1];
            }

            var caracteristicas = "";

            if ($("#field-1").prop("checked") == true) {
                caracteristicas += "" + $("#field-1").val().toString() + ",";
            }

            if ($("#field-2").prop("checked") == true) {
                caracteristicas += "" + $("#field-2").val().toString() + ",";
            }

            if ($("#field-3").prop("checked") == true) {
                caracteristicas += "" + $("#field-3").val().toString() + ",";
            }

            if ($("#field-4").prop("checked") == true) {
                caracteristicas += "" + $("#field-4").val().toString() + ",";
            }

            if ($("#field-5").prop("checked") == true) {
                caracteristicas += "" + $("#field-5").val().toString() + ",";
            }

            if ($("#field-6").prop("checked") == true) {
                caracteristicas += "" + $("#field-6").val().toString() + ",";
            }

            //Final del precio de arriendo del inmueble

            //y organizarlos
            var strlista = busquedaUrl;
            if (page != null) {
                // console.log(page);
                strlista += '/pagina/'+ page;
            } else {
                strlista += '/pagina/1';
            }

            if (orden != null && orden != '') {
                strlista += '/orden/' + orden;
            }

            if (zona != null && zona != '' && zona != 'zona(todas)') {
                strlista += '/zona/'+ zona;
            }

            if (gestion != null && gestion != '' && gestion != 'gestión(todos)') {
                strlista += '/gestion/'+ gestion;
            }

            if (tipo != null && tipo != '' && tipo !='tipo(todos)') {
                strlista += '/tipo/' + tipo;
            }

            if (ciudad != null && ciudad != '' && ciudad != 'ciudad(todas)') {
                strlista += '/ciudad/' + ciudad;
            }

            if (barrio != null && barrio != '' && barrio != 'ciudad(todas)') {
                strlista += '/barrio/' + barrio;
            }

            if (areamin != null && areamin != '' && areamin > 0) {
                strlista += '/areamin/' + areamin;
            }

            if (areamax != null && areamax != '' && areamax < 500) {
                strlista += '/areamax/' + areamax;
            }

            if (comparativo != null && comparativo != '') {
                strlista += '/comparativo/' + comparativo;
            }

            if (sede != null && sede != '') {
                strlista += '/sede/' + sede;
            }

            if (minbedroom != null && minbedroom != "" && minbedroom > 0) {
                strlista += '/minhabitaciones/' + minbedroom;
            }

            if (maxbedroom != null && maxbedroom != "" && maxbedroom < 10) {
                strlista += '/maxhabitaciones/' + maxbedroom;
            }

            if (minbathroom != null && minbathroom != "" && minbathroom > 0) {
                strlista += '/minbanos/' + minbathroom;
            }

            if (maxbathroom != null && maxbathroom != "" && maxbathroom < 10) {
                strlista += '/maxbanos/' + maxbathroom;
            }

            if (minparking != null && minparking != "" && minparking > 0) {
                strlista += '/minparkea/' + minparking;
            }

            if (maxparking != null && maxparking != "" && maxparking < 10) {
                strlista += '/maxparkea/' + maxparking;
            }

            if (arrmin != null && arrmin != "" && arrmin > 500000) {
                strlista += '/arrmin/' + arrmin;
            }

            if (arrmax != null && arrmax != "" && arrmax < 5000000) {
                strlista += "/arrmax/" + arrmax
            }

            if (preciomin != null && preciomin != "" && preciomin > 80000000) {
                strlista += '/preciomin/' + preciomin;
            }

            if (preciomax != null && preciomax != "" && preciomax < 800000000) {
                strlista += '/preciomax/' + preciomax;
            }

            if (caracteristicas != null && caracteristicas != "") {
                strlista += '/amenities/' + caracteristicas;
            }

            if (codigo != null && codigo != '' ) {
                strlista = busquedaUrl + '/codigo/'+ codigo;
            }

            //console.log(strlista);

            window.location.href = strlista;
        }
    });

    //Función para el funcionamiento del menú collapse

    //Mapa con lista de inmuebles

    app.controller("Mapalista", function ($scope, $http) {

        $scope.mapal = function(filtro){

            var fil = filtro;
            var filtro = fil.replace("page", "");

            // console.log(filtro + "Funciona");
            $http.get('/svr/map/' + filtro)
            .then(function(response){
                // console.log(response.data.data);
                markers = [];
                var filtrin = response.data.data;
                if (filtrin.length != 0 ) {
                    var lati = filtrin[0].latitude;
                    var long = filtrin[0].longitude;
                } else {
                    var lati = 4.709876;
                    var long = -74.071423;
                }

                var centrar = {lat:parseFloat(lati) , lng:parseFloat(long)  };

                var map = new google.maps.Map(document.getElementById('mapainmuebles'), {
                    zoom: 12,
                    center: centrar
                });

                for(x in filtrin){
                    var idpro = filtrin[x].idpro;
                    var codigo = filtrin[x].codpro;
                    var aidinm = filtrin[x].real_state;
                    var barrio = filtrin[x].neighborhood;
                    var gestion = filtrin[x].biz;
                    var tipoinm = filtrin[x].type;
                    var habs = filtrin[x].rooms;
                    var area = filtrin[x].area;
                    var banos = filtrin[x].bathrooms;
                    var parq = filtrin[x].parking;
                    var precio = (filtrin[x].biz === 'ARRIENDO' ? filtrin[x].price_format : filtrin[x].price_format);
                    var imagen = filtrin[x].images[0].imageurl;
                    var precod = filtrin[x].branch;

                    switch (filtrin[x].branch) {
                        case '350':
                        precod = '646';
                        break;
                        case '370':
                        precod = '350';
                        break;
                        case '410':
                        precod = '272';
                        break;
                        case '420':
                        precod = '343';
                        break;
                        case '430':
                        precod = '293';
                        break;
                        case '450':
                        precod = '205';
                        break;
                        case '460':
                        precod = '991';
                        break;
                        case '480':
                        precod = '414';
                        break;
                        case '500':
                        precod = '4278';
                        break;
                        default:
                        precod = '1'
                        break;
                    }

                    var aurl_in = '/inmuebles/'+ filtrin[x].type.toLowerCase() +'-en-'+filtrin[x].biz.toLowerCase() +  '-en-' + filtrin[x].neighborhood.toLowerCase() + '/' + filtrin[x].codpro;

                    var redir = '/inmuebles/'+ filtrin[x].type.toLowerCase() +'-en-'+ filtrin[x].biz.toLowerCase() + '-en-' + filtrin[x].neighborhood.toLowerCase() + '/' + filtrin[x].codpro;

                    var urlinspacios = redir.replace(/\s/g,'-')

                    var aicono = '/assets/img/marker.png';

                    var contentString = '<div id="iw-container" style="overflow: hidden">' +
                    '<div class="col-md-12" style="padding: 0">' +
                    '<div class="appartment-img">' +
                    '<a href=' + urlinspacios + ' style="color: #FFFFFF" >' +
                    '<img style="height:148px; width: 100%" alt="La imagen no pudo ser encontrada" class="img-responsive" src= ' + imagen + '>' +
                    '<div style="color: white; margin-top: -1.5em; text-align: right; width: 100%">' +
                    '</a>' +
                    '<a style=" background-color: #e84633; border: medium none; border-radius: 0; color: #FFFFFF; font-weight: 500; padding: 1px 5px 1px 8px;">' +
                    gestion + '</a></div>' +
                    '</div>' +
                    '</div>' +
                    '<div class="col-md-12">' +
                    '<div class="row" style="background-color: #f18437; height: 22px" >' +
                    '<label style="color: white; margin-left: 10px; font-weight: lighter; margin-top: 4px ;text-align: left; font-size: 11px;">Cod ' + precod + ' - ' + codigo + '</label>' +
                    '</div>' +
                    '<div class="row" style="text-align: center; height: 25px">' +
                    '<label style="color: #2d2d2d; font-weight: normal; text-align: center; font-size: 16px; padding-top: 4px">' + tipoinm + '</label>' +
                    '</div>' +
                    '<div class="row" style="text-align: center; height: 20px; line-height: 10px; padding-top: 2px;">' +
                    '<label style="color: #2d2d2d; font-weight: lighter; text-align: center; font-size: 12px;">' + barrio + '</label>' +
                    '</div>' +
                    '<div class="row" style="text-align: center; height: 30px; padding-top:4px; ">' +
                    '<label style="color: #e84633; font-weight: 500; text-align: center; font-size: 18px;">' + precio + '</label>' +
                    '</div>' +
                    '<div class="row" style="border-top: 1px solid #ddd;" >' +
                    '<div class="col-md-6" style="height: 25px; text-align: center; border-right: 1px solid #ddd; padding-top: 5px; padding-left: 0px; padding-right: 0px;" >' +
                    '<i class="fa fa-area-chart"></i> ' + area + ' m²' +
                    '</div>' +
                    '<div class="col-md-6" style="height: 25px; text-align: center; padding-top: 5px;">' +
                    '<i class="fa fa-bed"></i> ' + habs + ' ' +
                    '</div>' +
                    '</div>' +
                    '<div class="row">' +
                    '<div class="col-md-6" style="height: 25px; text-align: center; border-right: 1px solid #ddd; border-top: 1px solid #ddd; padding-top: 5px;">' +
                    '<i class="fa fa-tint"></i> ' + banos + ' ' +
                    '</div>' +
                    '<div class="col-md-6" style="height: 25px; text-align: center; border-top: 1px solid #ddd; padding-top: 5px;">' +
                    '<i class="fa fa-car"></i> ' + parq + ' ' +
                    '</div>' +
                    '</div>' +
                    '</div>' +
                    '</div>';

                    var posicion = new google.maps.LatLng(filtrin[x].latitude, filtrin[x].longitude);

                    var marker = new google.maps.Marker({
                        position: posicion,
                        icon: aicono,
                        map: map
                    });
                    markers.push(marker);

                    var infowindow = new google.maps.InfoWindow({
                        content: contentString
                    });

                    google.maps.event.addListener(marker,'click', (function(marker,contentString,infowindow){
                        return function() {
                            //center map
                            map.setCenter(marker.getPosition());
                            //
                            infowindow.setContent(contentString);
                            infowindow.open(map,marker);
                            // console.log("corrio el log"+ marker.id +"otro"+ this.id);
                        };

                    })(marker,contentString,infowindow));

                    google.maps.event.addListener(map,'click', (function(infowindow){
                        return function() {
                            infowindow.close();
                        };

                    })(infowindow));
                }

                // var markerCluster = new MarkerClusterer(map, markers, {imagePath: '/assets/img/'});

            });
}

});

})();

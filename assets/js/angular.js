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

            var latitude = parseFloat(latx);
            var longitude = parseFloat(longx);

            var uluru = {lat: latitude, lng: longitude};

            var map = new google.maps.Map(document.getElementById("mapa-detalle"), {
                zoom: 18,
                center: uluru
            });

            var image = {
                url: "/assets/img/pin2.png",
                size: new google.maps.Size(56, 56),
                origin: new google.maps.Point(0, 0),
                anchor: new google.maps.Point(56, 56),
                scaledSize: new google.maps.Size(56, 56)
            };

            var marker = new google.maps.Marker({
                position: uluru,
                map: map,
                icon: image
            });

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

    //Listado de proyectos
    app.controller('Proyectos', function($scope, $http, $timeout) {
        $scope.proyectos = function(cantidad, filtros) {
            $http.get('/svr/proyectos/' + cantidad +"/"+ filtros)
            .then(function(response) {

                $scope.filtroo = response.data.data;
                $scope.number = response.data.last_page;

                $scope.getNumber = function(num) {
                    return new Array(num);
                }

                $scope.pagination = function() {
                    $timeout(function() {
                        $('.owl-carousel').owlCarousel();
                    }, 1);
                };

                $scope.currpage = response.data.current_page;
                $scope.lastpage = response.data.last_page;
                $scope.limit_page = (response.data.current_page + 2);
                var filtrin = $scope.filtroo;
                $scope.totali = response.data.total;
                $scope.from = response.data.from;
                $scope.toi = response.data.to;
            })
            .catch(function(response) {
                // console.error('Gists error', response.status, response.data);
            });
        }

        $scope.cambiozona = function (page) {

            var strlista = "/proyectos";
            var gestion = $("#gestion").val().toLowerCase().trim().replace('/','-');
            var estado = $("#estado").val().toLowerCase().trim().replace('/','-');

            if (page != null) {
                strlista += '/pagina/'+ page;
            } else {
                strlista += '/pagina/1';
            }

            if (gestion != null) {
                strlista += '/gestion/'+ gestion;
            }

            if (estado != "") {
                strlista += '/status/'+ estado;
            }

            window.location.href = strlista;
        }
    });

    app.controller('Filtro', function($scope,$http, $timeout, generalfactory, $filter) {
        $scope.generalfactory = generalfactory;
        var codigos = [];

        $scope.filtrar = function() {
            var busquedaUrl = "/busqueda/pagina/1";
            var barrio = $("#barriofiltro").val().toLowerCase().trim().replace(/\s/g,'-');
            var gestion = $("#gestionfiltro").val().toLowerCase().trim().replace(/\s/g,'-');

            strlista = busquedaUrl;

            if (gestion != "") {
                strlista += "/gestion/" + gestion;
            }

            if (barrio != "") {
                if ($.isNumeric(barrio)) {
                    strlista = busquedaUrl + "/codigo/" + barrio;
                } else {
                    strlista += "/barrio/" + barrio;
                }
            }

            // console.log(strlista);

            window.location.href = strlista;
        }

        $scope.filtrados = function(cantidad,filtros) {
            // console.log('entro a filtrados');
            $http.get('/filtro/mapa/'+ cantidad +"/"+ filtros)
            .then(function(response) {

                var filtrin = response.data.data;

                markers = [];

                if (filtrin.length != 0 ) {
                    var lati = filtrin[0].latitude;
                    var long = filtrin[0].longitude;
                } else {
                    var lati = 4.709876;
                    var long = -74.071423;
                }

                var uluru = {lat: parseFloat(lati), lng: parseFloat(long)};
                var mapa = new google.maps.Map(document.getElementById('mapa'), {
                    zoom: 12,
                    center: uluru
                });

                for(i in filtrin) {

                    var latx = filtrin[i].latitude;
                    var longx = filtrin[i].longitude;

                    var latitude = parseFloat(latx);
                    var longitude = parseFloat(longx);

                    var uluru = {lat: latitude, lng: longitude};

                    var aurl_in = '/inmuebles/'+ filtrin[i]["type"].toLowerCase() +'-en-'+ filtrin[i]["biz"].toLowerCase().replace("/", "-") +  '-en-' + filtrin[i]["neighborhood"].toLowerCase() + '/' + filtrin[i]["codpro"];

                    var redir = '/inmuebles/'+ filtrin[i]["type"].toLowerCase() +'-en-'+ filtrin[i]["biz"].toLowerCase().replace("/", "-") + '-en-' + filtrin[i]["neighborhood"].toLowerCase() + '/' + filtrin[i]["codpro"];

                    var urlinspacios = redir.replace(/\s/g,'-');

                    var contentString = '<div id="content" class="map-content tl1">'+
                    '<div class="row">'+
                    '<div class="col-md-6">'+
                    '<a href="' + urlinspacios + '" target="_blank"><img src="' + filtrin[i]["image1"] + '" alt="" width="100%" />' +
                    '</a>'+
                    '</div>'+
                    '<div class="col-md-6 capital">'+
                    '<p>' +
                    filtrin[i]["type"].toLowerCase() +
                    ' en '+ filtrin[i]["biz"].toLowerCase() +
                    ' en ' + filtrin[i]["neighborhood"].toLowerCase() +
                    '</p>'+
                    '<p> Precio '+ filtrin[i]["price_format"] +'<br />'+
                    'Ciudad '+ filtrin[i]["city"] + '<br />'+
                    'Área '+ filtrin[i]["area_cons"] +' m&sup2</p>'+
                    '</div>'+
                    '</div>'+
                    '</div>'+
                    '</div>';

                    var infowindow = new google.maps.InfoWindow({
                        content: contentString,
                        maxWidth: 300
                    });

                    var image = {
                        url: "/assets/img/pin2.png",
                        size: new google.maps.Size(56, 56),
                        origin: new google.maps.Point(0, 0),
                        anchor: new google.maps.Point(56, 56),
                        scaledSize: new google.maps.Size(56, 56)
                    };

                    var marker = new google.maps.Marker({
                        position: uluru,
                        map: mapa,
                        title: 'Inmueble',
                        icon: image
                    });

                    markers.push(marker);

                    google.maps.event.addListener(marker,'click', (function(marker,contentString,infowindow){
                        return function() {
                            mapa.setCenter(marker.getPosition());
                            infowindow.setContent(contentString);
                            infowindow.open(mapa,marker);
                        };
                    })(marker,contentString,infowindow));

                    google.maps.event.addListener(mapa, 'click', (function(infowindow) {
                        return function() {
                            infowindow.close();
                        };
                    })(infowindow));
                }

                var markerCluster = new MarkerClusterer(mapa, markers,
                    {
                        styles: [{
                            url: '/assets/img/cluster.png',
                            height: 70,
                            width: 56,
                            textColor: '#fff',
                            textFamily: 'Avenir book',
                            textSize: 16,
                            backgroundPosition: '0 -1'
                        }]
                    });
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

        $scope.comparar = function(codigo) {

            if (codigo == 0) {

                codigos = [];
                var compare = $("#comparativo").val();
                var valores_predefinidos = compare.split(",");

                $(valores_predefinidos).each(function(i, val) {
                    if (val != 0) {
                        codigos.push(parseInt(val));
                        $("#comparar" + val).html("Quitar del Comparativo");
                    }
                });

            } else {

                if (codigos.includes(codigo)) {
                    codigos.splice($.inArray(codigo, codigos), 1);
                    $("#comparar" + codigo).html("Comparar");
                } else {
                    codigos.push(codigo);
                    $("#comparar" + codigo).html("Quitar del Comparativo");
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

        var amenities = [];

        $scope.addAmenities = function (amenity) {
            if (amenity == 0) {

                amenities = [];
                var caracteristicas = $("#amenities").val();
                var valores_predefinidos = caracteristicas.split(",");

                $(valores_predefinidos).each(function(i, val) {
                    if (val != 0) {
                        amenities.push(parseInt(val));
                    }
                });

            } else {

                if (amenities.includes(amenity)) {
                    amenities.splice($.inArray(amenity, amenities), 1);
                } else {
                    amenities.push(amenity);
                }

                $("#amenities").val(amenities);
            }

            console.log(amenities);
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
            var gestion = null

            if ($('#gestionfiltro') != undefined && $('#gestionfiltro option:selected').val() != "") {
                gestion = $('#gestionfiltro').val().toLowerCase().trim().replace('/','-');
            }
            //Lista la gestión del inmueble

            //Seguimos con la ciudad del inmueble
            var ciudad = null

            if (typeof($('#ciudadfiltro').val()) != "undefined" && $('#ciudadfiltro option:selected').val() != "") {
                ciudad = $('#ciudadfiltro').val().toLowerCase().trim().replace(/\s/g,'-');
            }
            //Final de la ciudad

            //Seguimos con la zona del inmueble
            var zona = null

            if (typeof($('#zonafiltro').val()) != "undefined" && $('#zonafiltro option:selected').val() != "") {
                zona = $('#zonafiltro').val().toLowerCase().trim().replace(/\s/g,'-');
            }
            //Final de la zona

            //Seguimos con el tipo del inmueble
            var tipo = null

            if ($('#tipofiltro') != undefined && $('#tipofiltro option:selected').val() != "") {
                tipo = $('#tipofiltro').val();
            }
            //Final de el tipo del inmueble

            //Seguimos con el barrio del inmueble
            var barrio = null
            /*
            if ($('#barriofiltro') != undefined && $('#barriofiltro').val() != "") {
            barrio = $('#barriofiltro').val().toLowerCase().trim().replace(/\s/g,'-');
        }*/

        //Final de el barrio del inmueble

        var orden = null;
        var areamin = $("#areamin").val();
        var areamax = $("#areamax").val();
        var minbedroom = $("#habitacionesfiltro").val();
        var maxbedroom = null;
        var minbathroom = $("#banosfiltro").val();
        var maxbathroom = null;
        var arrmin = null
        var arrmax = null
        var preciomin = null;
        var preciomax = null;
        var comparativo = $("#comparativo").val();
        var amenities = $("#amenities").val();
        var agente = $("#agente").val();
        var sede = $("#sede").val();

        if (gestion == "arriendo") {
            arrmin = $("#preciomin").val().toString();
            arrmax = $("#preciomax").val().toString();
        } else if (gestion == "venta") {
            preciomin = $("#preciomin").val().toString();
            preciomax = $("#preciomax").val().toString();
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

        if (orden != null && orden != '' ) {
            strlista += '/orden/'+ orden;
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

        if (barrio != null && barrio != '' && barrio != 'barrio(todas)') {
            strlista += '/barrio/' + barrio;
        }

        if (areamin != null && areamin != '' && areamin != '') {
            strlista += '/areamin/' + areamin;
        }

        if (areamax != null && areamax != '' && areamax != '') {
            strlista += '/areamax/' + areamax;
        }

        if (comparativo != null && comparativo != '') {
            strlista += '/comparativo/' + comparativo;
        }

        if (amenities != null && amenities != '') {
            strlista += '/amenities/' + amenities;
        }

        if (agente != null && agente != "") {
            strlista += '/agente/' + agente;
        }

        if (sede != null && sede != '') {
            strlista += '/sede/' + sede;
        }

        if (minbedroom != null && minbedroom > 0) {
            strlista += '/minhabitaciones/' + minbedroom + "/maxhabitaciones/" + minbedroom;
        }

        if (minbathroom != null && minbathroom > 0) {
            strlista += '/minbanos/' + minbathroom + "/maxbanos/" + minbathroom;
        }

        if (arrmin != null && arrmin != "") {
            strlista += '/arrmin/' + arrmin;
        }

        if (arrmax != null && arrmax != "") {
            strlista += "/arrmax/" + arrmax
        }

        if (preciomin != null && preciomin != "") {
            strlista += '/preciomin/' + preciomin;
        }

        if (preciomax != null && preciomax != "") {
            strlista += '/preciomax/' + preciomax;
        }

        if (codigo != null && codigo != '' ) {
            strlista = busquedaUrl + '/codigo/'+ codigo;
        }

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

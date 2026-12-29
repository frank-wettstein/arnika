
<!DOCTYPE HTML>
<html lang="de-CH"><head>
        <meta charset="UTF-8">
        <meta name="description" content="Ferienwohnung im Chalet Arnika in Adelboden (Berner Oberland): 4,5 Zimmer, 3 Schlafzimmer, grosser Balkon mit Bergsicht, ruhige Südhanglage. CHF 700 pro Woche." />

        <!-- Open Graph / Social Media -->
        <meta property="og:type" content="website" />
        <meta property="og:title" content="Ferienwohnung Adelboden mieten – Chalet Arnika, 4,5 Zimmer" />
        <meta property="og:description" content="Ferienwohnung im Chalet Arnika in Adelboden (Berner Oberland): 4,5 Zimmer, 3 Schlafzimmer, grosser Balkon mit Bergsicht, ruhige Südhanglage. CHF 700 pro Woche." />
        <meta property="og:image" content="https://www.chalet-adelboden.ch/img/chalet-slide-3.jpg" />
        <meta property="og:url" content="https://www.chalet-adelboden.ch/" />
        <meta property="og:locale" content="de_CH" />

        <!-- Canonical URL -->
        <link rel="canonical" href="https://www.chalet-adelboden.ch/" />
        <meta name="author" content="ferrari@web5.ch">
        <meta name="copyright" content="(c)Chalet Arnika, Dora Wettstein">
        <meta name="page-topic" content="Ferien, Immobilien">
        <meta name="robots" content="index,follow">
        <meta name="revisit-after" content="7 days">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ferienwohnung Adelboden mieten – Chalet Arnika, 4,5 Zimmer</title>
        <link rel="stylesheet" href="css/reset.css" type="text/css" media="screen" />
        <link rel="stylesheet" href="css/style.css" type="text/css" media="screen" />
        <link href="lightbox/css/lightbox.css" rel="stylesheet" />
	    <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
        <link rel="shortcut icon" href="/favicon.ico" />
        <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
        <meta name="apple-mobile-web-app-title" content="Arnika" />
        <link rel="manifest" href="/site.webmanifest" />
        <link href='https://fonts.googleapis.com/css?family=Courgette|Baumans|Yellowtail|Satisfy|Raleway' rel='stylesheet' type='text/css'>
 		
        
        
        <script src="js/vendor/modernizr.min.js"></script>
        <script src="js/vendor/respond.min.js"></script>
        
        <!-- include extern jQuery file but fall back to local file if extern one fails to load !-->
        <script src="https://code.jquery.com/jquery-1.7.2.min.js"></script>
        <script type="text/javascript">window.jQuery || document.write('<script type="text/javascript" src="js\/vendor\/1.7.2.jquery.min.js"><\/script>')</script>
        
        <script src="lightbox/js/lightbox.js"></script>
        <script src="js/vendor/prefixfree.min.js"></script>
        <script src="js/vendor/jquery.slides.min.js"></script>
        <script src="js/script.js"></script>
        
        <!--[if lt IE 9]>
            <style>
                header
                {
                    margin: 0 auto 20px auto;
                }
                #four_columns .img-item figure span.thumb-screen
                {
                    display:none;
                }  
            </style>
        <![endif]-->
        
 
        
        
        <script>
        $(function() {
          var winterInited = false;
          var sommerInited = false;

          var slidesConfig = {
            height: 300,
            navigation: false,
            pagination: false,
            effect: {
              fade: { speed: 400 }
            },
            callback: {
              start: function(number) {
                $("#slider_content1,#slider_content2,#slider_content3").fadeOut(1000);
              },
              complete: function(number) {
                $("#slider_content" + number).delay(1000).fadeIn(2000);
              }
            },
            play: {
              active: false,
              auto: true,
              interval: 5000,
              pauseOnHover: false,
              effect: "fade"
            }
          };

          function initWinter() {
            if (!winterInited) {
              $('#slides-winter').slidesjs(slidesConfig);
              winterInited = true;
            }
          }

          function initSommer() {
            if (!sommerInited) {
              $('#slides-sommer').slidesjs(slidesConfig);
              sommerInited = true;
            }
          }

          function applyMode(mode) {
            if (mode === 'sommer') {
              $('#slides-wrapper-winter').hide();
              $('#slides-wrapper-sommer').show();
              initSommer();
              $('#season-toggle').html('❄ Winter').attr('title', 'Zu Winteransicht wechseln').removeClass('mode-sommer').addClass('mode-winter');
            } else {
              $('#slides-wrapper-sommer').hide();
              $('#slides-wrapper-winter').show();
              initWinter();
              $('#season-toggle').html('☀ Sommer').attr('title', 'Zu Sommeransicht wechseln').removeClass('mode-winter').addClass('mode-sommer');
            }
            localStorage.setItem('seasonMode', mode);
          }

          var savedMode = localStorage.getItem('seasonMode') || 'winter';
          applyMode(savedMode);

          $('#season-toggle').click(function() {
            var current = localStorage.getItem('seasonMode') || 'winter';
            applyMode(current === 'winter' ? 'sommer' : 'winter');
          });
        });
        </script>
        

       <!-- Scroll Top --> 
 <script>
	$(function() {
	  $('a[href*=#]:not([href=#])').click(function() {
	    if (location.pathname.replace(/^\//,'') == this.pathname.replace(/^\//,'') && location.hostname == this.hostname) {

	      var target = $(this.hash);
	      target = target.length ? target : $('[name=' + this.hash.slice(1) +']');
	      if (target.length) {
	        $('html,body').animate({
	          scrollTop: target.offset().top
	        }, 1000);
	        return false;
	      }
	    }
	  });
	});
	</script>
    
  

	<!-- Add mousewheel plugin (this is optional) -->
	<script type="text/javascript" src="fancybox/lib/jquery.mousewheel-3.0.6.pack.js"></script>

	<!-- Add fancyBox main JS and CSS files -->
	<script type="text/javascript" src="fancybox/source/jquery.fancybox.js"></script>
	<link rel="stylesheet" type="text/css" href="fancybox/source/jquery.fancybox.css" media="screen" />

	<!-- Add Button helper (this is optional) -->
	<link rel="stylesheet" type="text/css" href="fancybox/source/helpers/jquery.fancybox-buttons.css" />
	<script type="text/javascript" src="fancybox/source/helpers/jquery.fancybox-buttons.js"></script>

	<!-- Add Thumbnail helper (this is optional) -->
	<link rel="stylesheet" type="text/css" href="fancybox/source/helpers/jquery.fancybox-thumbs.css" />
	<script type="text/javascript" src="fancybox/source/helpers/jquery.fancybox-thumbs.js"></script>

	<!-- Add Media helper (this is optional) -->
	<script type="text/javascript" src="fancybox/source/helpers/jquery.fancybox-media.js"></script>

	<script type="text/javascript">
	


		

	/*
	 *  Fancy Box 
	 */

	$(document).ready(function() {
	$(".various").fancybox({
		maxWidth	: 800,
		maxHeight	: 600,
		fitToView	: false,
		width		: '70%',
		height		: '70%',
		autoSize	: false,
		closeClick	: false,
		openEffect	: 'none',
		closeEffect	: 'none'
	});
});
	</script>
	

        <!-- Strukturierte Daten / Schema.org -->
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "VacationRental",
            "@id": "https://www.chalet-adelboden.ch/#chalet-arnika",
            "additionalType": "Apartment",
            "identifier": "chalet-arnika-adelboden",
            "name": "Chalet Arnika",
            "description": "4,5-Zimmer-Ferienwohnung im 1. Stock des Chalets Arnika im Stiegelschwand, ca. 2 km oberhalb von Adelboden. 3 Schlafzimmer, grosser Balkon, Aussicht auf Lohner, Steghorn und Tschingellochtighorn.",
            "url": "https://www.chalet-adelboden.ch/",
            "image": [
                "https://www.chalet-adelboden.ch/img/chalet-slide-3.jpg",
                "https://www.chalet-adelboden.ch/img/chalet-slide-1.jpg",
                "https://www.chalet-adelboden.ch/img/chalet-slide-2.jpg",
                "https://www.chalet-adelboden.ch/img/chalet-slide-4.jpg",
                "https://www.chalet-adelboden.ch/img/chalet-slide-5.jpg",
                "https://www.chalet-adelboden.ch/img/chalet-slide-6.jpg",
                "https://www.chalet-adelboden.ch/img/chalet-slide-7.jpg",
                "https://www.chalet-adelboden.ch/img/chalet-slide-8.jpg",
                "https://www.chalet-adelboden.ch/img/winter-slide-1.jpg",
                "https://www.chalet-adelboden.ch/img/sommer-slide-2.jpg"
            ],
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "Röschtalweg 8",
                "addressLocality": "Adelboden",
                "postalCode": "3715",
                "addressRegion": "BE",
                "addressCountry": "CH"
            },
            "latitude": 46.485896,
            "longitude": 7.5506234,
            "priceRange": "CHF 700 pro Woche",
            "checkinTime": "15:00:00",
            "checkoutTime": "10:00:00",
            "petsAllowed": "Auf Anfrage",
            "knowsLanguage": [
                "de-CH"
            ],
            "containsPlace": {
                "@type": "Accommodation",
                "additionalType": "EntirePlace",
                "occupancy": {
                    "@type": "QuantitativeValue",
                    "value": 5
                },
                "numberOfBedrooms": 3,
                "numberOfRooms": 4.5,
                "smokingAllowed": false,
                "amenityFeature": [
                    {
                        "@type": "LocationFeatureSpecification",
                        "name": "balcony",
                        "value": true
                    },
                    {
                        "@type": "LocationFeatureSpecification",
                        "name": "kitchen",
                        "value": true
                    },
                    {
                        "@type": "LocationFeatureSpecification",
                        "name": "ovenStove",
                        "value": true
                    },
                    {
                        "@type": "LocationFeatureSpecification",
                        "name": "tv",
                        "value": true
                    },
                    {
                        "@type": "LocationFeatureSpecification",
                        "name": "crib",
                        "value": true
                    },
                    {
                        "@type": "LocationFeatureSpecification",
                        "name": "wifi",
                        "value": true
                    },
                    {
                        "@type": "LocationFeatureSpecification",
                        "name": "outdoorGrill",
                        "value": true
                    },
                    {
                        "@type": "LocationFeatureSpecification",
                        "name": "parkingType",
                        "value": "Free"
                    }
                ]
            }
        }
        </script>
        <script async defer src="js/altcha/altcha.i18n.min.js" type="module"></script>
    </head>

	<body>
        <header>
          <div class="toggleMobile">
                <span class="menu1"></span>
                <span class="menu2"></span>
                <span class="menu3"></span>
            </div>
            <div id="mobileMenu">
                <ul>
                    
                  <li><a href="#spacer">Ferienwohnung</a></li>
                    <li><a href="#galerie">Galerie</a></li>
                    <li><a href="#reservation">Reservation</a></li>
                </ul>
            </div>           
            <h1>Chalet Arnika</h1>
            <p>Röschtalweg 8 | 3715 Adelboden</p>           
            
            <nav>
                <ul>

                  <li><a href="#spacer">Ferienwohnung</a></li>
                    <li><a href="#galerie">Galerie</a></li>
                    <li><a href="#reservation">Reservation</a></li>

              </ul>
            </nav>
            <button id="season-toggle" title="Zu Sommeransicht wechseln">☀ Sommer</button>
        </header>
    <section class="container">
            <div id="slides-wrapper-sommer">
                <div id="slides-sommer">
                    <picture>
                        <source srcset="img/slide13.avif" type="image/avif">
                        <source srcset="img/slide13.webp" type="image/webp">
                        <img src="img/slide13.jpg" alt="Sommerimpressionen Adelboden – blühende Alpwiesen beim Chalet Arnika">
                    </picture>
                    <picture>
                        <source srcset="img/slide11.avif" type="image/avif">
                        <source srcset="img/slide11.webp" type="image/webp">
                        <img src="img/slide11.jpg" alt="Sommerliche Berglandschaft rund um das Chalet Arnika in Adelboden">
                    </picture>
                    <picture>
                        <source srcset="img/slide15.avif" type="image/avif">
                        <source srcset="img/slide15.webp" type="image/webp">
                        <img src="img/slide15.jpg" alt="Idyllische Sommerlandschaft mit Aussicht auf das Berner Oberland">
                    </picture>
                </div>
            </div>
            <div id="slides-wrapper-winter">
                <div id="slides-winter">
                    <picture>
                        <source srcset="img/slide4.avif" type="image/avif">
                        <source srcset="img/slide4.webp" type="image/webp">
                        <img src="img/slide4.jpg" alt="Chalet Arnika im Winter mit Blick auf die verschneiten Berge in Adelboden">
                    </picture>
                    <picture>
                        <source srcset="img/slide5.avif" type="image/avif">
                        <source srcset="img/slide5.webp" type="image/webp">
                        <img src="img/slide5.jpg" alt="Winterpanorama vom Chalet Arnika mit Aussicht auf das Berner Oberland">
                    </picture>
                    <picture>
                        <source srcset="img/slide7.avif" type="image/avif">
                        <source srcset="img/slide7.webp" type="image/webp">
                        <img src="img/slide7.jpg" alt="Schneelandschaft rund um die Ferienwohnung in Adelboden">
                    </picture>
                </div>
            </div>

        </section>
    <section id="spacer">  
            <p>Gemütliche 4,5&#8211;Zimmer&#8211;Ferienwohnung in Adelboden zu vermieten.</p>
        </section>
        <section id="boxcontent">
            <article>            	               
                <img src="img/icon1.png" alt="Icon Wohnungsbeschreibung - 4,5-Zimmer-Ferienwohnung Adelboden"/>                
                <h2>Beschreibung</h2>
                <p>Die grosszügige 4 ½- Zimmer-Wohnung liegt im 1. Stock und präsentiert sich folgendermassen:</p>
               <ul class="subspace">
                  <li>3 Schlafzimmer für maximal 5 Gäste (5 Betten, 1 Kindergitterbett), </li>
                  <li>Wohnzimmer mit  Essplatz und gemütlicher Sitzecke, </li>
                  <li>WLAN, TV, Radio,</li>
                  <li>Küche (Geschirrspüler, Backofen, etc.), </li>
                  <li>Bad mit Dusche und 2 Lavabos, </li>
                  <li>separates WC,</li>
                  <li>grosser Balkon in südwestlicher Richtung mit windgeschützter Sitzecke.</li>
                </ul>
              <p>&raquo; <a class="various fancybox.iframe" href="ferienwohnung/virtualtour.html" title="Virtueller Rundgang">                  
               Virtueller Rundgang</a></p>
            </article>
          <article>            	     
                <img src="img/icon2.png" alt="Icon Lage - Chalet Arnika im Stiegelschwand oberhalb Adelboden"/>              
            <h2>Lage</h2>
              <p>        	
              Adelboden (1'350 m ü. M.) liegt im Westen des Berner Oberlands, am Ende des Engstligentals und  verfügt über das 3. grösste Skigebiet der Schweiz. Aber auch im  Sommer hat Adelboden viel zu bieten.</p>
<p>&nbsp;</p>
                <p>Das Chalet Arnika befindet sich im Stiegelschwand, ca. 2 km oberhalb des Dorfes an ruhiger und sonniger Südhanglage mit herrlicher Aussicht in Richtung Gilbach auf Lohner, Steghorn und Tschingellochtighorn.</p>
          </article>
          <article>            	    
                <img src="img/icon3.png" alt="Icon Anfahrt - Wegbeschreibung zum Chalet Arnika Adelboden"/>                
            <h2>Anfahrt</h2>
              <p>Im Winter ist das Haus nur zu Fuss (2 Min.)  erreichbar. Parkmöglichkeiten gibt es unten am Weg oder bei schneefreien Strassen direkt vor dem Chalet.    </p>
                <p>Auto: 3 Min. ab Adelboden Dorf. </p>
                       <p>&raquo; <a class="various fancybox.iframe" href="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d5591.375515652908!2d7.5506234!3d46.485896!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x478f020e18e800bd%3A0x33753601060e40f0!2sR%C3%B6schtalweg+8%2C+3715+Adelboden!5e1!3m2!1sde!2sch!4v1422444449716" title="Routenplaner">                  
                         Routenplaner</a></p>
                  
               
                <p>&nbsp;</p>
                <p>Bus: ab Adelboden Post mit dem Bus Nr. 236 bis Haltestelle &laquo;Jugendhaus Heilsarmee&raquo; (5 Min.). Nach weiteren 5 Min. Fussweg erreichen Sie das Arnika.</p>
            </article>
            <br class="clear"/>
        </section>
        <section id="region">
            <h2>Ferien in Adelboden: Winter und Sommer</h2>
            <article>
                <h3>Winter</h3>
                <p>Die Skiregion Adelboden-Lenk bietet knapp 200 km Pisten und 63 Bahnen und Lifte. Dazu gehören unter anderem Silleren-Chuenisbärgli, Tschentenalp, Engstligenalp und Elsigen-Metsch.</p>
            </article>
            <article>
                <h3>Sommer</h3>
                <p>Adelboden ist ein Ausgangspunkt für Wanderungen und Bergtouren. Ein bekanntes Ziel sind die Engstligenfälle: Mit rund 600 m Fallhöhe gelten sie als die zweithöchsten Wasserfälle der Schweiz. Auf die Engstligenalp oberhalb der Fälle fährt eine Luftseilbahn.</p>
            </article>
        </section>
    <section id="spacer">  
            <p class="center"><a id="galerie"></a>Das Schönste ist die Aussicht ... &nbsp;und die Ruhe . </p>
    </section>
        <section id="four_columns">
        <p>&nbsp;</p>
        
          <h2>
                Fotogalerie
          </h2>    
          
          <article class="img-item">
                <figure>
                    <a class="various fancybox.iframe" href="ferienwohnung/virtualtour.html" title="Virtueller Rundgang"> 
                    <span class="thumb-screen"></span>
                        <img src="img/tour-slide-sml.jpg" alt="Virtueller 360-Grad Rundgang durch die Ferienwohnung Chalet Arnika"/>
                    </a>
                    <figcaption>
                        <strong>
                            Virtueller Rundgang
                        </strong>
                        Virtuelle Tour durch die Ferienwohnung im Arnika.</figcaption>
                </figure>
            </article>
            
            <article class="img-item">		
                <figure>  
               	  <a href="img/chalet-slide-3.jpg" rel="lightbox[Diashow1]" title="Chalet Arnika">
                        <span class="thumb-screen"></span>
                        <img src="img/chalet-slide-3sml.jpg" alt="Chalet Arnika Aussenansicht mit Bergpanorama Lohner und Steghorn"/>
                    </a>
                    <a href="img/chalet-slide-1.jpg" rel="lightbox[Diashow1]" title="Grillplatz im Garten"></a>
                    <a href="img/chalet-slide-11.jpg" rel="lightbox[Diashow1]" title="Chalet Arnika"></a>
                    <a href="img/chalet-slide-12.jpg" rel="lightbox[Diashow1]" title="Chalet Arnika"></a>
                    <a href="img/chalet-slide-13.jpg" rel="lightbox[Diashow1]" title="Chalet Arnika"></a>
                    <a href="img/chalet-slide-2.jpg" rel="lightbox[Diashow1]" title="Aussicht Richtung Norden"></a>
                    <a href="img/chalet-slide-4.jpg" rel="lightbox[Diashow1]" title="Aussicht Richtung Osten"></a>
                    <a href="img/chalet-slide-5.jpg" rel="lightbox[Diashow1]" title="Aussicht Richtung Westen"></a>
                    <a href="img/chalet-slide-6.jpg" rel="lightbox[Diashow1]" title="Aussicht Richtung Süd-Osten"></a>
                    <a href="img/chalet-slide-7.jpg" rel="lightbox[Diashow1]" title="Aussicht Richtung Süden"></a>
                    <a href="img/chalet-slide-8.jpg" rel="lightbox[Diashow1]" title="Aussicht Richtung Süden"></a>
                    <a href="img/chalet-slide-9.jpg" rel="lightbox[Diashow1]" title="Aussicht Richtung Nord-Westen"></a>
                    <a href="img/chalet-slide-10.jpg" rel="lightbox[Diashow1]" title="Aussicht Richtung Süd-Osten"></a>
                    
                    <figcaption>
                        <strong>
                            Chalet und Aussicht</strong>
                        Machen Sie sich ein Bild vom Arnika und dessen Aussichten.
                    </figcaption>
                </figure>
            </article>
            <article class="img-item">
                <figure>
                  <a href="img/sommer-slide-2.jpg" rel="lightbox[Diashow2]" title="Sommerimpressionen">
                        <span class="thumb-screen"></span>
                        <img src="img/sommer-slide-2-sml.jpg" alt="Sommerimpressionen Adelboden - Blühende Alpwiesen beim Chalet Arnika"/>
                    </a>
                    <a href="img/sommer-slide-1.jpg" rel="lightbox[Diashow2]" title="Sommerimpressionen"></a>
                  <a href="img/sommer-slide-3.jpg" rel="lightbox[Diashow2]" title="Sommerimpressionen"></a>
                  <a href="img/sommer-slide-4.jpg" rel="lightbox[Diashow2]" title="Sommerimpressionen"></a>
                  <a href="img/sommer-slide-5.jpg" rel="lightbox[Diashow2]" title="Sommerimpressionen"></a>
                  <a href="img/sommer-slide-6.jpg" rel="lightbox[Diashow2]" title="Sommerimpressionen"></a>
                  <figcaption>
                        <strong>
                            Sommer & Herbst
                    </strong>
                        Imposante Berglandschaft mit blühenden Alpwiesen.
                    </figcaption>
                </figure>
            </article>
            <article class="img-item">
                <figure>
                  <a href="img/winter-slide-1.jpg" rel="lightbox[Diashow3]" title="Winterimpressionen">
                        <span class="thumb-screen"></span>
                        <img src="img/winter-slide-1-sml.jpg" alt="Winterlandschaft Adelboden - Verschneite Berge beim Chalet Arnika"/>
                    </a>
                  <a href="img/winter-slide-3.jpg" rel="lightbox[Diashow3]" title="Winterimpressionen"></a>
                  <a href="img/winter-slide-2.jpg" rel="lightbox[Diashow3]" title="Winterimpressionen"></a>
                  <a href="img/winter-slide-4.jpg" rel="lightbox[Diashow3]" title="Winterimpressionen"></a>
                  <a href="img/winter-slide-5.jpg" rel="lightbox[Diashow3]" title="Winterimpressionen"></a>
                  <a href="img/winter-slide-6.jpg" rel="lightbox[Diashow3]" title="Winterimpressionen"></a>
                  <a href="img/winter-slide-7.jpg" rel="lightbox[Diashow3]" title="Winterimpressionen"></a>
                  <a href="img/winter-slide-8.jpg" rel="lightbox[Diashow3]" title="Winterimpressionen"></a>
                  <a href="img/winter-slide-9.jpg" rel="lightbox[Diashow3]" title="Winterimpressionen"></a>
                    <figcaption>
                        <strong>
                            Winter
                      </strong>
                       Verschneite Weiden und märchenhaft weisse Wälder.
                    </figcaption>
                </figure>
            </article>
            
            <br class="clear"/>
        </section>
        
        
        <section id="four_columns">
        
        
            <h2>
                Videogalerie
          </h2>    
          
          <article class="img-item">
                <figure>
                   <a href="https://www.youtube.com/watch?v=tD3hMqyvfSQ" target="_blank" rel="noopener" class="youtube-link" title="Sommerfilm auf YouTube ansehen">
                       <img src="https://img.youtube.com/vi/tD3hMqyvfSQ/mqdefault.jpg" alt="Sommerfilm Adelboden-Frutigen" loading="lazy" width="200" height="113">
                   </a>
                    <figcaption>
                        <strong>
                            Sommerfilm
                        </strong>
                        Adelboden-Frutigen</figcaption>
                </figure>
          </article>

          <article class="img-item">
                <figure>
                   <a href="https://www.youtube.com/watch?v=2xA9xrys0ao" target="_blank" rel="noopener" class="youtube-link" title="Winterfilm auf YouTube ansehen">
                       <img src="https://img.youtube.com/vi/2xA9xrys0ao/mqdefault.jpg" alt="Winterfilm Adelboden-Frutigen" loading="lazy" width="200" height="113">
                   </a>
                    <figcaption>
                        <strong>
                            Winterfilm
                        </strong>
                        Adelboden-Frutigen</figcaption>
                </figure>
          </article>


          <article class="img-item">
                <figure>
                   <a href="https://www.youtube.com/watch?v=PFaZr5SeJ38" target="_blank" rel="noopener" class="youtube-link" title="Archivfilm auf YouTube ansehen">
                       <img src="https://img.youtube.com/vi/PFaZr5SeJ38/mqdefault.jpg" alt="Archivfilm von 1947" loading="lazy" width="200" height="113">
                   </a>
                    <figcaption>
                        <strong>
                            Archivfilm von 1947
                      </strong>
                       Amateur Heimkino
                    </figcaption>
                </figure>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
            </article>
            
            <br class="clear"/>
        </section>
        
        
    <section id="spacer">  
            <p class="center"><a id="reservation"></a>Sind Sie interessiert ? </p>
    </section>
    
        <section id="text_columns">
            <article class="column1">   
                <h2>Preise &amp; Reservation</h2>
                <p>Die Nichtraucherwohnung wird wochenweise vermietet und steht am Anreisetag ab 15 Uhr und am Abreisetag bis 10 Uhr zu Ihrer Verfügung. </p>
                <p>Kürzere Aufenthalte auf Anfrage, jedoch keine Wochenendvermietung.</p>
                <p>Haustiere nur nach Rückfrage.</p>
<p>&nbsp;</p>
                <p><strong>Preis pro Woche: </strong><br>
                CHF 700.00<br>
inklusive  Parkplatz</p>
<p>&nbsp;</p>
                <p><strong>Zusätzliche Kosten: </strong></p>
               <p>               Endreinigung: CHF 80.00</p>
<p>                  Bettwäsche pro Person: CHF 12.00
               </p>
               <p>Kurtaxe pro Übernachtung: <br>
                 Erwachsene CHF 4.70, + Beherbergungsgebühr CHF 1.00<br>
               Kinder (6–15 Jahre) CHF 2.35</p>
               <blockquote>&nbsp;               </blockquote>
          </article>
            <section class="column2">
            </section>
            <section class="column2">
                <article class="row">  
                   <a class="various fancybox.iframe" href="belegungsplan.php">   <img src="img/icon6.png" width="80" class="rocket" alt="Icon Belegungsplan - Verfügbarkeit der Ferienwohnung prüfen"/></a>
                    <p>Überprüfen Sie  die Verfügbarkeit der Wohnung. </p>
                    <p>&raquo; <a class="various fancybox.iframe" href="belegungsplan.php">                  
               Belegungsplan</a></p>
                  
                </article> 
                <article class="row">
                    <a href="#formular"><img src="img/icon5.png" width="80" class="contact" alt="Icon Kontakt - Reservationsanfrage Chalet Arnika"/></a>
                    <p>Über das Kontaktformular können Sie  eine unverbindliche Anfrage starten. Bei positiver Rückmeldung  erhalten Sie den Mietvertrag zur Unterzeichnung. </p>
                    <p>&raquo; <a href="#formular">Kontaktformular</a></p>
</article>   
            </section>
        </section>
        <footer>
            <section id="copyright">
                <div class="wrapper">
                    
                &copy; Copyright 2025 by <a href="http://www.web5.ch" target="_blank">web5</a>. All Rights Reserved.<a href="impressum.php" title="Datenschutz &amp; Impressum" target="_blank"> Datenschutz & Impressum</a> </div>
            </section>
            <section class="wrapper">
                <article class="column">
                    <h4><a id="formular"></a>Kontakt & Reservationsanfragen</h4>
                    <p>Sind Sie an weiteren Informationen interessiert? Möchten Sie, dass ich Kontakt mit Ihnen aufnehme? Oder wollen Sie direkt eine Reservationsanfrage machen?
                    </p>
                    <p>Ich freue mich auf Ihre Mailanfrage!</p>
                </article>
                
                
                
                
                
                
 <!-- FORMULAR -->

                    
                    <?php
					
	// Spamschutz (ALTCHA)
	require_once __DIR__ . '/php/altcha-schutz.php';
	
	/* C: Fehlerdefinitionen
	---------------------------
	Entscheide, welche Felder zwingend sind. Pro zwingendem Feld
	definierst du einerseitzs, unter welchen Bedingungen die engegebnen
	Daten flasch sind, andererseits eine entsprechende Fehlermeldung
	*/
	
	$validierung = array();
	$validierung['name']['istFalsch']		 = strlen(trim($_POST['name'] ?? '')) < 2; // sind weniger als 2 Zeichen erfasst, dann gab ein TRUE, also ein falsch zurück
	$validierung['name']['fehlerMeldung']	 = '- Vorname/Nachname';
	$validierung['email']['istFalsch']			 = !filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL); // !filter_var überprüft, ob die eingegebene email gültig sein kann
	$validierung['email']['fehlerMeldung']		 = '- E-Mail-Adresse';
	$validierung['altcha']['istFalsch']		 = !altchaPruefen($_POST['altcha'] ?? '');
	$validierung['altcha']['fehlerMeldung']	 = '- Spamschutz bestätigen';
	
	/*
	D: Gab's Fehler?
	-------------------------
	Enthält mindestens eines der als zwingend markierten Felder einen falschden Wert?
	Beispielsweise $validierung['<feldname>]'['istFalsch'] den Wert TRUE?
	Wir gehen davon aus, dass das Formular nicht mehr gezeigt werden muss, da alle Angaben korrekt.
	Falls aber ein Feld falsch ist, muss es wieder gezeigt werden.
	*/
	$formularZeigen = FALSE; // Annahme: Das Formular muss nicht gezeigt werden
							 // Boolscher Wert (ja oder Nein, TURE oder FLASE, wahr oder falsch, 1 oder 0)
	$fehlerMeldungen = '';   // Variable, in der die Fehlertextge gesammelt werden
	// Prüfen, ob mindestens eines der Felder falsch ist
	foreach($validierung as $feldName => $eigenschaften) {
		// wurde dieses Feld falsch ausgefüllt?
		if($eigenschaften['istFalsch']) {
			// Ja, also muss das Formular doch gezeigt werden
			$formularZeigen = TRUE;	
			$fehlerMeldungen.= $eigenschaften['fehlerMeldung'];
			$fehlerMeldungen.= '<br>';
		}
	}
	// Falls das Formular gezeigt werden soll
	if($formularZeigen) {
		
	/*
	E: Fehlermeldungen anzeigen
	---------------------------------
	Aber nur, wenn das Formular wirklich verschickt wurde
	*/
	if($_POST) {
		echo '<h4 class="fehlerMeldungen">Bitte folgende Felder erg&auml;nzen:<br>'.$fehlerMeldungen.'</h4>';	
		
	}
	
	
?>

<form action="index.php#formular" method="post">
   <article class="column midlist">
                    <h4>Füllen Sie bitte alle Felder aus</h4>


	<ul>
       <li>    	
        <input  type="text" name="name" id="name"  class="inputfield"  placeholder="Vorname / Nachname" 
        value="<?php echo htmlspecialchars(stripslashes($_POST['name'] ?? '')); ?>">
    </li>
          
            
   	<li>
     	<input  type="text" name="email" id="email"  class="inputfield" placeholder="E-Mail-Adresse" 
        value="<?php echo htmlspecialchars(stripslashes($_POST['email'] ?? '')); ?>"> 
    </li>

   	<li>
     	<input  type="text" name="wohnort" id="wohnort"  class="inputfield" placeholder="Wohnort"
        value="<?php echo htmlspecialchars(stripslashes($_POST['wohnort'] ?? '')); ?>">
    </li>
    
       
     <li>     	
       	<altcha-widget challenge="altcha-challenge.php" name="altcha" language="de" auto="onfocus" configuration='{"hideFooter": true}'></altcha-widget>
    </li>
    </ul>
  </article>
  		<article class="column rightlist">
           <h4>und teilen Sie mir Ihr Anliegen mit.</h4>
              <ul>
     		    <li> 
     			  <textarea name="mitteilung" id="mitteilung"  class="textarea" placeholder="Mitteilung"><?php echo htmlspecialchars(stripslashes($_POST['mitteilung'] ?? ''));?></textarea>
    			</li>          
   				 <li>	
  			    <input type="submit" name="submit" value="senden" class="button" />
    			 </li></ul>

 </form>
<?php
	} // Ende if($formularZeigen)
	
	
	/*
	G: Alternative zu D
	--------------------
	Das Formular ist korrekt ausgefüllt. Die Daten können verarbeitet werden.
	Rückmeldung an den Benutzer.
	*/
	else {
		
		// H: Versand als HTML-Mail an den Betreiber der Website (siehe php/kontakt-senden.php)
		require_once __DIR__ . '/php/kontakt-senden.php';
		$gesendet = kontaktMailSenden($_POST['name'] ?? '', $_POST['email'] ?? '', $_POST['wohnort'] ?? '', $_POST['mitteilung'] ?? '');

		// I: Rückmeldung an den Benutzer
		echo kontaktRueckmeldung($gesendet);

		
	}
	?>
                   
                    <br class="clear"/>
                </article>
            </section>
    </footer>
        <a href="#0" class="cd-top">Top</a>
        <script src="js/main.js"></script> <!-- Gem jQuery -->
	</body>
</html>

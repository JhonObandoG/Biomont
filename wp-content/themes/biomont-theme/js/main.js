/**
 * Biomont Theme JavaScript
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        
        // Toggle del menú móvil
        $('.mobile-menu-toggle').on('click', function() {
            $(this).toggleClass('active');
            $('.main-navigation').toggleClass('active');
        });

        // Cerrar menú móvil al hacer clic en un enlace
        $('.main-navigation a').on('click', function() {
            if ($(window).width() <= 768) {
                $('.mobile-menu-toggle').removeClass('active');
                $('.main-navigation').removeClass('active');
            }
        });

        // Toggle de la barra de búsqueda
        $('.search-toggle').on('click', function() {
            $('.search-bar').slideToggle(300);
            if ($('.search-bar').is(':visible')) {
                $('.search-bar input[type="search"]').focus();
            }
        });

        // Cerrar barra de búsqueda
        $('.search-close').on('click', function() {
            $('.search-bar').slideUp(300);
        });

        // Selector de idioma (placeholder - puede expandirse con dropdown)
        $('.language-selector').on('click', function(e) {
            e.preventDefault();
            // Aquí se puede agregar funcionalidad de cambio de idioma
            // Por ahora solo muestra un mensaje
            console.log('Selector de idioma clickeado');
        });

        // Smooth scroll para enlaces
        $('a[href^="#"]').on('click', function(event) {
            var target = $(this.getAttribute('href'));
            if (target.length) {
                event.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 80
                }, 1000);
            }
        });

        // Formulario de newsletter
        $('.newsletter-form').on('submit', function(e) {
            e.preventDefault();
            var email = $(this).find('input[type="email"]').val();
            
            if (email) {
                // Aquí puedes agregar la lógica para enviar el email
                alert('¡Gracias por suscribirte! Te mantendremos informado de nuestras novedades.');
                $(this).find('input[type="email"]').val('');
            }
        });

        // Animación de scroll para elementos
        function animateOnScroll() {
            $('.product-card, .species-item').each(function() {
                var elementTop = $(this).offset().top;
                var elementBottom = elementTop + $(this).outerHeight();
                var viewportTop = $(window).scrollTop();
                var viewportBottom = viewportTop + $(window).height();

                if (elementBottom > viewportTop && elementTop < viewportBottom) {
                    $(this).addClass('animated');
                }
            });
        }

        $(window).on('scroll', animateOnScroll);
        animateOnScroll();

        // Cerrar menú móvil al redimensionar si se vuelve desktop
        $(window).on('resize', function() {
            if ($(window).width() > 768) {
                $('.mobile-menu-toggle').removeClass('active');
                $('.main-navigation').removeClass('active');
            }
        });
    });

})(jQuery);


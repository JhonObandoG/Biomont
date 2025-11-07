<?php
/**
 * Template para la página de inicio
 *
 * @package Biomont_Theme
 */

get_header();
?>

<main id="main" class="site-main">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1>65 Aniversario</h1>
            <p>Investigación, producción y comercialización de productos veterinarios.</p>
        </div>
    </section>

    <!-- Productos Destacados -->
    <section class="products-section">
        <div class="section-container">
            <h2 class="section-title">Nuestros Productos</h2>
            
            <div class="products-grid">
                <!-- Producto 1: Imperia -->
                <div class="product-card">
                    <div class="product-image" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"></div>
                    <div class="product-info">
                        <h3>Imperia</h3>
                        <p>Antiparasitario externo formulado con Sarolaner micronizado</p>
                        <a href="<?php echo esc_url(home_url('/productos/imperia')); ?>" class="btn-primary">Conoce Imperia</a>
                    </div>
                </div>

                <!-- Producto 2: Oppia -->
                <div class="product-card">
                    <div class="product-image" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);"></div>
                    <div class="product-info">
                        <h3>Oppia</h3>
                        <p>Para el manejo de dolor moderado a severo en caninos y felinos</p>
                        <a href="<?php echo esc_url(home_url('/productos/oppia')); ?>" class="btn-primary">Conoce Oppia</a>
                    </div>
                </div>

                <!-- Producto 3: Mascotabs -->
                <div class="product-card">
                    <div class="product-image" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);"></div>
                    <div class="product-info">
                        <h3>Mascotabs</h3>
                        <p>Suplemento nutricional que brinda salud, energía y nutrición cada día</p>
                        <a href="<?php echo esc_url(home_url('/productos/mascotabs')); ?>" class="btn-primary">Conoce Mascotabs</a>
                    </div>
                </div>

                <!-- Producto 4: Serentis -->
                <div class="product-card">
                    <div class="product-image" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);"></div>
                    <div class="product-info">
                        <h3>Serentis</h3>
                        <p>Para el tratamiento y la prevención de náuseas y vómitos en perros y gatos</p>
                        <a href="<?php echo esc_url(home_url('/productos/serentis')); ?>" class="btn-primary">Conoce Serentis</a>
                    </div>
                </div>

                <!-- Producto 5: Tulabiot -->
                <div class="product-card">
                    <div class="product-image" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);"></div>
                    <div class="product-info">
                        <h3>Tulabiot</h3>
                        <p>Para combatir enfermedades respiratorias y procesos inflamatorios</p>
                        <a href="<?php echo esc_url(home_url('/productos/tulabiot')); ?>" class="btn-primary">Conoce Tulabiot</a>
                    </div>
                </div>

                <!-- Producto 6: Kuagula -->
                <div class="product-card">
                    <div class="product-image" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);"></div>
                    <div class="product-info">
                        <h3>Kuagula</h3>
                        <p>Antifibrinolítico indicado para la prevención y tratamiento de hemorragias</p>
                        <a href="<?php echo esc_url(home_url('/productos/kuagula')); ?>" class="btn-primary">Conoce Kuagula</a>
                    </div>
                </div>

                <!-- Producto 7: Classica -->
                <div class="product-card">
                    <div class="product-image" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);"></div>
                    <div class="product-info">
                        <h3>Classica</h3>
                        <p>Para el control del dolor crónico y la ansiedad</p>
                        <a href="<?php echo esc_url(home_url('/productos/classica')); ?>" class="btn-primary">Conoce Classica</a>
                    </div>
                </div>

                <!-- Producto 8: Proteggo -->
                <div class="product-card">
                    <div class="product-image" style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);"></div>
                    <div class="product-info">
                        <h3>Proteggo</h3>
                        <p>Antiparasitario externo que elimina: pulgas, garrapatas y ácaros</p>
                        <a href="<?php echo esc_url(home_url('/productos/proteggo')); ?>" class="btn-primary">Conoce más</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Especies Section -->
    <section class="species-section">
        <div class="section-container">
            <h2 class="section-title">Productos por Especies</h2>
            
            <div class="species-grid">
                <div class="species-item">
                    <div class="species-icon">🐕</div>
                    <h4>Caninos</h4>
                </div>
                <div class="species-item">
                    <div class="species-icon">🐈</div>
                    <h4>Felinos</h4>
                </div>
                <div class="species-item">
                    <div class="species-icon">🐴</div>
                    <h4>Equinos</h4>
                </div>
                <div class="species-item">
                    <div class="species-icon">🐄</div>
                    <h4>Bovinos</h4>
                </div>
                <div class="species-item">
                    <div class="species-icon">🐷</div>
                    <h4>Porcinos</h4>
                </div>
                <div class="species-item">
                    <div class="species-icon">🐑</div>
                    <h4>Ovinos</h4>
                </div>
                <div class="species-item">
                    <div class="species-icon">🐐</div>
                    <h4>Caprinos</h4>
                </div>
                <div class="species-item">
                    <div class="species-icon">🐰</div>
                    <h4>Conejos</h4>
                </div>
                <div class="species-item">
                    <div class="species-icon">🐦</div>
                    <h4>Aves</h4>
                </div>
                <div class="species-item">
                    <div class="species-icon">🐝</div>
                    <h4>Abejas</h4>
                </div>
                <div class="species-item">
                    <div class="species-icon">🦙</div>
                    <h4>Camélidos</h4>
                </div>
                <div class="species-item">
                    <div class="species-icon">🐹</div>
                    <h4>Cuyes</h4>
                </div>
            </div>
        </div>
    </section>

    <!-- Distribuidores Section -->
    <section class="distributors-section">
        <div class="section-container">
            <h2 class="section-title">Encuéntranos en tus tiendas favoritas</h2>
            
            <div class="distributors-grid">
                <div class="distributor-logo">
                    <span>Gopet</span>
                </div>
                <div class="distributor-logo">
                    <span>Oechsle</span>
                </div>
                <div class="distributor-logo">
                    <span>Mister Pet</span>
                </div>
                <div class="distributor-logo">
                    <span>Ripley</span>
                </div>
                <div class="distributor-logo">
                    <span>Yohzoopets</span>
                </div>
                <div class="distributor-logo">
                    <span>Sparkpet</span>
                </div>
                <div class="distributor-logo">
                    <span>Royalpet</span>
                </div>
                <div class="distributor-logo">
                    <span>Pharmivet</span>
                </div>
                <div class="distributor-logo">
                    <span>Mascotify</span>
                </div>
                <div class="distributor-logo">
                    <span>Falabella</span>
                </div>
                <div class="distributor-logo">
                    <span>Conagroust</span>
                </div>
                <div class="distributor-logo">
                    <span>Allju</span>
                </div>
                <div class="distributor-logo">
                    <span>Petsland</span>
                </div>
                <div class="distributor-logo">
                    <span>Petfecto</span>
                </div>
                <div class="distributor-logo">
                    <span>Superpet</span>
                </div>
                <div class="distributor-logo">
                    <span>Mascota.pe</span>
                </div>
                <div class="distributor-logo">
                    <span>Mascota Veloz</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section">
        <div class="section-container">
            <h2>¡Suscríbete!</h2>
            <p>¡Regístrate y sé el primero en descubrir nuestros nuevos lanzamientos para el cuidado de tus mascotas! Juntos, ¡mejoramos la salud animal!</p>
            
            <form class="newsletter-form" action="#" method="post">
                <input type="email" name="email" placeholder="Ingresa tu correo electrónico" required>
                <button type="submit">Suscribirme</button>
            </form>
        </div>
    </section>

    <!-- Secciones Adicionales -->
    <section class="additional-sections" style="padding: 4rem 2rem;">
        <div class="section-container">
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"></div>
                    <div class="product-info">
                        <h3>¡Agenda una visita veterinaria!</h3>
                        <p>Conoce más de nuestra línea de tabletas</p>
                        <a href="<?php echo esc_url(home_url('/visitas-veterinarias')); ?>" class="btn-primary">Agenda tu cita</a>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);"></div>
                    <div class="product-info">
                        <h3>¡Proteggo te premia!</h3>
                        <p>Realiza compras de S/ 600 o más y gana.</p>
                        <a href="<?php echo esc_url(home_url('/centro-canje')); ?>" class="btn-primary">Conoce más</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();


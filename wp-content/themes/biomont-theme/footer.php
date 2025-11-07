<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-section">
            <h4>Productos</h4>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/productos/animales-compania')); ?>">Animales de compañía</a></li>
                <li><a href="<?php echo esc_url(home_url('/productos/animales-produccion')); ?>">Animales de producción</a></li>
                <li><a href="<?php echo esc_url(home_url('/productos')); ?>">Todos los productos</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h4>Empresa</h4>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/nosotros')); ?>">Sobre la empresa</a></li>
                <li><a href="<?php echo esc_url(home_url('/visitas-veterinarias')); ?>">Visitas veterinarias</a></li>
                <li><a href="<?php echo esc_url(home_url('/centro-canje')); ?>">Centro de Canje</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h4>Información</h4>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/politica-cookies')); ?>">Política de Cookies</a></li>
                <li><a href="<?php echo esc_url(home_url('/politica-privacidad')); ?>">Política de Privacidad</a></li>
                <li><a href="<?php echo esc_url(home_url('/donde-comprar')); ?>">¿Dónde comprar?</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h4>Contacto</h4>
            <p>Av. Industrial 184 . Ate, Lima, Perú</p>
            <p>Tel: (511) 206-2700</p>
            <p>Email: marketing@biomont.com.pe</p>
            
            <div class="social-links">
                <a href="#" aria-label="Facebook">FB</a>
                <a href="#" aria-label="Instagram">IG</a>
                <a href="#" aria-label="LinkedIn">LI</a>
                <a href="#" aria-label="YouTube">YT</a>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Biomont. Todos los derechos reservados.</p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>


<?php
/**
 * Footer template for the "Cour à Scrap" theme.
 * Provides a classic fallback wrapper; block templates will generally render footer.html instead.
 *
 * @package CourAScrap
 */
?>
</main>

<footer class="site-footer legacy-footer">
    <div class="footer-bottom">
        <span>© <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?></span>
        <span class="dot">•</span>
        <span><?php _e('Recyclage auto au Québec', 'cour-a-scrap'); ?></span>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
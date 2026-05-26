<?php
/**
 * =========================================================
 * FILE: includes/footer.php
 * PURPOSE: Reusable HTML footer. Closes all wrappers
 *          opened in header.php and links to JavaScript.
 * =========================================================
 */
?>

    </div><!-- /.container (opened in header.php) -->
</main><!-- /.page-main -->

<!-- ═══════════════════════════════════════════════════════
     SITE FOOTER
     ═══════════════════════════════════════════════════════ -->
<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-brand">
            <span>🎓 SRMS</span>
            <p>Student Record Management System</p>
        </div>
        <div class="footer-info">
            <p>Built with PHP &amp; XML · Academic Project</p>
            <p class="footer-year">© <?= date('Y') ?> — All records are fictitious</p>
        </div>
        <div class="footer-tech">
            <span class="tech-badge">PHP</span>
            <span class="tech-badge">XML</span>
            <span class="tech-badge">HTML5</span>
            <span class="tech-badge">CSS3</span>
        </div>
    </div>
</footer>

<!-- Main JavaScript file -->
<script src="/srms/js/script.js"></script>

</body>
</html>

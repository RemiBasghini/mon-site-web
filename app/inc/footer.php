<?php
// Fichier : footer.php
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Pied de page du site. 
?>

</main>

<footer class="site-footer">
    <div class="container">
        <p>© <?= date('Y') ?> OneSeat. Tous droits réservés.</p>
        <nav class="footer-nav">
            <a href="<?= e(url('index.php?page=mentions')) ?>">Mentions légales</a>
            <a href="<?= e(url('index.php?page=privacy')) ?>">Politique de confidentialité</a>
        </nav>
    </div>
</footer>

</div> <!-- fermeture de .page-wrapper -->

<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
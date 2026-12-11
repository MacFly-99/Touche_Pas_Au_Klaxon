</div> <!-- Fermeture du container ouvert dans le header -->

<footer class="mt-5 py-4" style="background-color: #00497c; border-top: 4px solid #0074c7;">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 col-md-4 text-center text-md-start">
                <h5 class="text-white fw-bold mb-3 d-flex align-items-center justify-content-center justify-content-md-start">
                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center me-2 shadow-sm" style="width: 45px; height: 45px; overflow: hidden; flex-shrink: 0;">
                        <img src="<?= BASE_URL ?>/assets/img/Logo.jpg" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    Touche Pas Au Klaxon
                </h5>
                <p class="text-white-50 small mb-0">
                    La solution de covoiturage interne pour faciliter vos déplacements professionnels au sein de l'entreprise.
                </p>
            </div>

            <div class="col-12 col-sm-6 col-md-2 text-center text-md-start">
                <h6 class="text-white text-uppercase fw-bold mb-3">Navigation</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <a href="<?= BASE_URL ?>/" class="text-white-50 text-decoration-none hover-white">
                            <i class="bi bi-chevron-right small me-1"></i>Accueil
                        </a>
                    </li>
                    <?php if (isset($_SESSION['user'])): ?>
                        <li class="mb-2">
                            <a href="<?= BASE_URL ?>/trip/create" class="text-white-50 text-decoration-none hover-white">
                                <i class="bi bi-chevron-right small me-1"></i>Proposer un trajet
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="col-12 col-sm-6 col-md-3 text-center text-md-start">
                <h6 class="text-white text-uppercase fw-bold mb-3">Informations</h6>
                <p class="text-white-50 small mb-1">
                    <i class="bi bi-code-slash me-2"></i>Développé en MVC PHP
                </p>
                <p class="text-white-50 small mb-0">
                    <i class="bi bi-person-badge me-2"></i>Projet de MacFly-99
                </p>
            </div>

            <div class="col-12 col-sm-12 col-md-3 text-center text-md-start">
                <h6 class="text-white text-uppercase fw-bold mb-3">Légal</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <a href="<?= BASE_URL ?>/legal/notices" class="text-white-50 text-decoration-none hover-white">
                            <i class="bi bi-file-earmark-text me-1"></i>Mentions légales
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="<?= BASE_URL ?>/legal/privacy-policy" class="text-white-50 text-decoration-none hover-white">
                            <i class="bi bi-shield-check me-1"></i>Politique de confidentialité
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <div class="row">
            <div class="col-12 text-center">
                <p class="text-white-50 small mb-0">
                    &copy; <?= date('Y') ?> - Touche Pas Au Klaxon. Tous droits réservés. Usage interne uniquement.
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- JS EN LOCAL (Plus de blocage CSP) -->
<script src="<?= BASE_URL ?>/assets/vendor/js/bootstrap.bundle.min.js"></script>

<style>
    .hover-white:hover {
        color: #ffffff !important;
        transition: color 0.2s ease-in-out;
    }
</style>
</body>
</html>
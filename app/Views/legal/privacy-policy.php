<?php
$lastUpdate = '11 décembre 2026';
?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-10 col-xl-9">
        <div class="card shadow-sm border-0 rounded-4 mt-4">
            <div class="card-body p-4 p-md-5">

                <!-- EN-TÊTE -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4 pb-3 border-bottom">
                    <h1 class="h3 fw-bold text-primary mb-0">
                        <i class="bi bi-shield-check me-2"></i>Politique de Confidentialité
                    </h1>
                    <span class="badge bg-light text-secondary border">
                        <i class="bi bi-clock-history me-1"></i>Mise à jour le <?= htmlspecialchars($lastUpdate) ?>
                    </span>
                </div>

                <p class="lead text-muted mb-4">
                    La présente Politique de Confidentialité décrit la manière dont l'application <strong>Touche Pas Au Klaxon</strong> collecte, utilise, conserve et protège les données personnelles de ses utilisateurs, conformément au <strong>Règlement (UE) 2016/679</strong> (RGPD) et à la <strong>Loi n° 78-17 du 6 janvier 1978 modifiée</strong> (Loi Informatique et Libertés).
                </p>

                <!-- SOMMAIRE -->
                <nav class="bg-light rounded-3 p-3 p-md-4 mb-5" aria-label="Sommaire">
                    <h2 class="h6 fw-bold text-secondary mb-3">
                        <i class="bi bi-list-ul me-2"></i>Sommaire
                    </h2>
                    <ol class="mb-0 small ps-3">
                        <li class="mb-1"><a href="#responsable" class="text-decoration-none">Responsable du traitement</a></li>
                        <li class="mb-1"><a href="#collecte" class="text-decoration-none">Données collectées</a></li>
                        <li class="mb-1"><a href="#finalites" class="text-decoration-none">Finalités du traitement</a></li>
                        <li class="mb-1"><a href="#base-legale" class="text-decoration-none">Base légale</a></li>
                        <li class="mb-1"><a href="#destinataires" class="text-decoration-none">Destinataires des données</a></li>
                        <li class="mb-1"><a href="#conservation" class="text-decoration-none">Durée de conservation</a></li>
                        <li class="mb-1"><a href="#transferts" class="text-decoration-none">Transferts hors Union Européenne</a></li>
                        <li class="mb-1"><a href="#droits" class="text-decoration-none">Vos droits</a></li>
                        <li class="mb-1"><a href="#securite" class="text-decoration-none">Sécurité des données</a></li>
                        <li class="mb-1"><a href="#cookies" class="text-decoration-none">Cookies</a></li>
                        <li class="mb-1"><a href="#mineurs" class="text-decoration-none">Protection des mineurs</a></li>
                        <li class="mb-1"><a href="#modifications" class="text-decoration-none">Modifications</a></li>
                        <li class="mb-0"><a href="#reclamation" class="text-decoration-none">Réclamation & contact</a></li>
                    </ol>
                </nav>

                <!-- 1. RESPONSABLE -->
                <section id="responsable" class="mb-5">
                    <h2 class="h5 fw-bold text-secondary mb-3">
                        <span class="badge bg-primary me-2">1</span>Responsable du traitement
                    </h2>
                    <p class="text-muted">
                        Le responsable du traitement des données à caractère personnel est l'entité éditrice de l'application <strong>Touche Pas Au Klaxon</strong>, joignable à l'adresse :
                        <a href="mailto:dpo@touchepasauklaxon.local" class="text-decoration-none">
                            <i class="bi bi-envelope me-1"></i>contact.matteo.devweb@gmail.com
                        </a>
                    </p>
                    <p class="text-muted mb-0">
                        L'application étant destinée à un usage interne, aucun Délégué à la Protection des Données (DPO) externe n'est désigné. Les demandes relatives aux données personnelles sont traitées par l'administrateur de l'application.
                    </p>
                </section>

                <!-- 2. DONNÉES COLLECTÉES -->
                <section id="collecte" class="mb-5">
                    <h2 class="h5 fw-bold text-secondary mb-3">
                        <span class="badge bg-primary me-2">2</span>Données collectées
                    </h2>
                    <p class="text-muted">
                        Dans le cadre de l'utilisation de l'application, les catégories de données suivantes sont collectées :
                    </p>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle small">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" style="width: 30%;">Catégorie</th>
                                    <th scope="col">Données concernées</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Identité</strong></td>
                                    <td>Matteo DevWeb</td>
                                </tr>
                                <tr>
                                    <td><strong>Coordonnées</strong></td>
                                    <td>Adresse email professionnelle, numéro de téléphone</td>
                                </tr>
                                <tr>
                                    <td><strong>Authentification</strong></td>
                                    <td>Mot de passe (stocké exclusivement sous forme de hash bcrypt)</td>
                                </tr>
                                <tr>
                                    <td><strong>Activité covoiturage</strong></td>
                                    <td>Trajets proposés (agences de départ/arrivée, dates, heures, nombre de places)</td>
                                </tr>
                                <tr>
                                    <td><strong>Métadonnées techniques</strong></td>
                                    <td>Identifiant de session, horodatage de création/suppression du compte</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="text-muted mb-0">
                        Aucune donnée dite « sensible » au sens de l'article 9 du RGPD (santé, origine ethnique, opinions politiques, religion, orientation sexuelle, etc.) n'est collectée.
                    </p>
                </section>

                <!-- 3. FINALITÉS -->
                <section id="finalites" class="mb-5">
                    <h2 class="h5 fw-bold text-secondary mb-3">
                        <span class="badge bg-primary me-2">3</span>Finalités du traitement
                    </h2>
                    <p class="text-muted">Les données collectées sont traitées pour les finalités suivantes :</p>
                    <ul class="text-muted mb-0">
                        <li class="mb-1">Gestion de l'authentification et de la sécurité des comptes utilisateurs ;</li>
                        <li class="mb-1">Mise en relation entre collaborateurs pour le covoiturage professionnel ;</li>
                        <li class="mb-1">Affichage et gestion des trajets proposés (création, modification, suppression) ;</li>
                        <li class="mb-1">Administration des comptes par les utilisateurs disposant du rôle administrateur ;</li>
                        <li class="mb-0">Respect des obligations légales, comptables et de sécurité auxquelles l'éditeur est soumis.</li>
                    </ul>
                    <p class="text-muted mt-2 mb-0">
                        Aucune donnée n'est utilisée à des fins de prospection commerciale, de publicité ciblée ou de profilage.
                    </p>
                </section>

                <!-- 4. BASE LÉGALE -->
                <section id="base-legale" class="mb-5">
                    <h2 class="h5 fw-bold text-secondary mb-3">
                        <span class="badge bg-primary me-2">4</span>Base légale
                    </h2>
                    <p class="text-muted">
                        Conformément à l'article 6 du RGPD, chaque traitement repose sur une base légale identifiée :
                    </p>
                    <ul class="text-muted mb-0">
                        <li class="mb-1"><strong>Exécution du contrat</strong> (art. 6.1.b) — pour la gestion du compte utilisateur et la mise en relation dans le cadre du covoiturage ;</li>
                        <li class="mb-1"><strong>Intérêt légitime</strong> (art. 6.1.f) — pour la sécurité de l'application, la prévention des abus et la bonne administration du service ;</li>
                        <li class="mb-0"><strong>Obligation légale</strong> (art. 6.1.c) — pour la conservation des données nécessaires au respect des obligations comptables et légales.</li>
                    </ul>
                </section>

                <!-- 5. DESTINATAIRES -->
                <section id="destinataires" class="mb-5">
                    <h2 class="h5 fw-bold text-secondary mb-3">
                        <span class="badge bg-primary me-2">5</span>Destinataires des données
                    </h2>
                    <p class="text-muted">Les données sont accessibles uniquement aux personnes suivantes, dans la limite de leurs attributions :</p>
                    <ul class="text-muted mb-0">
                        <li class="mb-1"><strong>L'utilisateur lui-même</strong>, pour ses propres données ;</li>
                        <li class="mb-1"><strong>Les autres utilisateurs connectés</strong>, pour les données strictement nécessaires à la mise en relation (nom, prénom, email, téléphone et trajet) — ces informations sont visibles uniquement dans le cadre d'un trajet publié ;</li>
                        <li class="mb-1"><strong>Les administrateurs de l'application</strong>, pour la gestion des comptes et la modération ;</li>
                        <li class="mb-0"><strong>L'hébergeur Render Services, Inc.</strong>, en qualité de sous-traitant au sens de l'article 28 du RGPD, pour l'hébergement technique de l'application.</li>
                    </ul>
                    <p class="text-muted mt-2 mb-0">
                        Aucune donnée n'est cédée, vendue ou louée à des tiers à des fins commerciales.
                    </p>
                </section>

                <!-- 6. CONSERVATION -->
                <section id="conservation" class="mb-5">
                    <h2 class="h5 fw-bold text-secondary mb-3">
                        <span class="badge bg-primary me-2">6</span>Durée de conservation
                    </h2>
                    <p class="text-muted">Les données sont conservées pour la durée strictement nécessaire aux finalités pour lesquelles elles ont été collectées :</p>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle small">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" style="width: 50%;">Catégorie</th>
                                    <th scope="col">Durée de conservation</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Données de compte (identité, coordonnées)</td>
                                    <td>Jusqu'à la suppression du compte + <strong>3 ans</strong> en archivage intermédiaire</td>
                                </tr>
                                <tr>
                                    <td>Trajets proposés</td>
                                    <td><strong>1 an</strong> après la date du trajet</td>
                                </tr>
                                <tr>
                                    <td>Journaux de sécurité (logs)</td>
                                    <td><strong>12 mois</strong> maximum</td>
                                </tr>
                                <tr>
                                    <td>Comptes inactifs</td>
                                    <td>Suppression après <strong>3 ans</strong> d'inactivité</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="alert alert-info small mb-0 mt-3">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Note sur la suppression</strong> : en cas de suppression d'un compte utilisateur, l'application applique une suppression dite « logique » (<em>soft delete</em>) qui conserve temporairement les données pour des raisons de sécurité et de traçabilité, avant purge définitive à l'issue de la période de 3 ans.
                    </div>
                </section>

                <!-- 7. TRANSFERTS -->
                <section id="transferts" class="mb-5">
                    <h2 class="h5 fw-bold text-secondary mb-3">
                        <span class="badge bg-primary me-2">7</span>Transferts hors Union Européenne
                    </h2>
                    <p class="text-muted">
                        L'hébergeur <strong>Render Services, Inc.</strong> étant établi aux États-Unis, les données peuvent être transférées en dehors de l'Union Européenne. Ce transfert est encadré par :
                    </p>
                    <ul class="text-muted mb-0">
                        <li class="mb-1">Les <strong>Clauses Contractuelles Types</strong> (CCT) adoptées par la Commission Européenne, conformément à l'article 46.2.c du RGPD ;</li>
                        <li class="mb-0">La mise en œuvre de mesures techniques et organisationnelles appropriées (chiffrement des communications via TLS/SSL, isolation des données par utilisateur).</li>
                    </ul>
                    <p class="text-muted mt-2 mb-0">
                        Pour plus d'informations, vous pouvez consulter la politique de confidentialité de Render :
                        <a href="https://render.com/privacy" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
                            https://render.com/privacy <i class="bi bi-box-arrow-up-right small"></i>
                        </a>
                    </p>
                </section>

                <!-- 8. DROITS -->
                <section id="droits" class="mb-5">
                    <h2 class="h5 fw-bold text-secondary mb-3">
                        <span class="badge bg-primary me-2">8</span>Vos droits
                    </h2>
                    <p class="text-muted">
                        Conformément aux articles 15 à 22 du RGPD, vous disposez des droits suivants sur vos données personnelles :
                    </p>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="border rounded-3 p-3 h-100">
                                <h3 class="h6 fw-bold text-primary mb-2">
                                    <i class="bi bi-eye me-1"></i>Droit d'accès
                                </h3>
                                <p class="small text-muted mb-0">Obtenir la confirmation que vos données sont traitées et en recevoir une copie.</p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="border rounded-3 p-3 h-100">
                                <h3 class="h6 fw-bold text-primary mb-2">
                                    <i class="bi bi-pencil-square me-1"></i>Droit de rectification
                                </h3>
                                <p class="small text-muted mb-0">Faire corriger des données inexactes ou incomplètes.</p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="border rounded-3 p-3 h-100">
                                <h3 class="h6 fw-bold text-primary mb-2">
                                    <i class="bi bi-trash me-1"></i>Droit à l'effacement
                                </h3>
                                <p class="small text-muted mb-0">Demander la suppression de vos données, sous réserve des obligations légales de conservation.</p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="border rounded-3 p-3 h-100">
                                <h3 class="h6 fw-bold text-primary mb-2">
                                    <i class="bi bi-pause-circle me-1"></i>Droit à la limitation
                                </h3>
                                <p class="small text-muted mb-0">Demander le gel temporaire du traitement de vos données.</p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="border rounded-3 p-3 h-100">
                                <h3 class="h6 fw-bold text-primary mb-2">
                                    <i class="bi bi-download me-1"></i>Droit à la portabilité
                                </h3>
                                <p class="small text-muted mb-0">Recevoir vos données dans un format structuré, couramment utilisé et lisible par machine.</p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="border rounded-3 p-3 h-100">
                                <h3 class="h6 fw-bold text-primary mb-2">
                                    <i class="bi bi-hand-thumbs-down me-1"></i>Droit d'opposition
                                </h3>
                                <p class="small text-muted mb-0">Vous opposer à un traitement fondé sur l'intérêt légitime, pour des raisons tenant à votre situation particulière.</p>
                            </div>
                        </div>
                    </div>
                    <p class="text-muted mt-3 mb-0">
                        Pour exercer ces droits, adressez votre demande à :
                        <a href="mailto:dpo@touchepasauklaxon.local" class="text-decoration-none">
                            <i class="bi bi-envelope me-1"></i>contact.matteo.devweb@gmail.com
                        </a>.
                        Une réponse vous sera apportée dans un délai maximal d'<strong>un mois</strong> à compter de la réception de la demande.
                    </p>
                </section>

                <!-- 9. SÉCURITÉ -->
                <section id="securite" class="mb-5">
                    <h2 class="h5 fw-bold text-secondary mb-3">
                        <span class="badge bg-primary me-2">9</span>Sécurité des données
                    </h2>
                    <p class="text-muted">
                        L'éditeur met en œuvre les mesures techniques et organisationnelles appropriées pour garantir un niveau de sécurité adapté au risque, conformément à l'article 32 du RGPD :
                    </p>
                    <ul class="text-muted mb-0">
                        <li class="mb-1"><strong>Chiffrement des mots de passe</strong> via l'algorithme bcrypt ;</li>
                        <li class="mb-1"><strong>Chiffrement des communications</strong> via TLS/HTTPS en production ;</li>
                        <li class="mb-1"><strong>Protection contre les injections SQL</strong> via requêtes préparées PDO ;</li>
                        <li class="mb-1"><strong>Protection contre les attaques CSRF</strong> via jetons à usage unique ;</li>
                        <li class="mb-1"><strong>Échappement systématique</strong> des données affichées pour prévenir les failles XSS ;</li>
                        <li class="mb-1"><strong>Cookies de session sécurisés</strong> (<code>HttpOnly</code>, <code>Secure</code>, <code>SameSite</code>) ;</li>
                        <li class="mb-1"><strong>Renouvellement de l'identifiant de session</strong> à chaque connexion réussie ;</li>
                        <li class="mb-0"><strong>Suppression logique</strong> des comptes pour préserver la traçabilité en cas de litige.</li>
                    </ul>
                </section>

                <!-- 10. COOKIES -->
                <section id="cookies" class="mb-5">
                    <h2 class="h5 fw-bold text-secondary mb-3">
                        <span class="badge bg-primary me-2">10</span>Cookies
                    </h2>
                    <p class="text-muted mb-0">
                        L'application utilise uniquement un cookie de session <strong>strictement nécessaire</strong> au maintien de l'authentification. Ce cookie est exempté de consentement préalable car indispensable à la fourniture du service, conformément aux lignes directrices de la CNIL. Aucun cookie publicitaire ni traceur tiers n'est déposé sur votre terminal.
                    </p>
                </section>

                <!-- 11. MINEURS -->
                <section id="mineurs" class="mb-5">
                    <h2 class="h5 fw-bold text-secondary mb-3">
                        <span class="badge bg-primary me-2">11</span>Protection des mineurs
                    </h2>
                    <p class="text-muted mb-0">
                        L'application est destinée à un usage professionnel interne et n'est pas conçue pour les mineurs de moins de 15 ans. Aucune donnée concernant des mineurs n'est collectée sciemment.
                    </p>
                </section>

                <!-- 12. MODIFICATIONS -->
                <section id="modifications" class="mb-5">
                    <h2 class="h5 fw-bold text-secondary mb-3">
                        <span class="badge bg-primary me-2">12</span>Modifications
                    </h2>
                    <p class="text-muted mb-0">
                        La présente Politique de Confidentialité peut être modifiée à tout moment afin de tenir compte des évolutions législatives, réglementaires ou techniques. La date de dernière mise à jour est indiquée en haut du présent document. En cas de modification substantielle, les utilisateurs en seront informés par un message visible lors de leur prochaine connexion.
                    </p>
                </section>

                <!-- 13. RÉCLAMATION -->
                <section id="reclamation" class="mb-4">
                    <h2 class="h5 fw-bold text-secondary mb-3">
                        <span class="badge bg-primary me-2">13</span>Réclamation & contact
                    </h2>
                    <p class="text-muted">
                        Pour toute question relative à la présente Politique de Confidentialité ou pour exercer vos droits, vous pouvez contacter :
                        <a href="mailto:dpo@touchepasauklaxon.local" class="text-decoration-none">
                            <i class="bi bi-envelope me-1"></i>contact.matteo.devweb@gmail.com
                        </a>
                    </p>
                    <p class="text-muted mb-0">
                        Si, après nous avoir contactés, vous estimez que vos droits ne sont pas respectés, vous avez la possibilité d'introduire une réclamation auprès de la <strong>Commission Nationale de l'Informatique et des Libertés (CNIL)</strong> :
                    </p>
                    <ul class="text-muted mb-0">
                        <li class="mb-1">En ligne : <a href="https://www.cnil.fr/fr/plaintes" target="_blank" rel="noopener noreferrer" class="text-decoration-none">https://www.cnil.fr/fr/plaintes <i class="bi bi-box-arrow-up-right small"></i></a></li>
                        <li class="mb-0">Par courrier : CNIL — 3 place de Fontenoy — TSA 80715 — 75334 Paris Cedex 07</li>
                    </ul>
                </section>

                <!-- RETOUR -->
                <div class="mt-5 pt-3 border-top">
                    <a href="<?= BASE_URL ?>/" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Retour à l'accueil
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
<div class="row justify-content-center">
    <div class="col-12 col-lg-10 col-xl-8">
        <h1 class="h3 mb-4 mt-3 text-secondary fw-bold">Proposer un nouveau trajet</h1>

        <?php if (isset($errors) && !empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/trip/store">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
            <!-- Informations de l'utilisateur (non modifiables) -->
            <?php $user = isset($user) && is_array($user) ? $user : []; ?>
            <?php $agencies = isset($agencies) && is_array($agencies) ? $agencies : []; ?>
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-light">
                    <strong><i class="bi bi-person-circle me-1"></i>Vos informations</strong>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Prénom</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($user['first_name'] ?? '') ?>" readonly>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label">Nom</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($user['last_name'] ?? '') ?>" readonly>
                        </div>
                        <div class="col-12 col-md-6 mb-3 mb-md-0">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" readonly>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Détails du trajet -->
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-light">
                    <strong><i class="bi bi-signpost-split me-1"></i>Détails du trajet</strong>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Départ -->
                        <div class="col-12 col-md-6 mb-3">
                            <label for="departure_agency" class="form-label">Agence de départ *</label>
                            <select class="form-select" id="departure_agency" name="departure_agency" required>
                                <option value="">-- Sélectionnez --</option>
                                <?php foreach ($agencies as $agency): ?>
                                    <option value="<?= (int)$agency['id'] ?>" 
                                        <?= (isset($old['departure_agency']) && $old['departure_agency'] == $agency['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($agency['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Arrivée -->
                        <div class="col-12 col-md-6 mb-3">
                            <label for="arrival_agency" class="form-label">Agence d'arrivée *</label>
                            <select class="form-select" id="arrival_agency" name="arrival_agency" required>
                                <option value="">-- Sélectionnez --</option>
                                <?php foreach ($agencies as $agency): ?>
                                    <option value="<?= (int)$agency['id'] ?>"
                                        <?= (isset($old['arrival_agency']) && $old['arrival_agency'] == $agency['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($agency['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Date et heure de départ -->
                        <div class="col-12 col-md-6 mb-3">
                            <label for="departure_datetime" class="form-label">Date de départ *</label>
                            <input type="date" class="form-control" id="departure_datetime" name="departure_datetime" 
                                   value="<?= isset($old['departure_datetime']) ? htmlspecialchars($old['departure_datetime']) : '' ?>" required>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label for="departure_time" class="form-label">Heure de départ *</label>
                            <input type="time" class="form-control" id="departure_time" name="departure_time" 
                                   value="<?= isset($old['departure_time']) ? htmlspecialchars($old['departure_time']) : '' ?>" required>
                        </div>

                        <!-- Date et heure d'arrivée -->
                        <div class="col-12 col-md-6 mb-3">
                            <label for="arrival_datetime" class="form-label">Date d'arrivée *</label>
                            <input type="date" class="form-control" id="arrival_datetime" name="arrival_datetime" 
                                   value="<?= isset($old['arrival_datetime']) ? htmlspecialchars($old['arrival_datetime']) : '' ?>" required>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label for="arrival_time" class="form-label">Heure d'arrivée *</label>
                            <input type="time" class="form-control" id="arrival_time" name="arrival_time" 
                                   value="<?= isset($old['arrival_time']) ? htmlspecialchars($old['arrival_time']) : '' ?>" required>
                        </div>

                        <!-- Nombre de places -->
                        <div class="col-12 col-md-6 mb-3 mb-md-0">
                            <label for="total_seats" class="form-label">Places totales *</label>
                            <input type="number" class="form-control" id="total_seats" name="total_seats" 
                                   min="1" value="<?= isset($old['total_seats']) ? htmlspecialchars($old['total_seats']) : '1' ?>" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-column-reverse flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2 mb-4">
                <a href="<?= BASE_URL ?>/" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm">
                    <i class="bi bi-check-circle me-1"></i> Créer le trajet
                </button>
            </div>
        </form>
    </div>
</div>
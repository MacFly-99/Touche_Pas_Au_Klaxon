<h1 class="h3 mb-4 mt-3 text-secondary fw-bold">Tous les Trajets (côté admin)</h1>

<div class="bg-white rounded-3 shadow-sm p-3">
    <table class="table table-hover align-middle mb-0 table-mobile-stack">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Départ</th>
                <th>Arrivée</th>
                <th>Jour et heure de départ</th>
                <th>Jour et heure d'arrivée</th>
                <th>Places totales</th>
                <th>Places disponibles</th>
                <th>Auteur</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($trips ?? [] as $trip): ?>
                <tr>
                    <td data-label="ID"><?= (int)$trip['id'] ?></td>
                    <td data-label="Départ"><?= htmlspecialchars($trip['departure_name']) ?></td>
                    <td data-label="Arrivée"><?= htmlspecialchars($trip['arrival_name']) ?></td>
                    <td data-label="Départ le"><?= date('d/m/Y H:i', strtotime($trip['departure_datetime'])) ?></td>
                    <td data-label="Arrivée le"><?= date('d/m/Y H:i', strtotime($trip['arrival_datetime'])) ?></td>
                    <td data-label="Places totales"><?= (int)$trip['total_seats'] ?></td>
                    <td data-label="Places dispo"><?= (int)$trip['available_seats'] ?></td>
                    <td data-label="Auteur"><?= htmlspecialchars($trip['author_first_name'] . ' ' . $trip['author_last_name']) ?></td>
                    <td class="text-end" data-label="Actions">
                        <button type="button" class="btn btn-danger btn-sm" 
                        data-bs-toggle="modal" 
                        data-bs-target="#deleteTripModal"
                        data-trip-id="<?= (int)$trip['id'] ?>">
                        <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal de confirmation suppression trajet (admin) -->
<div class="modal fade" id="deleteTripModal" tabindex="-1" aria-labelledby="deleteTripModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteTripModalLabel">Confirmer la suppression</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer ce trajet ?</p>
                <p class="text-danger fw-bold">⚠️ Cette action ne peut pas être annulée.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="deleteTripForm" method="POST" style="display:inline;">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('[data-bs-toggle="modal"][data-bs-target="#deleteTripModal"]');
    const deleteForm = document.getElementById('deleteTripForm');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const tripId = this.getAttribute('data-trip-id');
            deleteForm.action = '<?= BASE_URL ?>/admin/tripDelete/' + tripId;
        });
    });
});
</script>
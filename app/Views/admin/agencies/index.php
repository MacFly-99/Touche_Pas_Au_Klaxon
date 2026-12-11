<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4 mt-3">
    <h1 class="h3 mb-0 text-secondary fw-bold">Gestion des agences</h1>
    <a href="<?= BASE_URL ?>/admin/agencyCreate" class="btn btn-primary shadow-sm w-100 w-md-auto text-nowrap">
        <i class="bi bi-plus-lg me-1"></i> Ajouter une agence
    </a>
</div>

<div class="bg-white rounded-3 shadow-sm p-3">
    <table class="table table-hover align-middle mb-0 table-mobile-stack">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (($agencies ?? []) as $agency): ?>
                <tr>
                    <td data-label="ID"><?= (int)$agency['id'] ?></td>
                    <td data-label="Nom"><strong><?= htmlspecialchars($agency['name']) ?></strong></td>
                    <td class="text-end" data-label="Actions">
                        <div class="d-flex flex-column flex-md-row gap-2 justify-content-end">
                            <a href="<?= BASE_URL ?>/admin/agencyEdit/<?= (int)$agency['id'] ?>" class="btn btn-warning btn-sm w-100">
                                <i class="bi bi-pencil-square"></i> Modifier
                            </a>
                            <button type="button" class="btn btn-danger btn-sm w-100" 
                            data-bs-toggle="modal" 
                            data-bs-target="#deleteAgencyModal"
                            data-agency-id="<?= (int)$agency['id'] ?>"
                            data-agency-name="<?= htmlspecialchars($agency['name']) ?>">
                            <i class="bi bi-trash"></i> Supprimer
                            </button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal de confirmation suppression agence -->
<div class="modal fade" id="deleteAgencyModal" tabindex="-1" aria-labelledby="deleteAgencyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteAgencyModalLabel">Confirmer la suppression</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer cette agence <strong id="agencyNameDisplay"></strong>?</p>
                <p class="text-danger fw-bold">⚠️ Cette action ne peut pas être annulée.</p>
                <p>Tous les trajets associés à cette agence seront aussi supprimés.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="deleteAgencyForm" method="POST" style="display:inline;">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('[data-bs-toggle="modal"][data-bs-target="#deleteAgencyModal"]');
    const deleteForm = document.getElementById('deleteAgencyForm');
    const agencyNameDisplay = document.getElementById('agencyNameDisplay');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const agencyId = this.getAttribute('data-agency-id');
            const agencyName = this.getAttribute('data-agency-name');
            deleteForm.action = '<?= BASE_URL ?>/admin/agencyDelete/' + agencyId;
            if (agencyNameDisplay) {
                agencyNameDisplay.textContent = agencyName;
            }
        });
    });
});
</script>
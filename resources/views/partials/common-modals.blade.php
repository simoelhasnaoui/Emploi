<!-- Generic Swiss Confirmation Modal -->
<div class="modal fade" id="confirmSwissModal" tabindex="-1" aria-hidden="true" style="z-index: 1070;">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle mb-2" style="width: 64px; height: 64px;">
                        <i class="bi bi-trash3-fill" style="font-size: 1.8rem;"></i>
                    </div>
                </div>
                <h5 class="fw-700 mb-2" id="confirmSwissTitle" style="font-family: 'Clash Display', sans-serif; letter-spacing: 0.5px;">SUPPRESSION</h5>
                <p class="text-muted small mb-4" id="confirmSwissMessage">Cette action est irréversible. Voulez-vous continuer ?</p>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light flex-fill py-2 fw-600 text-muted" data-bs-dismiss="modal" style="border-radius: 8px;">ANNULER</button>
                    <button type="button" id="confirmSwissBtn" class="btn btn-danger flex-fill py-2 fw-600 shadow-sm" style="border-radius: 8px;">SUPPRIMER</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Add Modal -->
<div class="modal fade" id="quickAddModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px; border: none; overflow: visible; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
            <div class="modal-header d-flex align-items-center justify-content-between px-4 py-3" 
                 style="background: var(--primary); border-top-left-radius: 12px; border-top-right-radius: 12px;">
                <h5 class="modal-title text-white fw-700 m-0" style="font-family: 'Clash Display', sans-serif; letter-spacing: 0.5px;">
                    <i class="bi bi-lightning-charge-fill me-2" style="opacity: 0.85;"></i>PLANIFICATION RAPIDE
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="quickAddForm">
                    <input type="hidden" name="date" id="qa_date">
                    <input type="hidden" name="creneau" id="qa_creneau">
                    
                    <div class="mb-3">
                        <label class="form-label fw-600 text-muted small text-uppercase" style="letter-spacing: 1px;">Groupe</label>
                        <select name="groupe_id" id="qa_groupe" class="form-select form-select-lg shadow-sm" required>
                            <option value="">— Sélectionner un groupe —</option>
                            @foreach($groupes as $g)
                                <option value="{{ $g->id }}" data-filiere="{{ $g->filiere_id }}">{{ $g->code }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-600 text-muted small text-uppercase" style="letter-spacing: 1px;">Module / Matière</label>
                        <select name="matiere" id="qa_matiere" class="form-select shadow-sm" required>
                            <option value="">— Choisir un groupe d'abord —</option>
                        </select>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-600 text-muted small text-uppercase" style="letter-spacing: 1px;">Formateur</label>
                            <select name="formateur_id" class="form-select shadow-sm" required>
                                <option value="">— Formateur —</option>
                                @foreach($formateurs as $f)
                                    <option value="{{ $f->id }}">{{ $f->prenom }} {{ $f->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600 text-muted small text-uppercase" style="letter-spacing: 1px;">Salle</label>
                            <select name="salle_id" class="form-select shadow-sm" required>
                                <option value="">— Salle —</option>
                                @foreach($salles as $s)
                                    <option value="{{ $s->id }}">{{ $s->code }} ({{ $s->type }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="form-label fw-600 text-muted small text-uppercase d-block mb-2" style="letter-spacing: 1px;">Type de séance</label>
                        <div class="d-flex gap-2">
                            <input type="radio" class="btn-check" name="type_seance" id="type_cours" value="Cours" checked autocomplete="off">
                            <label class="btn btn-outline-primary flex-fill fw-600" for="type_cours">COURS</label>

                            <input type="radio" class="btn-check" name="type_seance" id="type_tp" value="TP" autocomplete="off">
                            <label class="btn btn-outline-success flex-fill fw-600" for="type_tp">TP</label>

                            <input type="radio" class="btn-check" name="type_seance" id="type_td" value="TD" autocomplete="off">
                            <label class="btn btn-outline-warning flex-fill fw-600 text-dark" for="type_td">TD</label>
                        </div>
                    </div>

                    <button type="submit" id="qaSubmitBtn" class="btn btn-primary w-100 mt-4 py-3 fw-bold shadow-lg" style="letter-spacing: 1px; border-radius: 8px;">
                        PLANIFIER LA SÉANCE
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Séance Modal -->
<div class="modal fade" id="editSeanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px; border: none; overflow: visible; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
            <div class="modal-header d-flex align-items-center justify-content-between px-4 py-3" 
                 style="background: linear-gradient(135deg, #349fba 0%, #1e5e6e 100%); border-top-left-radius: 12px; border-top-right-radius: 12px; border-bottom: 2px solid rgba(255, 255, 255, 0.1);">
                <h5 class="modal-title text-white fw-700 m-0" style="font-family: 'Clash Display', sans-serif; letter-spacing: 0.5px;">
                    <i class="bi bi-pencil-square me-2" style="opacity: 0.85;"></i>MODIFIER LA SÉANCE
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="editSeanceForm">
                    <input type="hidden" id="edit_id">
                    
                    <div class="mb-3">
                        <label class="form-label fw-600 text-muted small text-uppercase" style="letter-spacing: 1px;">Groupe</label>
                        <select name="groupe_id" id="edit_groupe" class="form-select form-select-lg shadow-sm" required>
                            @foreach($groupes as $g)
                                <option value="{{ $g->id }}" data-filiere="{{ $g->filiere_id }}">{{ $g->code }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-600 text-muted small text-uppercase" style="letter-spacing: 1px;">Module / Matière</label>
                        <select name="matiere" id="edit_matiere" class="form-select shadow-sm" required>
                            <option value="">— Sélectionner —</option>
                        </select>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-600 text-muted small text-uppercase" style="letter-spacing: 1px;">Formateur</label>
                            <select name="formateur_id" id="edit_formateur" class="form-select shadow-sm" required>
                                @foreach($formateurs as $f)
                                    <option value="{{ $f->id }}">{{ $f->prenom }} {{ $f->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600 text-muted small text-uppercase" style="letter-spacing: 1px;">Salle</label>
                            <select name="salle_id" id="edit_salle" class="form-select shadow-sm" required>
                                @foreach($salles as $s)
                                    <option value="{{ $s->id }}">{{ $s->code }} ({{ $s->type }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="form-label fw-600 text-muted small text-uppercase d-block mb-2" style="letter-spacing: 1px;">Type de séance</label>
                        <div class="d-flex gap-2">
                            <input type="radio" class="btn-check" name="type_seance" id="edit_type_cours" value="Cours" autocomplete="off">
                            <label class="btn btn-outline-primary flex-fill fw-600" for="edit_type_cours">COURS</label>

                            <input type="radio" class="btn-check" name="type_seance" id="edit_type_tp" value="TP" autocomplete="off">
                            <label class="btn btn-outline-success flex-fill fw-600" for="edit_type_tp">TP</label>

                            <input type="radio" class="btn-check" name="type_seance" id="edit_type_td" value="TD" autocomplete="off">
                            <label class="btn btn-outline-warning flex-fill fw-600 text-dark" for="edit_type_td">TD</label>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-5">
                        <button type="submit" id="editSubmitBtn" class="btn btn-primary flex-fill py-3 fw-bold shadow-lg" style="letter-spacing: 1px; border-radius: 8px;">
                            ENREGISTRER
                        </button>
                        <button type="button" id="editDeleteBtn" class="btn btn-outline-danger px-4 py-3 fw-bold" style="border-radius: 8px;" title="Supprimer">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Conflict Confirmation Modal -->
<div class="modal fade" id="conflictModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 25px 50px -12px rgba(220, 38, 38, 0.2);">
            <div class="modal-header bg-danger px-4 py-3" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                <h5 class="modal-title text-white fw-700 m-0" style="font-family: 'Clash Display', sans-serif;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>CONFLIT DÉTECTÉ
                </h5>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="text-muted mb-4">La planification demandée présente les conflits suivants :</p>
                <ul id="conflictList" class="list-unstyled text-danger fw-600 mb-4 text-start bg-danger bg-opacity-10 p-3 rounded-3" style="font-size: 0.9rem;">
                    <!-- Conflicts injected here -->
                </ul>
                <div class="d-flex mt-4">
                    <button type="button" id="cancelConflictBtn" class="btn btn-danger w-100 py-2 fw-600 shadow-sm" data-bs-dismiss="modal">COMPRIS</button>
                </div>
            </div>
        </div>
    </div>
</div>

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


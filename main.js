/* ═══════════════════════════════════════════
   ANIMALERIE — MAIN.JS
═══════════════════════════════════════════ */

// ── Alerte livraison gratuite ─────────────────
function checkLivraison() {
  const el   = document.querySelector('#livraison-msg');
  const stel = document.querySelector('#sous-total-val');
  if (!el || !stel) return;
  const st = parseFloat(stel.dataset.value || 0);
  if (st < 500 && st > 0) {
    const reste = (500 - st).toFixed(2);
    el.className = 'livraison-warn';
    el.innerHTML = '🚚 Encore <strong>' + reste + ' DH</strong> pour la livraison gratuite !';
  } else if (st >= 500) {
    el.className = 'livraison-free';
    el.innerHTML = '🎉 Livraison gratuite !';
  }
}

// ── Confirmation suppression ──────────────────
document.querySelectorAll('.btn-delete').forEach(btn => {
  btn.addEventListener('click', function(e) {
    if (!confirm('Confirmer la suppression ?')) e.preventDefault();
  });
});

// ── Preview image URL (admin) ─────────────────
const urlInput  = document.querySelector('#image_url');
const previewEl = document.querySelector('#img-preview');
if (urlInput && previewEl) {
  urlInput.addEventListener('input', function() {
    previewEl.src = this.value;
    previewEl.style.display = this.value ? 'block' : 'none';
  });
}
const urlEdit    = document.querySelector('#edit-image');
const previewEdit= document.querySelector('#edit-img-preview');
if (urlEdit && previewEdit) {
  urlEdit.addEventListener('input', function() {
    previewEdit.src = this.value;
    previewEdit.style.display = this.value ? 'block' : 'none';
  });
}

// ── Modal Admin ───────────────────────────────
function openModal(id)  { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

document.querySelectorAll('.modal-overlay').forEach(overlay => {
  overlay.addEventListener('click', function(e) {
    if (e.target === this) this.classList.remove('active');
  });
});

// ── Pré-remplir modal modifier ────────────────
document.querySelectorAll('.btn-edit').forEach(btn => {
  btn.addEventListener('click', function() {
    document.querySelector('#edit-id').value          = this.dataset.id;
    document.querySelector('#edit-nom').value         = this.dataset.nom;
    document.querySelector('#edit-description').value = this.dataset.description;
    document.querySelector('#edit-prix').value        = this.dataset.prix;
    document.querySelector('#edit-stock').value       = this.dataset.stock;
    document.querySelector('#edit-categorie').value   = this.dataset.categorie;
    document.querySelector('#edit-image').value       = this.dataset.image;
    const prev = document.querySelector('#edit-img-preview');
    if (prev && this.dataset.image) {
      prev.src = this.dataset.image;
      prev.style.display = 'block';
    }
    openModal('modal-edit');
  });
});

// ── Filtrer produits par catégorie ────────────
const filterBtns = document.querySelectorAll('.filter-btn');
filterBtns.forEach(btn => {
  btn.addEventListener('click', function() {
    filterBtns.forEach(b => b.classList.remove('active-filter'));
    this.classList.add('active-filter');
    const cat = this.dataset.cat;
    document.querySelectorAll('.product-card').forEach(card => {
      card.style.display = (cat === '0' || card.dataset.cat === cat) ? 'block' : 'none';
    });
  });
});

// Init
checkLivraison();
// ===== VALIDATION FORMULAIRE =====
function validateStudentForm(formId) {
  const form = document.getElementById(formId);
  if (!form) return;

  form.addEventListener('submit', function (e) {
    let valid = true;

    const nom    = document.getElementById('nom');
    const prenom = document.getElementById('prenom');

    // Reset
    [nom, prenom].forEach(el => {
      if (!el) return;
      el.classList.remove('error');
      const msg = el.parentElement.querySelector('.error-msg');
      if (msg) msg.classList.remove('show');
    });

    // Nom
    if (nom && nom.value.trim() === '') {
      nom.classList.add('error');
      const msg = nom.parentElement.querySelector('.error-msg');
      if (msg) msg.classList.add('show');
      valid = false;
    }

    // Prénom
    if (prenom && prenom.value.trim() === '') {
      prenom.classList.add('error');
      const msg = prenom.parentElement.querySelector('.error-msg');
      if (msg) msg.classList.add('show');
      valid = false;
    }

    if (!valid) e.preventDefault();
  });
}

// ===== CONFIRMATION SUPPRESSION =====
function confirmDelete(url, nom, prenom) {
  if (confirm(`Voulez-vous vraiment supprimer ${prenom} ${nom} ?`)) {
    window.location.href = url;
  }
}

// Init
document.addEventListener('DOMContentLoaded', function () {
  validateStudentForm('form-ajout');
  validateStudentForm('form-modif');
});

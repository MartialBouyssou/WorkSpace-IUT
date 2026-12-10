function initTheme() {
    const bouton = document.getElementById('theme-toggle');

    if (!bouton) return;

    bouton.addEventListener('click', () => {
        const actuel = document.documentElement.getAttribute('data-bs-theme');
        const suivant = actuel === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute('data-bs-theme', suivant);
        localStorage.setItem('theme', suivant);
    });
}

document.addEventListener('DOMContentLoaded', initTheme);


function initFiltres() {
    const capacite = document.getElementById('filtre-capacite');
    const budget = document.getElementById('filtre-budget');

    if (!capacite || !budget) return;

    const cartes = document.querySelectorAll('.espace-card');

    const appliquer = () => {
        document.getElementById('val-capacite').textContent = capacite.value;
        document.getElementById('val-budget').textContent = budget.value;
        let visibles = 0;

        cartes.forEach(carte => {
            const ok = parseInt(carte.dataset.capacite) >= parseInt(capacite.value)
                && parseFloat(carte.dataset.tarif) <= parseFloat(budget.value);
            carte.classList.toggle('d-none', !ok);

            if (ok) visibles++;
        });

        document.getElementById('aucun-espace').classList.toggle('d-none', visibles > 0);
    };

    capacite.addEventListener('input', appliquer);
    budget.addEventListener('input', appliquer);
}

document.addEventListener('DOMContentLoaded', initFiltres);


function calculerDevis() {
    const select = document.getElementById('espace_id');
    const tarif = parseFloat(select.options[select.selectedIndex].dataset.tarif || 0);
    const duree = parseInt(document.getElementById('duree').value);

    let total = tarif * duree;

    if (document.getElementById('opt-ecran').checked) total += 5;

    if (document.getElementById('opt-cafe').checked) total += 3 * duree;

    return total * 1.2;
}

function dateDuJour() {
    const d = new Date();
    const mois = String(d.getMonth() + 1).padStart(2, '0');
    const jour = String(d.getDate()).padStart(2, '0');

    return `${d.getFullYear()}-${mois}-${jour}`;
}

function initDevis() {
    const form = document.getElementById('form-reservation');

    if (!form) return;

    const affichage = document.getElementById('prix-total');

    const maj = () => {
        affichage.textContent = calculerDevis().toFixed(2).replace('.', ',') + ' € TTC';
    };

    ['espace_id', 'duree', 'opt-ecran', 'opt-cafe'].forEach(id => {
        document.getElementById(id).addEventListener('change', maj);
    });

    maj();

    form.addEventListener('submit', event => {
        const erreurs = [];

        if (!document.getElementById('espace_id').value) erreurs.push('Choisissez un espace.');

        const date = document.getElementById('date_reservation').value;

        if (!date) erreurs.push('Choisissez une date.');
        else if (date <= dateDuJour()) erreurs.push('La date doit être dans le futur.');

        const bloc = document.getElementById('erreurs-js');
        if (erreurs.length > 0) {
            event.preventDefault();
            bloc.innerHTML = '';

            erreurs.forEach(texte => {
                const p = document.createElement('div');
                p.textContent = texte;
                bloc.appendChild(p);
            });
            bloc.classList.remove('d-none');

        } else {
            bloc.classList.add('d-none');
        }
    });
}

document.addEventListener('DOMContentLoaded', initDevis);


function initDisponibilite() {
    const select = document.getElementById('espace_id');
    const date = document.getElementById('date_reservation');
    const info = document.getElementById('disponibilite');

    if (!select || !date || !info) return;

    const verifier = () => {
        if (!select.value || !date.value) {
            info.textContent = '';
            return;
        }

        fetch(`index.php?c=Reservation&a=check&espace_id=${select.value}&date=${date.value}`)
            .then(response => response.json())
            .then(data => {
                if (data.disponible === true) {
                    info.textContent = 'Disponible';
                    info.className = 'form-text text-success';

                } else if (data.disponible === false) {
                    info.textContent = 'Déjà réservé';
                    info.className = 'form-text text-danger';

                } else {
                    info.textContent = 'Date invalide';
                    info.className = 'form-text text-warning';

                }
            });
    };

    select.addEventListener('change', verifier);
    date.addEventListener('change', verifier);

    verifier();
}

document.addEventListener('DOMContentLoaded', initDisponibilite);


function initAnnulation() {
    const table = document.getElementById('table-reservations');

    if (!table) return;

    document.querySelectorAll('.btn-annuler').forEach(bouton => {
        bouton.addEventListener('click', () => {
            if (!confirm('Annuler cette réservation ?')) return;

            fetch('index.php?c=Reservation&a=annuler', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: bouton.dataset.id })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        bouton.closest('tr').remove();
                        if (table.querySelectorAll('tbody tr').length === 0) {
                            document.getElementById('aucune-reservation').classList.remove('d-none');

                        }
                    } else {
                        alert(data.erreur || 'Erreur');

                    }
                });
        });
    });
}

document.addEventListener('DOMContentLoaded', initAnnulation);


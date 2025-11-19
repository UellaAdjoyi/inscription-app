// script.js

const API_URL = 'http://localhost:8000/api.php';

// Éléments DOM
const form = document.getElementById('inscriptionForm');
const submitBtn = document.getElementById('submitBtn');
const errorMessages = document.getElementById('error-messages');
const successMessage = document.getElementById('success-message');
const loadUsersBtn = document.getElementById('loadUsersBtn');
const usersList = document.getElementById('usersList');

// Gestion de la soumission du formulaire
form.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    // Réinitialiser les messages
    hideMessages();
    
    // Récupérer les valeurs
    const formData = {
        nom: document.getElementById('nom').value.trim(),
        prenom: document.getElementById('prenom').value.trim(),
        email: document.getElementById('email').value.trim(),
        telephone: document.getElementById('telephone').value.trim(),
        date_naissance: document.getElementById('date_naissance').value,
        mot_de_passe: document.getElementById('mot_de_passe').value
    };
    
    const confirmPassword = document.getElementById('confirm_password').value;
    
    // Validation côté client
    if (formData.mot_de_passe !== confirmPassword) {
        showError(['Les mots de passe ne correspondent pas']);
        return;
    }
    
    // Désactiver le bouton
    submitBtn.disabled = true;
    submitBtn.textContent = 'Inscription en cours...';
    
    try {
        const response = await fetch(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (response.ok) {
            showSuccess('Inscription réussie ! Bienvenue ' + data.data.prenom + ' !');
            form.reset();
            // Recharger la liste des utilisateurs
            setTimeout(() => loadUsers(), 1000);
        } else {
            if (data.errors) {
                showError(data.errors);
            } else {
                showError([data.message || 'Erreur lors de l\'inscription']);
            }
        }
    } catch (error) {
        console.error('Erreur:', error);
        showError(['Erreur de connexion au serveur']);
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'S\'inscrire';
    }
});

// Charger les utilisateurs
loadUsersBtn.addEventListener('click', loadUsers);

async function loadUsers() {
    usersList.innerHTML = '<div class="loading"> Chargement...</div>';
    
    try {
        const response = await fetch(API_URL, {
            method: 'GET'
        });
        
        const data = await response.json();
        
        if (response.ok) {
            displayUsers(data.data);
        } else {
            usersList.innerHTML = '<p style="color: #c33;">Erreur lors du chargement des utilisateurs</p>';
        }
    } catch (error) {
        console.error('Erreur:', error);
        usersList.innerHTML = '<p style="color: #c33;">Erreur de connexion au serveur</p>';
    }
}

function displayUsers(users) {
    if (users.length === 0) {
        usersList.innerHTML = '<p>Aucun utilisateur inscrit pour le moment.</p>';
        return;
    }
    
    let html = `<p style="margin-bottom: 15px; color: #667eea; font-weight: 600;">
                    ${users.length} utilisateur(s) inscrit(s)
                </p>`;
    
    users.forEach(user => {
        const date = new Date(user.created_at).toLocaleDateString('fr-FR', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        
        html += `
            <div class="user-card">
                <h3>${user.prenom} ${user.nom}</h3>
                <p>📧 ${user.email}</p>
                ${user.telephone ? `<p>📱 ${user.telephone}</p>` : ''}
                ${user.date_naissance ? `<p>🎂 ${formatDate(user.date_naissance)}</p>` : ''}
                <p style="font-size: 0.8rem; color: #999; margin-top: 8px;">
                    Inscrit le ${date}
                </p>
            </div>
        `;
    });
    
    usersList.innerHTML = html;
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

function showError(errors) {
    errorMessages.innerHTML = '<ul>' + errors.map(err => `<li>${err}</li>`).join('') + '</ul>';
    errorMessages.classList.add('show');
    successMessage.classList.remove('show');
}

function showSuccess(message) {
    successMessage.textContent = '✅ ' + message;
    successMessage.classList.add('show');
    errorMessages.classList.remove('show');
}

function hideMessages() {
    errorMessages.classList.remove('show');
    successMessage.classList.remove('show');
}

// Validation en temps réel du téléphone
document.getElementById('telephone').addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '');
});

// Charger les utilisateurs au chargement de la page
window.addEventListener('load', () => {
    console.log('✨ Application chargée avec succès !');
});
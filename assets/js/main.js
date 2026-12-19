// ============================================
// JS: ajout/retrait dynamique de tailles et couleurs
// dans les formulaires admin
// ============================================

function ajouterLigne(idContainer, nomChamp) {
    const container = document.getElementById(idContainer);
    const ligne = document.createElement('div');
    ligne.className = 'ligne-dynamique';
    ligne.innerHTML = `
        <input type="text" name="${nomChamp}">
        <button type="button" class="bouton-retirer" onclick="retirerLigne(this)">×</button>
    `;
    container.appendChild(ligne);
}

function retirerLigne(bouton) {
    const container = bouton.closest('.liste-dynamique');
    if (container.children.length > 1) {
        bouton.closest('.ligne-dynamique').remove();
    } else {
        bouton.previousElementSibling.value = '';
    }
}

// ============================================
// Compression automatique de l'image côté navigateur
// avant l'envoi — évite d'envoyer des photos de 5-8 Mo
// prises directement avec l'appareil photo du téléphone.
// ============================================
function compresserImage(fichier, maxLargeur = 1600, qualite = 0.8) {
    return new Promise((resolve) => {
        // Si ce n'est pas une image (ou format non supporté par canvas), on garde l'original
        if (!fichier.type.startsWith('image/') || fichier.type === 'image/gif') {
            resolve(fichier);
            return;
        }

        const image = new Image();
        const lecteur = new FileReader();

        lecteur.onload = (e) => { image.src = e.target.result; };
        image.onload = () => {
            let { width, height } = image;
            if (width > maxLargeur) {
                height = Math.round(height * (maxLargeur / width));
                width = maxLargeur;
            }

            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;
            canvas.getContext('2d').drawImage(image, 0, 0, width, height);

            canvas.toBlob((blob) => {
                if (!blob || blob.size >= fichier.size) {
                    // La compression n'a rien apporté: on garde l'original
                    resolve(fichier);
                    return;
                }
                const nomFinal = fichier.name.replace(/\.(png|jpe?g|webp|heic|heif)$/i, '') + '.jpg';
                resolve(new File([blob], nomFinal, { type: 'image/jpeg' }));
            }, 'image/jpeg', qualite);
        };
        image.onerror = () => resolve(fichier);
        lecteur.onerror = () => resolve(fichier);
        lecteur.readAsDataURL(fichier);
    });
}

// Branche la compression sur tout input[type=file] du formulaire admin,
// et affiche un état "en cours" sur le bouton pendant l'envoi.
document.addEventListener('DOMContentLoaded', () => {
    const formulaire = document.querySelector('.formulaire-admin');
    if (!formulaire) return;

    const inputImage = formulaire.querySelector('input[type="file"][name="image"]');
    const boutonSubmit = formulaire.querySelector('button[type="submit"]');

    if (inputImage) {
        inputImage.addEventListener('change', async () => {
            if (!inputImage.files.length) return;
            const original = inputImage.files[0];

            const indicateur = document.createElement('span');
            indicateur.className = 'compression-statut';
            indicateur.textContent = 'Optimisation de l\'image…';
            inputImage.insertAdjacentElement('afterend', indicateur);

            const compressee = await compresserImage(original);

            const dt = new DataTransfer();
            dt.items.add(compressee);
            inputImage.files = dt.files;

            const avant = (original.size / 1024 / 1024).toFixed(1);
            const apres = (compressee.size / 1024 / 1024).toFixed(1);
            indicateur.textContent = `Image optimisée: ${avant} Mo → ${apres} Mo`;
        });
    }

    formulaire.addEventListener('submit', () => {
        if (boutonSubmit) {
            boutonSubmit.disabled = true;
            boutonSubmit.dataset.texteOriginal = boutonSubmit.textContent;
            boutonSubmit.textContent = 'Enregistrement en cours…';
        }
    });
});

// ============================================
// Retirer le "skeleton" de chargement des images
// dès qu'elles sont réellement affichées
// ============================================
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.carte-image img').forEach((img) => {
        const marquerChargee = () => {
            const conteneur = img.closest('.carte-image');
            if (conteneur) conteneur.classList.add('image-chargee');
        };

        if (img.complete) {
            marquerChargee();
        } else {
            img.addEventListener('load', marquerChargee);
            img.addEventListener('error', marquerChargee);
        }
    });
});

// ============================================
// Galerie produit : changer l'image principale
// en cliquant sur une miniature
// ============================================
document.addEventListener('DOMContentLoaded', () => {
    const imagePrincipale = document.getElementById('image-principale');
    const miniatures = document.querySelectorAll('.miniature-galerie');
    if (!imagePrincipale || !miniatures.length) return;

    miniatures.forEach((bouton) => {
        bouton.addEventListener('click', () => {
            const nouvelleImage = bouton.dataset.image;
            if (!nouvelleImage) return;

            imagePrincipale.src = nouvelleImage;
            imagePrincipale.alt = bouton.dataset.alt || imagePrincipale.alt;

            miniatures.forEach((b) => b.classList.remove('active'));
            bouton.classList.add('active');
        });
    });
});
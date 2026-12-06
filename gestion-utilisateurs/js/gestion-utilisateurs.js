const $ = id => document.getElementById(id);

let personnes = [];
let modification = null;

// Ouvrir le formulaire
function ouvrirForm(id = null) {
    $("formulaire").reset();
    modification = id;

    if (id !== null) {
        const p = personnes.find(p => p.id === id);
        if (!p) return;

        $("nom").value = p.nom;
        $("prenom").value = p.prenom;
        $("telephone").value = p.telephone;
        $("role").value = p.role;
        $("departement").value = p.departement;
        $("accepte_plusieurs").checked = p.accepte_plusieurs !== false;
    }
    majOptionPlusieurs();

    $("titreForm").textContent = id === null
        ? "Ajouter un utilisateur"
        : "Modifier un utilisateur";

    $("modal").style.display = "flex";
}

// La case « plusieurs filleuls » n'a de sens que pour un parrain
function majOptionPlusieurs() {
    $("bloc-plusieurs").style.display = $("role").value !== "filleul" ? "flex" : "none";
}

// Fermer le formulaire
function fermerForm() {
    $("modal").style.display = "none";
}

const formulaire = $("formulaire");

async function requete(action, donnees) {
    const options = donnees ? { method: "POST", body: donnees } : {};
    if (donnees) donnees.set("csrf", formulaire.dataset.csrf);
    const reponse = await fetch("php/api.php?action=" + action, options);
    const resultat = await reponse.json();
    if (!reponse.ok) throw new Error(resultat.erreur);
    return resultat;
}

async function charger() {
    const { participants } = await requete("lister");
    personnes = participants.map(p => ({
        ...p, id: p.telephone, departement: p.sous_departement,
        accepte_plusieurs: Number(p.accepte_plusieurs) === 1
    }));
    afficher();
}

formulaire.addEventListener("submit", async (event) => {
    event.preventDefault();
    const bouton = formulaire.querySelector('[type="submit"]');
    bouton.disabled = true;
    const donnees = new FormData();
    for (const champ of ["nom", "prenom", "telephone", "role", "departement"]) {
        donnees.set(champ, $(champ).value.trim());
    }
    donnees.set("accepte_plusieurs", $("accepte_plusieurs").checked ? "1" : "0");
    donnees.set("ancien_telephone", modification ?? "");
    const photo = $("photo").files[0];
    if (photo) donnees.set("photo", photo);

    try {
        const resultat = await requete(modification === null ? "ajouter" : "modifier", donnees);
        fermerForm();
        if (resultat.mot_de_passe_temporaire) {
            alert("Mot de passe temporaire à communiquer : " + resultat.mot_de_passe_temporaire);
        }
        await charger();
    } catch (erreur) {
        alert(erreur.message);
    } finally {
        bouton.disabled = false;
    }
});

async function supprimer(id) {
    if (!confirm("Supprimer ce participant ?")) return;
    const donnees = new FormData();
    donnees.set("ancien_telephone", id);
    try {
        await requete("supprimer", donnees);
        await charger();
    } catch (erreur) {
        alert(erreur.message);
    }
}

// Afficher les utilisateurs
function afficher() {
    const categories = {
        "Parrain-INF": "pINF",
        "Filleul-INF": "fINF",
        "Parrain-TR": "pTR",
        "Filleul-TR": "fTR"
    };

    Object.values(categories).forEach(id => {
        $(id).replaceChildren();
    });

    const recherche = $("recherche").value.toLowerCase().trim();

    personnes.forEach(p => {
        const categorie = categories[(p.role === "filleul" ? "Filleul" : "Parrain") + "-" + p.departement];
        if (!categorie) return;

        const texte = `${p.nom} ${p.prenom} ${p.telephone}`.toLowerCase();
        if (!texte.includes(recherche)) return;

        const bloc = document.createElement("div");
        bloc.className = "personne";

        const nom = document.createElement("strong");
        nom.textContent = `${p.prenom} ${p.nom}`;

        const tel = document.createElement("p");
        tel.textContent = "Téléphone : " + p.telephone;

        const modifier = document.createElement("button");
        modifier.textContent = "Modifier";
        modifier.onclick = () => ouvrirForm(p.id);

        const supprimerBtn = document.createElement("button");
        supprimerBtn.textContent = "Supprimer";
        supprimerBtn.className = "supprimer";
        supprimerBtn.onclick = () => supprimer(p.id);

        const photo = document.createElement("img");
        photo.src = "/" + (p.photo || "uploads/defaut.svg");
        photo.alt = "";
        photo.width = 40;
        photo.height = 40;
        bloc.append(photo, nom, tel);
        if (p.role !== "filleul") {
            const plusieurs = document.createElement("p");
            plusieurs.textContent = p.accepte_plusieurs === false ? "Un seul filleul maximum" : "Peut recevoir plusieurs filleuls";
            bloc.append(plusieurs);
        }
        bloc.append(modifier, supprimerBtn);
        $(categorie).appendChild(bloc);
    });

    $("total").textContent = personnes.length;
    $("parrains").textContent =
        personnes.filter(p => p.role !== "filleul").length;
    $("filleuls").textContent =
        personnes.filter(p => p.role === "filleul").length;
}

// Recherche en direct
$("recherche").addEventListener("input", afficher);

// Fermer en cliquant sur le fond
$("modal").addEventListener("click", e => {
    if (e.target === $("modal")) fermerForm();
});

charger().catch(erreur => alert(erreur.message));


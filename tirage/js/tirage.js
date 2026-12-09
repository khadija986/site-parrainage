const obtenir = id => document.getElementById(id);
const suivant = obtenir("btn-suivant");
const pause = obtenir("btn-pause");
const rejouer = obtenir("btn-rejouer");
const projection = obtenir("ouvrir-projection");
const auto = obtenir("btn-auto");
const parametres = obtenir("parametres-tirage");
const delaiRevelation = obtenir("delai-revelation");
const delaiPaires = obtenir("delai-paires");
const lancement = obtenir("lancement-tirage");
const erreurLancement = obtenir("erreur-lancement");
const choixSon = obtenir("fichier-son");
const ecouterSon = obtenir("ecouter-son");
const etatSon = obtenir("etat-son");
const reset = obtenir("btn-reset");
const choixReset = obtenir("option-reset");
const dialogue = obtenir("confirmation-reset");
const formulaire = obtenir("form-reset");
const message = obtenir("etat-tirage");
const erreurReset = obtenir("erreur-reset");
const dernierNom = obtenir("apercu-tirage");
let etat, occupe = false, minuterie = 0, reglagesModifies = false, autoEnErreur = false;
let actionLancement, fenetreProjection, contexteAudio, sonPersonnalise, extraitEnCours, suspenseEnCours;
let chargementSon = false;
const cleProjection = sessionStorage.getItem("cle-projection-locale")
  || Array.from(crypto.getRandomValues(new Uint8Array(16)), octet => octet.toString(16).padStart(2, "0")).join("");
sessionStorage.setItem("cle-projection-locale", cleProjection);
const canalProjection = new BroadcastChannel("parrainage-projection-" + cleProjection);
const urlProjection = "projection.html#local-" + cleProjection;
canalProjection.addEventListener("message", ({ data }) => {
  if (data === "etat" && etat?.scene) canalProjection.postMessage(etat.scene);
});

function contexteDuSon() {
  return contexteAudio ??= new AudioContext();
}

function arreterExtrait() {
  const extrait = extraitEnCours;
  extraitEnCours = null;
  extrait?.stop();
}

function jouerSon(enBoucle = false) {
  const audio = contexteDuSon();
  if (!sonPersonnalise || audio.state !== "running") return;
  arreterExtrait();
  const extrait = audio.createBufferSource();
  extrait.buffer = sonPersonnalise;
  extrait.loop = enBoucle;
  extrait.connect(audio.destination);
  extrait.onended = () => {
    if (extraitEnCours === extrait) extraitEnCours = null;
    extrait.disconnect();
  };
  extraitEnCours = extrait;
  extrait.start();
}

function synchroniserSuspense(scene) {
  const suspense = scene.phase === "filleul" && !scene.pause;
  if (suspense === suspenseEnCours) return;
  suspenseEnCours = suspense;
  if (suspense && sonPersonnalise) jouerSon(true);
  else arreterExtrait();
}

choixSon.addEventListener("change", async () => {
  const fichier = choixSon.files[0];
  arreterExtrait();
  sonPersonnalise = null;
  chargementSon = false;
  ecouterSon.disabled = true;
  etatSon.textContent = "Aucun son sélectionné.";
  if (!fichier) return;
  if (!/\.(mp3|wav|ogg)$/i.test(fichier.name) || fichier.size > 10 * 1024 * 1024) {
    choixSon.value = "";
    etatSon.textContent = "Choisis un MP3, WAV ou OGG de 10 Mo maximum.";
    return;
  }
  chargementSon = true;
  etatSon.textContent = "Chargement du son…";
  try {
    const extrait = await contexteDuSon().decodeAudioData(await fichier.arrayBuffer());
    if (choixSon.files[0] !== fichier) return;
    sonPersonnalise = extrait;
    ecouterSon.disabled = false;
    etatSon.textContent = fichier.name;
  } catch {
    if (choixSon.files[0] !== fichier) return;
    choixSon.value = "";
    chargementSon = false;
    etatSon.textContent = "Ce fichier audio ne peut pas être lu.";
  } finally {
    if (choixSon.files[0] === fichier) chargementSon = false;
  }
});

ecouterSon.addEventListener("click", async () => {
  if (chargementSon || !sonPersonnalise) return;
  try {
    await contexteDuSon().resume();
    jouerSon(Boolean(suspenseEnCours));
  } catch {
    etatSon.textContent = "Le navigateur ne peut pas lire le son.";
  }
});

async function requete(action, donnees) {
  const options = donnees ? {
    method: "POST",
    body: new URLSearchParams({ ...donnees, version: etat.scene.version, csrf: suivant.dataset.csrf }),
  } : {};
  const reponse = await fetch("php/api.php?action=" + action, options);
  const resultat = await reponse.json();
  if (!reponse.ok) {
    const erreur = new Error(resultat.erreur);
    erreur.statut = reponse.status;
    throw erreur;
  }
  return resultat;
}

function afficher() {
  const scene = etat?.scene;
  if (!scene) return;
  const complet = scene.total > 0 && scene.revelees === scene.total;
  const bloque = Object.values(etat.options).some(bilan => bilan.manquantes > 0);
  const automatique = etat.parametres.automatique;
  if (!reglagesModifies) {
    delaiRevelation.value = etat.parametres.delai_revelation;
    delaiPaires.value = etat.parametres.delai_paires;
  }
  obtenir("reglages-tirage").disabled = occupe || automatique;
  auto.textContent = automatique ? "Arrêter le mode automatique" : "Lancer le tirage automatique";
  auto.disabled = occupe || (!automatique && (scene.phase === "fin" || !scene.total || (!complet && bloque)));
  suivant.textContent = scene.phase === "filleul" ? "Révéler le parrainage"
    : complet ? "Clore la cérémonie" : "Présenter le filleul";
  suivant.disabled = occupe || automatique || scene.pause || scene.phase === "fin" ||
    (scene.phase !== "filleul" && !complet && (bloque || !scene.total));
  pause.textContent = scene.pause ? "Reprendre" : "Pause";
  pause.disabled = occupe || scene.phase === "fin";
  rejouer.disabled = occupe || automatique || scene.phase !== "association";
  projection.disabled = occupe;
  reset.disabled = occupe || etat.options[choixReset.value].associes === 0;
  obtenir("nb-tires").textContent = scene.revelees;
  obtenir("nb-total").textContent = scene.total;
  obtenir("barre").style.width = (scene.total ? 100 * scene.revelees / scene.total : 0) + "%";
  obtenir("lien-resultats").hidden = !complet;
  dernierNom.textContent = [scene.filleul, scene.parrain].filter(Boolean)
    .map(personne => personne.prenom + " " + personne.nom).join("  →  ");
  const cartes = Object.entries(etat.options).map(([option, bilan]) => {
    const carte = document.createElement("article");
    const titre = document.createElement("h3");
    titre.textContent = option;
    carte.append(titre);
    const lignes = [
      bilan.revelees + " / " + bilan.filleuls + " révélées · " + bilan.associes + " enregistrées",
      bilan.parrains + " parrains ou marraines · " + bilan.portraits_manquants + " portraits à vérifier",
      bilan.manquantes ? "Capacité insuffisante : " + bilan.manquantes + " place(s) manquante(s)." : "Capacité suffisante",
    ];
    for (const texte of lignes) {
      const ligne = document.createElement("p");
      ligne.textContent = texte;
      carte.append(ligne);
    }
    return carte;
  });
  obtenir("bilan-options").replaceChildren(...cartes);
}

async function executer(operation, cible = message) {
  if (occupe) return;
  occupe = true;
  clearTimeout(minuterie);
  afficher();
  try {
    cible.textContent = "";
    await operation();
  } catch (erreur) {
    if (erreur.statut === 409) {
      try {
        etat = await requete("etat");
      } catch { /* Garder le dernier état connu. */ }
    }
    cible.textContent = erreur.message;
  } finally {
    if (etat?.scene) {
      synchroniserSuspense(etat.scene);
      canalProjection.postMessage(etat.scene);
    }
    occupe = false;
    afficher();
    programmer();
  }
}

function programmer() {
  clearTimeout(minuterie);
  if (!etat?.parametres.automatique || etat.scene.pause || dialogue.open || lancement.open || autoEnErreur) return;
  minuterie = setTimeout(() => executer(async () => {
    try {
      const prochain = await requete("etape_auto", {});
      etat = prochain;
      if (!etat.parametres.automatique && etat.scene.phase !== "fin") {
        message.textContent = "Tirage automatique arrêté. Vérifie les capacités.";
      }
    } catch (erreur) {
      if (erreur.statut !== 409) autoEnErreur = true;
      throw erreur;
    }
  }), Math.max(30, etat.parametres.attente_ms));
}

function avancer() {
  if (suivant.disabled) return;
  const scene = etat.scene;
  const action = scene.phase === "filleul" ? "reveler"
    : scene.revelees === scene.total ? "terminer" : "suivant";
  if (action === "suivant" && scene.phase === "attente") {
    preparerLancement(action);
    return;
  }
  executer(async () => { etat = await requete(action, {}); });
}

suivant.addEventListener("click", avancer);
pause.addEventListener("click", () => executer(async () => {
  etat = await requete("pause", {});
  autoEnErreur = false;
}));
rejouer.addEventListener("click", () => executer(async () => { etat = await requete("rejouer", {}); }));
parametres.addEventListener("input", evenement => {
  if (evenement.target !== choixSon) reglagesModifies = true;
});
async function enregistrerParametres() {
  etat = await requete("parametrer", {
    delai_revelation: delaiRevelation.value,
    delai_paires: delaiPaires.value,
  });
  reglagesModifies = false;
}
parametres.addEventListener("submit", evenement => {
  evenement.preventDefault();
  executer(async () => {
    await enregistrerParametres();
    message.textContent = "Paramètres enregistrés.";
  });
});
auto.addEventListener("click", () => {
  if (!etat.parametres.automatique) {
    preparerLancement("lancer_auto");
    return;
  }
  executer(async () => {
    etat = await requete("arreter_auto", {});
    autoEnErreur = false;
  });
});

function preparerLancement(action) {
  if (!parametres.reportValidity()) return;
  if (chargementSon) {
    message.textContent = "Attends la fin du chargement du son.";
    return;
  }
  actionLancement = action;
  erreurLancement.textContent = "";
  const mode = action === "lancer_auto" ? "Tirage automatique" : "Tirage manuel";
  const son = sonPersonnalise ? choixSon.files[0].name : "Sans son de suspense";
  obtenir("resume-lancement").textContent = mode + " · " + son;
  lancement.showModal();
}

function ouvrirProjection() {
  if (!fenetreProjection || fenetreProjection.closed) {
    fenetreProjection = window.open(urlProjection, "_blank");
    if (fenetreProjection) fenetreProjection.opener = null;
  } else {
    fenetreProjection.focus();
  }
  return Boolean(fenetreProjection);
}

function confirmerLancement(avecProjection) {
  if (occupe) return;
  const nouvelleFenetre = avecProjection && (!fenetreProjection || fenetreProjection.closed);
  if (avecProjection && !ouvrirProjection()) {
    erreurLancement.textContent = "La fenêtre de projection a été bloquée. Autorise les fenêtres pour ce site ou lance sans projection.";
    return;
  }
  arreterExtrait();
  if (sonPersonnalise) {
    try {
      contexteDuSon().resume().then(() => {
        if (suspenseEnCours && !extraitEnCours) jouerSon(true);
      }).catch(() => {
        etatSon.textContent = "Le navigateur n’a pas activé le son. Essaie le bouton Écouter le son.";
      });
    } catch {
      etatSon.textContent = "Le son est indisponible dans ce navigateur.";
    }
  }
  executer(async () => {
    try {
      if (reglagesModifies) await enregistrerParametres();
      etat = await requete(actionLancement, {});
      autoEnErreur = false;
      lancement.close();
    } catch (erreur) {
      if (nouvelleFenetre) fenetreProjection.close();
      throw erreur;
    }
  }, erreurLancement);
}

obtenir("lancer-avec-projection").addEventListener("click", () => confirmerLancement(true));
obtenir("lancer-sans-projection").addEventListener("click", () => confirmerLancement(false));
obtenir("annuler-lancement").addEventListener("click", () => { if (!occupe) lancement.close(); });
lancement.addEventListener("cancel", evenement => { if (occupe) evenement.preventDefault(); });
document.addEventListener("keydown", evenement => {
  if (evenement.code !== "Space" || evenement.repeat || dialogue.open || lancement.open ||
      evenement.target.closest("button, input, select, textarea, a, summary")) return;
  evenement.preventDefault();
  avancer();
});

projection.addEventListener("click", () => {
  message.textContent = ouvrirProjection() ? "" : "Autorise les fenêtres pour ce site pour ouvrir la projection.";
});

choixReset.addEventListener("change", afficher);
reset.addEventListener("click", () => {
  obtenir("manche-reset").textContent = choixReset.value;
  dialogue.showModal();
  programmer();
});
const valider = obtenir("valider-reset");
const annuler = obtenir("annuler-reset");
annuler.addEventListener("click", () => dialogue.close());
dialogue.addEventListener("cancel", evenement => {
  if (valider.disabled) evenement.preventDefault();
});
dialogue.addEventListener("close", () => {
  formulaire.reset();
  erreurReset.textContent = "";
  programmer();
});
formulaire.addEventListener("submit", evenement => {
  evenement.preventDefault();
  if (occupe) return;
  const champ = obtenir("mot-de-passe-reset");
  const motDePasse = champ.value;
  champ.value = "";
  valider.disabled = annuler.disabled = true;
  executer(async () => {
    try {
      etat = await requete("reinitialiser", { option: choixReset.value, confirmation: "OUI", mot_de_passe: motDePasse });
      dialogue.close();
      message.textContent = "L’option a été réinitialisée.";
    } finally {
      valider.disabled = annuler.disabled = false;
      if (dialogue.open) champ.focus();
    }
  }, erreurReset);
});

executer(async () => { etat = await requete("etat"); });
setInterval(() => {
  if (occupe || dialogue.open || lancement.open || (etat?.parametres.automatique && !etat.scene.pause && !autoEnErreur)) return;
  executer(async () => { etat = await requete("etat"); });
}, 5000);

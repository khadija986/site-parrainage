const formulaire = document.getElementById("demande");
const champTelephone = document.getElementById("telephone");

function messageWhatsApp(telephone) {
  return "Bonjour, j'ai oublié mon mot de passe du site de parrainage. Mon numéro : " + telephone.trim() + ". Peux-tu me donner un mot de passe temporaire ?";
}

formulaire.addEventListener("input", function () { afficherMessage(""); });

formulaire.addEventListener("submit", async function (evenement) {
  evenement.preventDefault();
  const telephone = champTelephone.value;
  if (!telephoneValide(telephone)) {
    afficherMessage("Numéro invalide. Exemple : 77 123 45 67");
    return;
  }
  // Ouverture immédiate (sur le clic) pour ne pas être bloquée par le navigateur
  const bouton = formulaire.querySelector('[type="submit"]');
  bouton.disabled = true;
  const numeroAdmin = CONFIG.NUMERO_ADMIN_WHATSAPP;
  if (numeroAdmin) {
    const lien = "https://wa.me/" + numeroAdmin + "?text=" + encodeURIComponent(messageWhatsApp(telephone));
    window.open(lien, "_blank", "noopener");
  }
  try {
    const donnees = new FormData();
    donnees.set("telephone", nettoyerTelephone(telephone));
    const reponse = await fetch(CONFIG.DEMANDE_MDP_ENDPOINT, { method: "POST", body: donnees, keepalive: true });
    if (!reponse.ok || !(await reponse.json()).ok) throw new Error();
    afficherMessage("Si ton numéro est inscrit, ta demande a été transmise à l’administrateur.", true);
  } catch {
    afficherMessage("La demande n’a pas pu être transmise. Réessaie.");
  } finally {
    bouton.disabled = false;
  }
});

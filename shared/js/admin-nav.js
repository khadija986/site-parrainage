// Navigation escamotable sur les petits écrans.
const boutonMenu = document.getElementById("burger");
const barreAdmin = document.getElementById("sidebar");
const fermerMenu = document.getElementById("fermer-menu");
const petitEcranAdmin = matchMedia("(max-width: 900px)");

function basculerMenu(ouvert, rendreFocus = true) {
  document.body.classList.toggle("menu-ouvert", ouvert);
  boutonMenu.setAttribute("aria-expanded", String(ouvert));
  document.querySelector(".zone").inert = ouvert;
  document.querySelector(".aller-contenu").inert = ouvert;
  if (ouvert) fermerMenu.focus();
  else if (rendreFocus && petitEcranAdmin.matches) boutonMenu.focus();
}

boutonMenu.addEventListener("click", () => basculerMenu(true));
fermerMenu.addEventListener("click", () => basculerMenu(false));
document.getElementById("fond-menu").addEventListener("click", () => basculerMenu(false));
petitEcranAdmin.addEventListener("change", () => basculerMenu(false, false));
document.addEventListener("keydown", evenement => {
  if (!document.body.classList.contains("menu-ouvert")) return;
  if (evenement.key === "Escape") {
    evenement.preventDefault();
    basculerMenu(false);
  } else if (evenement.key === "Tab") {
    const dernier = barreAdmin.querySelector(".sortie");
    if (evenement.shiftKey && document.activeElement === fermerMenu) {
      evenement.preventDefault();
      dernier.focus();
    } else if (!evenement.shiftKey && document.activeElement === dernier) {
      evenement.preventDefault();
      fermerMenu.focus();
    }
  }
});

// ==========================================================
// Fichier : app.js
// Auteur : Rémi Basghini
// Projet : OneSeat - Plateforme numérique de théâtre en ligne
// Description : Script principal (menu hamburger + recherche dynamique).
// ==========================================================

console.log("✅ app.js chargé !");

// === Menu hamburger ===
document.addEventListener("DOMContentLoaded", function () {
  const toggle = document.querySelector(".menu-toggle");
  const nav = document.querySelector(".main-nav");
  if (!toggle || !nav) return;

  toggle.addEventListener("click", function () {
    nav.classList.toggle("open");
  });
});

// === Recherche dynamique ===
window.addEventListener("load", function () {
  // Fonction générique de filtrage
  function setupSearch(inputId, cardClass, noResultText) {
    const searchInput = document.getElementById(inputId);
    if (!searchInput) return;

    const cards = Array.from(document.getElementsByClassName(cardClass));
    const noResult = document.createElement("p");
    noResult.textContent = noResultText;
    noResult.id = inputId + "_noResult";
    noResult.style.textAlign = "center";
    noResult.style.color = "#c5a14e";
    noResult.style.display = "none";
    searchInput.parentElement.insertAdjacentElement("afterend", noResult);

    // Écoute des saisies utilisateur
    searchInput.addEventListener("input", function () {
      const query = this.value.toLowerCase().trim();
      let visibleCount = 0;

      cards.forEach((card) => {
        const titleEl = card.querySelector("h2, h3");
        if (!titleEl) return;

        const match = titleEl.textContent.toLowerCase().includes(query);

        if (match) {
          card.classList.remove("hidden");
          visibleCount++;
        } else {
          setTimeout(() => card.classList.add("hidden"), 0);
        }
      });

      noResult.style.display = visibleCount === 0 ? "block" : "none";
    });
  }

  // Activation sur les pages concernées
  setupSearch("searchInput", "video-card", "Aucune captation trouvée.");
  setupSearch("searchInterviews", "video-card", "Aucune interview trouvée.");
  setupSearch("searchContent", "video-card", "Aucun contenu exclusif trouvé.");
});

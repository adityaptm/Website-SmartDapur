const searchBar = document.getElementById("searchBar");
const productCards = document.querySelectorAll(".product-card");

searchBar.addEventListener("keyup", function () {
  const keyword = searchBar.value.toLowerCase();

  productCards.forEach((card) => {
    const productName = card.getAttribute("data-name").toLowerCase();

    if (productName.includes(keyword)) {
      card.style.display = "block";
    } else {
      card.style.display = "none";
    }
  });
});
document.addEventListener("DOMContentLoaded", () => {
  const commentForm = document.getElementById("commentForm");
  const komentar = document.getElementById("komentar");
  const resepId = new URLSearchParams(window.location.search).get("id");

  // Kirim komentar
  if (commentForm) {
    commentForm.addEventListener("submit", (e) => {
      e.preventDefault();
      fetch("submit_comment.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `resep_id=${resepId}&komentar=${encodeURIComponent(
          komentar.value
        )}`,
      }).then(() => location.reload());
    });
  }

  // Rating
  document.querySelectorAll(".rating-star").forEach((star) => {
    star.addEventListener("click", () => {
      const nilai = star.dataset.value;
      fetch("update_rating.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `resep_id=${resepId}&nilai=${nilai}`,
      });
      alert("Rating berhasil dikirim!");
    });
  });

  // Favorit
  const favBtn = document.querySelector(".favorite-btn");
  if (favBtn) {
    favBtn.addEventListener("click", () => {
      fetch("update_favorit.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `resep_id=${resepId}`,
      })
        .then((res) => res.text())
        .then((status) => {
          favBtn.classList.toggle("bi-heart");
          favBtn.classList.toggle("bi-heart-fill");
          favBtn.classList.toggle("text-danger");
        });
    });
  }
});

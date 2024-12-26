export function searchToggle() {
    const searchToggle = document.querySelector(".js-search-toggle");
    const searchClose = document.querySelector(".js-search-close");
    const searchContainer = document.querySelector(".search-container");
    const searchModal = document.querySelector(".search-modal");

    searchToggle.addEventListener("click", (e) => {
        searchContainer.classList.toggle("show");
        e.preventDefault();
    });

    searchClose.addEventListener("click", (e) => {
        searchContainer.classList.remove("show");
        e.preventDefault();
    });

    document.addEventListener("keyup", (e) => {
        if (e.key == "Escape") {
            searchContainer.classList.remove("show");
        }
    });

    document.addEventListener("click", (e) => {
        if (e.target.closest(".search-modal") || e.target.closest(".js-search-toggle")) return;
        searchContainer.classList.remove("show");
    });
}
import Swiper from "https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.mjs";

export function heroCarousel() {
    const swiper = new Swiper(".hero-swiper", {
        // Optional parameters
        direction: "horizontal",
        loop: true,
        autoplay: {
            delay: 10000,
        },

        // If we need pagination
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
            renderBullet: function (index, className) {
                // Use custom class for pagination thumbnails
                const slide = document.querySelectorAll(".swiper-slide")[index];
                const thumbnailSrc = slide.getAttribute("data-thumbnail"); // Get the image source from the slide

                return `
                    <div class="swiper-pagination-thumb ${className}">
                        <div class="swiper-pagination-thumb__wrapper">
                            <img src="${thumbnailSrc}" alt="" />
                        </div>
                    </div>`;
            },
        },
    });
}

export function adjustPaginationBottom() {
    function adjustBottom() {
        const copy = document.querySelector(".hero__copy-wrapper");
        const pagination = document.querySelector(".swiper-pagination");

        if (copy && pagination) {
            const copyHeight = copy.offsetHeight + 8;
            pagination.style.setProperty("--swiper-pagination-bottom", `${copyHeight / 2}px`);
        }
    }

    // Adjust padding on page load and on window resize
    window.addEventListener("load", adjustBottom);
    window.addEventListener("resize", adjustBottom);
}

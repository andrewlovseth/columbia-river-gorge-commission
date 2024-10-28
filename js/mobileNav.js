export function setupMobileNav() {
    document.addEventListener("DOMContentLoaded", function () {
        const navTrigger = document.querySelector(".js-nav-trigger");
        const mobileNav = document.getElementById("mobile-nav");
        const overlay = document.createElement("div");
        const hamburger = document.querySelector(".hamburger");
        const body = document.body;

        // Create overlay element
        overlay.classList.add("overlay");
        document.body.appendChild(overlay);

        // Function to open the nav
        function openNav() {
            mobileNav.classList.add("is-open");
            overlay.classList.add("is-visible");
            hamburger.classList.add("nav-open"); // Add nav-open class to hamburger
            body.classList.add("mobile-nav-open");
        }

        // Function to close the nav
        function closeNav() {
            mobileNav.classList.remove("is-open");
            overlay.classList.remove("is-visible");
            hamburger.classList.remove("nav-open"); // Remove nav-open class from hamburger
            body.classList.remove("mobile-nav-open");
        }

        // Toggle nav on hamburger click
        navTrigger.addEventListener("click", function (e) {
            e.preventDefault();
            if (mobileNav.classList.contains("is-open")) {
                closeNav();
            } else {
                openNav();
            }
        });

        // Close nav when clicking the overlay
        overlay.addEventListener("click", closeNav);

        // Close nav when pressing the Escape key
        document.addEventListener("keydown", function (e) {
            if (e.key === "Escape") {
                closeNav();
            }
        });

        // Prevent default on main nav dropdown triggers
        document.querySelectorAll(".main-nav__list-link").forEach((link) => {
            link.addEventListener("click", (e) => {
                e.preventDefault();
            });
        });
    });
}

export function setActiveSidebarLinks() {
    document.addEventListener("DOMContentLoaded", function () {
        const navLinks = document.querySelectorAll(".sidebar a");
        const currentUrl = window.location.pathname;

        // Find the longest matching pathname
        let bestMatch = "";
        let bestMatchLink = null;

        navLinks.forEach((link) => {
            const linkUrl = new URL(link.href);
            if (currentUrl.startsWith(linkUrl.pathname) && linkUrl.pathname.length > bestMatch.length) {
                bestMatch = linkUrl.pathname;
                bestMatchLink = link;
            }
        });

        // Only add active class to the best match
        if (bestMatchLink) {
            bestMatchLink.classList.add("active");
        }
    });

    // For single post pages, set active link to news
    if (document.body.classList.contains("single-post")) {
        const navLinks = document.querySelectorAll(".sidebar a");

        navLinks.forEach((link) => {
            // Remove any existing active class
            link.classList.remove("active");

            // Add active class to link containing "news"
            if (link.href.includes("news")) {
                link.classList.add("active");
            }
        });
        // Exit early since we've handled the active state
        return;
    }

    // For single commissioners-staff pages, set active link to commissioners and staff page
    if (document.body.classList.contains("single-commissioners-staff")) {
        const navLinks = document.querySelectorAll(".sidebar a");

        navLinks.forEach((link) => {
            // Remove any existing active class
            link.classList.remove("active");

            // Add active class to commissioners and staff link
            if (link.href.includes("commissioners-and-staff")) {
                link.classList.add("active");
            }
        });
        // Exit early since we've handled the active state
        return;
    }
}

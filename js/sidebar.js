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
}

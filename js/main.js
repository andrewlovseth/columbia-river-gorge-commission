import { setupMobileNav } from "./mobileNav.js";
import { heroCarousel, adjustPaginationBottom } from "./swiper.js";
import { setActiveSidebarLinks } from "./sidebar.js";
import { searchToggle } from "./search.js";

setupMobileNav();
setActiveSidebarLinks();
heroCarousel();
adjustPaginationBottom();
searchToggle();

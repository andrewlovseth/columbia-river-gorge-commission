# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Custom WordPress theme for the Columbia River Gorge Commission (gorgecommission.org). This is a government/commission website featuring land use applications, meeting schedules, commissioners/staff directories, news, and appeals information.

## Development Commands

```bash
# Install dependencies
bun install

# Dev server with hot reload (compiles SCSS, proxies WordPress)
bun run dev

# Compile SCSS once (production build)
bun run build
```

**Local development**: The dev server proxies `https://gorgecommission.local/` - adjust `WORDPRESS_URL` in `dev.ts` if your local URL differs. Access the site at `http://localhost:3030`.

## Architecture

### Template Hierarchy

```
page.php              → Standard pages (uses ACF sidebar field)
single.php            → Blog posts
single-meeting.php    → Meeting CPT detail
single-appeal.php     → Appeal CPT detail
single-commissioners-staff.php → Staff/Commissioner detail
archive-commissioners-staff.php → Staff/Commissioner listing
search.php            → Search results
templates/            → Page templates (assigned via "Template Name" comment)
  home.php            → Homepage
  applications.php    → Land use applications
  appeals.php         → Appeals listing
  meetings.php        → Meetings listing
  contact.php         → Contact page
```

### Component Structure

Components are organized by location and reused via `get_template_part()`:

```
components/
  header/           → Site logo, admin nav, main nav, mobile nav, search
  footer/           → Contact, copyright, nav
  global/           → Reusable: sidebar, page-header, page-body, notices, section-header
    search-results/ → Post-type specific search result cards
```

### SCSS Architecture

Uses ITCSS-style organization with `@use` imports:

```
scss/
  abstracts/        → Variables: colors, breakpoints, typography, mixins
  base/             → Reset, base styles, typography
  utilities/        → Layout helpers: content-grid, flow, flex, pile, container
  components/       → Matches PHP component structure
  templates/        → Page-specific styles
  style.scss        → Main entry point
```

**Key patterns**:
- `content-grid` class provides 12-column responsive grid with named areas (`full-width`, `content`, `narrow`)
- `.flow` adds vertical spacing between children
- Breakpoint variables: `$bp-sm: 30rem`, `$bp-md: 48rem`, `$bp-lg: 62rem`, `$bp-xl: 80rem`, `$bp-xxl: 105rem`

### JavaScript

ES modules loaded via `type="module"`. Entry point is `js/main.js` which imports:
- `mobileNav.js` - Hamburger menu toggle
- `swiper.js` - Hero carousel (uses Swiper.js CDN)
- `sidebar.js` - Active state for sidebar links
- `search.js` - Search modal toggle

HTMX is also enqueued for progressive enhancement.

## Custom Post Types (via ACF)

Defined in `acf-json/post_type_*.json`:
- `meeting` - Commission meetings with dates, agendas, files
- `commissioners-staff` - Personnel with photos, titles, terms
- `appeal` - Land use appeals

## ACF Configuration

- ACF JSON sync enabled - field groups auto-save to `acf-json/`
- Options pages for site-wide settings (header, footer, homepage sections)
- Sidebar navigation is ACF-driven (selected per-page)

## Key Dependencies

- **Advanced Custom Fields PRO** - Required for custom post types, options pages, flexible content
- **Swiper.js** (CDN) - Hero carousel
- **HTMX** (CDN) - Progressive enhancement

## Color Palette

Primary colors defined in `scss/abstracts/_colors.scss`:
- Green scale (`$green-50` to `$green-950`) - Primary brand color
- Orange scale - Accent/CTA color
- Blue scale - Secondary accent
- Gray scale - Neutrals

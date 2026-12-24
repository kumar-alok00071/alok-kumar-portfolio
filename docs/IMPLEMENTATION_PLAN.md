# Portfolio Website Implementation Plan

## Objective

Build a responsive personal portfolio for Alok Kumar with Laravel, Vue 3,
Tailwind CSS, and SQLite. The desktop layout uses a persistent left
navigation panel and a right-hand content area; mobile layouts collapse the
navigation into a compact menu. Include accessible light and dark themes.

## Product decisions

- Follow the requested Laravel + Vue + Tailwind + SQLite stack. This
  intentionally differs from the Next.js recommendation in the source PRD.
- Use Laravel routes and controllers for server-rendered delivery, with Vue
  providing the interactive portfolio interface.
- Keep profile and project content in application data and use SQLite for
  persistence and future contact enquiries.
- Use the PRD's India-based, Australia-focused remote-work positioning, but
  avoid publishing unverified experience, credentials, links, or outcomes.
- Treat example project categories and technologies as editable portfolio
  content, not verified claims about completed work.

## Implementation phases

1. **Foundation** — create a Laravel application, configure Vite, Vue 3,
   Tailwind CSS, and the SQLite connection.
2. **Content and layout** — build the responsive sidebar + detail layout,
   profile overview, about, skills, projects, experience, and contact
   sections.
3. **Interaction and accessibility** — add section navigation, mobile menu,
   light/dark theme toggle with persisted preference, keyboard support, and
   reduced-motion-friendly styling.
4. **Persistence and polish** — add SQLite-backed project data and contact
   enquiries, configurable email notifications, plus page metadata and a
   privacy notice.
5. **Verification** — install dependencies, run frontend production build,
   run Laravel tests, and verify SQLite setup.

## Acceptance checklist

- [x] Laravel application boots with SQLite configured.
- [x] Vue and Tailwind assets compile for production.
- [x] Left navigation and right-hand content work across desktop and mobile.
- [x] Theme toggle is accessible and remembers the selected theme.
- [x] Portfolio content is clearly presented without fabricated credentials.
- [x] Contact form validates safely and stores consented enquiries.
- [x] Contact email notifications are available when configured.
- [x] Core Laravel tests and frontend build pass.

## Before publishing

The supplied brief does not include verified employment history, a CV,
professional email address, or social profile URLs. Add those details and
review all profile claims before deploying the site publicly. Configure a
mail provider and `PORTFOLIO_CONTACT_EMAIL` to receive contact notifications.

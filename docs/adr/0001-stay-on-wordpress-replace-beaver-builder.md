# 1. Stay on WordPress; replace Beaver Builder by November 2027

Date: 2026-12-04
Status: Accepted

## Context

mnbeekeepers.com runs on WordPress, hosted on Cloudways and fronted by Cloudflare. Its pages are built with Beaver Builder, which needs a paid license. The site is also due for a redesign.

We considered moving off WordPress entirely (for example, a static site on Cloudflare Pages). That would be cheaper to host and need less upkeep. But editing content would get harder, and features that plugins provide today would have to be replaced. The site is run by volunteers and will be handed to whoever takes it on next, so how easily that person can manage it matters more than technical neatness.

## Decision

- The site stays on WordPress, on the existing Cloudways and Cloudflare setup.
- Beaver Builder is being phased out. The new design system and new pages are built without it.
- Beaver Builder has been renewed for one year. All pages must be moved off it before the license expires at the end of November 2027.

## Consequences

- The next maintainer manages a standard WordPress site, with no page-builder license to keep paying for.
- Until the move is finished, pages built in Beaver Builder and pages built the new way will exist side by side. New pages, starting with the annual banquet page, are built the new way.
- Still to decide: how the design system is put into WordPress (for example, a custom block theme kept in this repo), and how changes get from this repo onto the Cloudways server.

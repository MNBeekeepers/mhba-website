# Changelog

All notable changes to the MHBA bridge plugin are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.1.0]

### Added

- Loads the mhba theme's design tokens and section patterns into the current site, and the new look into the body of block-editor pages (#4)
- Shows the new look in the block editor too, for the same pages and for new, still empty ones; posts and Beaver Builder layouts keep the old look there (#20)
- Hides the page title Beaver Builder Theme prints above a page that opens with a hero section pattern, so the hero's heading is the page's only main heading (#25)
- Loads the mhba theme's share tags for the new-look pages, so a shared link shows a preview; an older theme without them is skipped (#29)

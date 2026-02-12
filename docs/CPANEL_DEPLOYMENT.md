# cPanel Deployment Guide

1. Install WordPress in your cPanel account (latest stable version).
2. Upload folders:
   - `stwilfrids-theme` to `wp-content/themes/`
   - `stwilfrids-core` to `wp-content/plugins/`
3. In WordPress Admin:
   - Activate **St Wilfrid's Core** plugin.
   - Activate **St Wilfrid's Theme**.
4. Permalinks: set to `Post name` and save.
5. Upload limits in cPanel (`Select PHP Version` / `MultiPHP INI Editor`):
   - `upload_max_filesize = 64M`
   - `post_max_size = 64M`
   - `max_execution_time = 120`
6. Create pages for templates: Plan a Visit, About, Live, Giving, Contact, Privacy.
7. Set a static front page to use the theme homepage sections.

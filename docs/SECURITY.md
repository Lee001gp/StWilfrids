# Security Notes

## Roles and capabilities
- Control Panel pages require `manage_options`.
- Editors can manage sermon/event/ministry/staff content via post types.

## Form protections
- Contact/prayer forms include:
  - WordPress nonce validation
  - Honeypot field
  - Basic per-IP rate limit (1 submission/minute per form type)
- Form data stored in `wp_stwilfrids_inbox` custom table.

## Operational guidance
- Keep WordPress core, themes, plugins updated.
- Use strong admin passwords and MFA where available.
- Restrict admin accounts and review weekly checklist history regularly.

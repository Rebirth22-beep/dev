# Pull Request

## Summary

<!-- One short paragraph: what changed and why. -->

## Scope

<!-- Files, modules, or layers touched. -->

## Screenshots

<!-- For UI changes. Remove if not applicable. -->

## Tests Run

<!-- Commands you ran locally and the result. -->

## Database / Migration Notes

<!-- New migrations? Backfill required? Rollback risk? -->

## Security / Permission Notes

<!-- Auth, permissions, exports, file uploads, secrets. -->

## Deployment Notes

<!-- Any infrastructure or env changes. Required restart? -->

## Rollback Notes

<!-- How to undo if production breaks. -->

## Checklist

- [ ] Tests pass locally.
- [ ] Permissions checked (backend policy + frontend guard).
- [ ] Docs updated where the change affects business rules, API, or schema.
- [ ] No secrets, customer data, dumps, or `.env` files committed.
- [ ] Money values stored and transported as integer paisas.
- [ ] Audit log written for create / update / delete / post / cancel / import / export.
- [ ] Handler-style summary added to PR description.

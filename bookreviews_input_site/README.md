# BookReviews — Assignment 5 (Input Component)

This folder is ready to drop into your `public_html/`.
It adds the required data **input forms**, **feedback pages**, a central **maintenance page**, and **popup pickers**.

## Quick Start
1. Import the schema (tables, constraints, trigger, view):
   ```sql
   SOURCE sql/schema.sql;
   ```
2. Adjust DB credentials in `includes/db_connect.php` if needed.
3. Upload this whole folder into your project's web directory (so that `/maintenance.php` is reachable).
4. Visit `/maintenance.php` to use the forms.

## What is included
- **8 entity inputs**: users, readers, authors, moderators, genres, books, reviews (+subtype), notifications.
- **4 relationship inputs**: book_authors, favorites, moderation_actions, new_review_notifications.
- **Pickers** popup for each referenced entity (open via 🔍 next to each dropdown or from Maintenance).

## Notes
- No identifiers are requested for AUTO_INCREMENT tables; they are assigned by the server.
- Relationship forms show `<select>` elements and also provide popup pickers (per assignment hint).
- Server uses prepared statements and basic validation; DB constraints enforce integrity.


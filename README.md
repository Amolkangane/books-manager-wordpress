# Books Manager — WordPress Plugin

A WordPress plugin that registers a custom post type (CPT) for **Books** with restricted access for logged-in users only, a filterable listing page, and a styled single book detail page.

---

## Features

- Custom Post Type: `book` with fields — Title, Author, Genre, Published Date, Description
- Access restriction: only logged-in users can view books (listing + single pages)
- Shortcode `[books_list]` — displays all books with pagination (5 per page)
- AJAX filter by Genre and Author (no page reload)
- Responsive design — works on desktop, tablet, and mobile
- ACF (Advanced Custom Fields) for clean field management

---

## Requirements

- WordPress 5.8 or higher
- PHP 7.4 or higher
- Plugin: [Advanced Custom Fields (ACF)](https://wordpress.org/plugins/advanced-custom-fields/) — free version
- Plugin: [Elementor](https://wordpress.org/plugins/elementor/) — free version (optional, for design)
- Theme: Hello Elementor or Astra (any lightweight theme works)

---

## Setup Instructions

### Step 1 — Install WordPress locally or on a server

Use [LocalWP](https://localwp.com/) (recommended) or XAMPP.

### Step 2 — Install required plugins

Go to **WP Admin → Plugins → Add New** and install:
- Advanced Custom Fields (ACF)
- Elementor (optional)

### Step 3 — Upload the Books Manager plugin

1. Copy the `books-manager` folder into:
   ```
   wp-content/plugins/books-manager/
   ```
2. Go to **WP Admin → Plugins → Installed Plugins**
3. Find **Books Manager** and click **Activate**

After activation, **Books** will appear in the WP Admin sidebar.

### Step 4 — Flush Permalinks

Go to **WP Admin → Settings → Permalinks** and click **Save Changes**.
This is required for the `/books/` URLs to work correctly.

### Step 5 — Set Up ACF Fields

Go to **WP Admin → Custom Fields → Add New** and create:

**Field Group Name:** Book Details

**Location Rule:** Post Type → is equal to → Book

| Field Label      | Field Name             | Field Type   | Notes                                      |
|------------------|------------------------|--------------|--------------------------------------------|
| Author           | `book_author`          | Text         | Required                                   |
| Genre            | `book_genre`           | Select       | Choices: Fiction, Non-Fiction, Sci-Fi, Fantasy, Mystery, Biography |
| Published Date   | `book_published_date`  | Date Picker  | Display format: d/m/Y                      |
| Description      | `book_description`     | Textarea     | Optional (can use default WP editor)       |

Click **Publish** to save the field group.

### Step 6 — Add Test Books

Go to **WP Admin → Books → Add New** and add at least 6 books to test pagination:

| Title       | Author              | Genre       | Published Date |
|-------------|---------------------|-------------|----------------|
| Dune        | Frank Herbert       | Sci-Fi      | 01/08/1965     |
| 1984        | George Orwell       | Fiction     | 08/06/1949     |
| Sapiens     | Yuval Noah Harari   | Non-Fiction | 01/01/2011     |
| The Hobbit  | J.R.R. Tolkien      | Fantasy     | 21/09/1937     |
| Gone Girl   | Gillian Flynn       | Mystery     | 05/06/2012     |
| Foundation  | Isaac Asimov        | Sci-Fi      | 01/05/1951     |

### Step 7 — Create the Books Listing Page

1. Go to **WP Admin → Pages → Add New**
2. Title: `Books`
3. In the content area, add the shortcode: `[books_list]`
4. Click **Publish**
5. Visit the page — you should see the full styled book listing

---

## How Access Restriction Works

Access restriction is handled via the `template_redirect` WordPress hook in `books-manager.php`.

```php
add_action('template_redirect', 'bm_restrict_books_access');
function bm_restrict_books_access() {
    if ((is_singular('book') || is_post_type_archive('book'))
        && !is_user_logged_in()) {
        wp_redirect(wp_login_url(get_permalink()));
        exit;
    }
}
```

**How it works:**
- When any visitor tries to access a single book page (`/books/dune/`) or the books archive (`/books/`), WordPress fires the `template_redirect` hook before rendering any content
- The function checks two conditions: (1) is the current page a book post type? (2) is the user NOT logged in?
- If both conditions are true, the user is immediately redirected to the WordPress login page
- After logging in, WordPress automatically redirects them back to the page they were trying to view
- The `[books_list]` shortcode also has its own logged-in check — if a logged-out user somehow reaches the page, it displays a "Members Only" message instead of the book list

**To test:**
1. Open a browser in **Incognito / Private mode**
2. Visit `yoursite.com/books/` or any single book URL
3. You will be redirected to the login page

---

## File Structure

```
books-manager/
├── books-manager.php       — Registers CPT, access restriction, enqueues assets
├── books-shortcode.php     — [books_list] shortcode with pagination + login wall
├── books-ajax.php          — AJAX handler for genre/author filtering
├── assets/
│   ├── books-style.css     — All CSS styles (responsive, library aesthetic)
│   └── books.js            — AJAX filter, pagination, search interactions
└── templates/
    └── single-book.php     — Single book detail page template
```

---

## Screenshots

### Books Listing Page
![Books Listing Page](screenshots/listing-page.png)

### Single Book Page
![Single Book Page](screenshots/single-book.png)

### Login Wall (logged-out user)
![Login Wall](screenshots/login-wall.png)

---

## Tech Stack

- WordPress CPT API — `register_post_type()`
- Advanced Custom Fields (ACF) — `get_field()`
- WordPress AJAX API — `wp_ajax_*` hooks
- `template_redirect` hook for access control
- `WP_Query` for custom queries with meta filtering
- CSS Grid + Custom Properties for responsive layout
- Google Fonts: Playfair Display + DM Sans

---

## Author

Developed as part of a WordPress Developer Assignment.

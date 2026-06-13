# ThemeForge

ThemeForge is a PHP-based web application that allows users to log in, preview different design themes (color palettes and typography) on a dynamic banner, and upload screenshots of those themes to a gallery.

Here is the complete project flow broken down from start to finish:

### 1. Application Entry & Authentication Flow
*   **Root Entry:** When a user visits `index.php` at the project root, they are immediately redirected to `pages/login.php`.
*   **Login Page (`pages/login.php`):** 
    *   The application uses standard PHP sessions (`$_SESSION`) handled via `includes/auth.php`.
    *   Authentication is strictly hardcoded inside `includes/themes_config.php` (e.g., `admin` / `admin123` and `student` / `pass1234`).
    *   Upon successful login, a session is created and tracked with a **5-minute timeout** mechanism (`SESSION_MAX_AGE`).
    *   If authentication is successful, the user is redirected to the main dashboard (`public/index.php`).

### 2. The Main Dashboard ("Theme Studio" - `public/index.php`)
*   **Access Control:** The page first checks the session via `require_login()`. If the session is absent or older than 5 minutes, it destroys the session and boots the user back to the login screen.
*   **Theme Selection:** 
    *   Users can select themes (e.g., *Midnight Navy*, *Forest Sage*) from a sidebar (likely located in `includes/header.php`).
    *   Selecting a theme submits a form (`action=switch_theme`) that updates a **cookie** named `tf_theme`.
*   **Dynamic Preview Banner:** 
    *   The selected theme is read from the cookie. The app pulls the corresponding theme data (colors, Google Fonts) from `$THEMES` in `includes/themes_config.php`.
    *   The app dynamically injects CSS variables (like `--bp-primary`, `--bp-secondary`, `--bp-font-head`) specifically scoped to the `.banner-preview` HTML element. This allows users to see exactly what the theme palette looks like in real-time.
*   **Image Upload:** 
    *   Beneath the preview banner, there is an upload form (`action=upload_image`).
    *   Users take a screenshot of their theme preview and upload it.
    *   The file is saved directly into the `uploads/` directory. The application smartly renames the uploaded file to match the active theme and a timestamp (e.g., `midnight-navy_1781206171.png`).

### 3. Theme Gallery (`pages/themes.php`)
*   **Reading Uploads:** The application opens the `uploads/` directory and scans for images.
*   **Parsing Metadata:** Because of how the files were named during upload (`<theme-slug>_<timestamp>.<ext>`), PHP parses the filename to figure out:
    1.  Which theme the image belongs to (e.g., `midnight-navy`).
    2.  When it was uploaded (via `filemtime`).
*   **Gallery Display:** It dynamically displays the uploaded screenshots alongside the actual theme name and color swatches matching the image by checking the slug against `$THEMES` configuration data.

### 4. Shared Resources & UI
*   **`includes/`:** Contains shared UI components (`header.php`, `footer.php`), authorization guards (`auth.php`), and the mock database arrays for users and themes (`themes_config.php`).
*   **`assets/`:** Contains `css/style.css` for styling the dashboard/login and `js/script.js`, which features a real-time countdown timer that visually ticks down the 5-minute session lifetime on the UI and redirects the user when it hits zero.

**In summary:** It's a neat, stateful prototype. The backend state (login session) is handled by PHP Sessions, the UI preference state (selected theme) is handled by Cookies, and the "database" of saved work is handled by the server's File System using structured filenames!

## ✨ Features
- **Secure Authentication:** Session-based login system with hardcoded roles and a visual 5-minute auto-expiring session timeout mechanism.
- **Dynamic Theme Studio:** Real-time theme preview using dynamic CSS variable injection and cookie-based state management.
- **Snapshot Gallery:** File-system-based image gallery where users can upload and view screenshots of their generated themes, complete with auto-tagging.
- **Modern UI:** Clean, responsive interface utilizing Bootstrap 5 and FontAwesome.

## 🚀 Getting Started

### Prerequisites
- PHP 7.4 or higher
- A local web server (e.g., XAMPP, MAMP, WAMP, or PHP's built-in web server)

### Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/yourusername/themeforge.git
   ```

2. **Setup the server environment:**
   Move the `themeforge` project folder into your local web server's document root (e.g., `C:\xampp\htdocs\themeforge` or `/var/www/html/themeforge`).

3. **Folder Permissions:**
   Ensure the `uploads/` directory exists and has write permissions so users can save theme snapshots.
   ```bash
   chmod 755 uploads/
   ```

4. **Launch the Application:**
   Open your browser and navigate to your local environment:
   ```text
   http://localhost/themeforge/
   ```

### 🔐 Demo Credentials
You can test the application using the following built-in accounts:
- **Admin Access:** `admin` / `admin123`
- **Student Access:** `student` / `pass1234`

---

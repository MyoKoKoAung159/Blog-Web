# Blog Website with PHP & MySQL

A complete blog website with a frontend and a backend — a simple, practical content management system (CMS) where visitors can browse posts by category, and admins and authors can manage users, categories, and posts.

![Home page](images/07-home.png)

## ✨ Features

- **Browse & read**
  - Home page with a featured post and a list of recent posts
  - Posts filtered by category, using category buttons
  - Single post view for reading a full article
  - Search posts by keyword
  - About, Services, and Contact pages
- **Accounts & roles**
  - Register with a unique email and password, then log in
  - Two roles: **Admin** and **Author**, controlling what each user can do
  - Passwords stored hashed (bcrypt), never in plain text
  - Sessions for secure login
- **Content management (dashboard)**
  - **Posts** — create, edit, and delete blog posts (title, body, category, author, thumbnail, featured status)
  - **Categories** — create, edit, and delete post categories
  - **Users** — admins can view, edit, and delete user accounts, and change user roles
  - **Contact messages** — visitors can contact the site admin through a form; messages are saved to the database
- **Design**
  - Responsive layout that works on desktop, tablet, and mobile (CSS media queries)
  - Navigation bar with dropdowns for categories and user actions (Login, Logout, Dashboard)
  - Consistent colours, fonts, and button styles, with CSS variables for easy theming

### Not included (out of scope)

- Comment system on posts
- Profile picture uploads
- Image upload inside the post editor — thumbnails are stored as filenames and linked into posts

## 📱 Screenshots & Diagrams

### Diagrams

| Use Case Diagram | Architecture |
| --- | --- |
| ![Use Case Diagram](images/01-use-case-diagram.png) | ![Architecture](images/02-architecture.png) |

| Class Diagram | Sequence Diagram |
| --- | --- |
| ![Class Diagram](images/03-class-diagram.png) | ![Sequence Diagram](images/04-sequence-diagram.png) |

| Activity Diagram | ER Diagram |
| --- | --- |
| ![Activity Diagram](images/05-activity-diagram.png) | ![ER Diagram](images/06-er-diagram.png) |

### Screenshots

| Home | Home |
| --- | --- |
| ![Home page](images/07-home.png) | ![Home page](images/08-home-2.png) |

| Footer | Blog Page |
| --- | --- |
| ![Footer](images/09-footer.png) | ![Blog page](images/10-blog-page.png) |

| Manage Users | Add Post |
| --- | --- |
| ![Manage Users page](images/11-manage-users.png) | ![Add Post page](images/12-add-post.png) |

| Add User | Manage Users | Manage Categories |
| --- | --- | --- |
| ![Add User page](images/13-add-user.png) | ![Manage Users page](images/14-manage-users-2.png) | ![Manage Categories page](images/15-manage-categories.png) |

## 🛠️ Tech Stack

| Area | Technology |
| --- | --- |
| Back-end | PHP |
| Database | MySQL |
| Front-end | HTML5, CSS3, JavaScript |
| Stack | LAMP (Linux, Apache, MySQL, PHP) |
| Local development | XAMPP or Herd (Apache + MySQL + PHP) |
| Version control | Git / GitHub |

## 🏗️ Architecture

A three-tier architecture:

- **Presentation layer (frontend)** — HTML and CSS files that determine how the user interacts with the site: navigation bar, featured articles, category buttons, single post view, and authentication forms
- **Application layer (backend)** — PHP files for business logic, data processing, authentication, and CRUD operations
- **Data layer (database)** — MySQL database holding user information, blog posts, categories, and contact messages

This separation keeps the code clean, reusable, and easy to upgrade later.

### Classes

| Class | Responsibility |
| --- | --- |
| `Database` | Handles database connections using PDO for secure interactions |
| `User` | User functions: registration, login, update, and deletion |
| `Post` | CRUD operations for blog posts |
| `Category` | Creation, update, and deletion of post categories |

### Entities & relationships

- A **User** can create many **Posts**
- A **Category** can contain many **Posts**
- A **Post** belongs to one **Category** and one author (**User**)

## 🗄️ Database

The schema is in [`database/schema.sql`](database/schema.sql) — the exact table definitions from the real database, with all data rows removed.

![ER Diagram](images/06-er-diagram.png)

| Table | Purpose |
| --- | --- |
| `users` | Accounts — first name, last name, username, email, hashed password, avatar, admin flag (`is_admin`) |
| `categories` | Post categories — title and description |
| `posts` | Blog posts — title, body, category, author, featured flag, thumbnail, date/time |
| `contact_messages` | Contact form messages — user, message, created date |

Relationships: `posts.category_id → categories.id`, `posts.author_id → users.id`, `contact_messages.user_id → users.id` (deleted with the user).

> ⚠️ **Do not upload a database dump containing real user data.** The schema file here contains table definitions only — no user rows, emails, or password hashes. Keep database credentials out of the repository (use environment variables or a local config file that is not committed).

## 🔒 Security

- **Password hashing** — passwords are hashed with bcrypt and never stored in plain text
- **Role-based access control** — only admins can manage users and change roles; authors can manage their own posts
- **Sessions** — login state is kept in sessions, so protected pages check that the user is logged in
- **Email validation** — registration checks that the email is valid and unique
- **PDO** — database access through PDO for secure interactions

## 🚀 Getting Started

### Prerequisites

- PHP
- MySQL 8
- A web server (Apache / XAMPP, or Herd, or PHP's built-in server for local testing)

### Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/MyoKoKoAung159/Blog-Web.git
   cd Blog-Web
   ```

2. Create the database:

   ```bash
   mysql -u root -p < database/schema.sql
   ```

   Or import `database/schema.sql` using MySQL Workbench / phpMyAdmin.

3. Update the database connection settings in the PHP code to point to your MySQL server (host, database name, username, and password). Do not commit real credentials.

4. Run it locally, for example with PHP's built-in server:

   ```bash
   php -S localhost:8000
   ```

   Then open http://localhost:8000 in your browser.

## ▶️ How to Use

1. Open the home page and browse featured and recent posts, or filter by category.
2. Click a post to read the full article.
3. **Register** an account, then log in.
4. As an author, add a new post from the dashboard.
5. As an admin, manage users, categories, and posts from the dashboard.

## ✅ Testing

- **Unit testing** — the first unit test covers registration: a user registers successfully and is saved in the database, with a "Register Success" message shown. White-box testing was used for unit tests, checking internal logic.
- **Integration testing** — bottom-up incremental integration, testing the lowest-level modules first, with stubs and drivers where needed, and verifying data flow from the entry form to the database.
- **System testing** — black-box testing of the whole application against the functional and non-functional requirements: functionality, usability, performance, and security testing.

## 🚀 Deployment

To move from local development to a live server:

1. Choose a PHP and MySQL web host (cPanel or similar).
2. Upload the PHP, HTML, CSS, JavaScript, and image files with FTP (for example FileZilla).
3. Export the local database as a `.sql` file and import it into the live MySQL database through phpMyAdmin — check the export for any local paths (such as image directories) first.
4. Upload associated media files (user avatars and post thumbnails) to the matching directories on the live server.
5. Change the database connection settings from the local details to the live server details.
6. Link the domain name and install an SSL certificate for HTTPS access.
7. Verify after migration that all user accounts, posts, categories, and media files appear correctly and nothing is missing or corrupted.

## 🔮 Future Improvements

- Rich text (WYSIWYG) editor for writing posts, instead of plain HTML
- Comment section on each post
- Image upload inside the post editor
- Search filters by post date or author
- Email confirmation during registration and CAPTCHA on login, to prevent bot attacks
- A modern PHP framework (such as Laravel) if the project grows, for more built-in features and security

## 📚 References

- Edrawsoft, 2024. *UML Class Diagram Examples.* https://www.edrawsoft.com/example-uml-class-diagram.html
- Evontech, 2017. *Why to Use HTML5 and CSS3 for Your Business.* https://evontech.com/component/easyblog/why-to-use-html5-and-css3-for-your-business.html?Itemid=159
- Altexsoft, 2023. *Non-Functional Requirements.* https://www.altexsoft.com/blog/non-functional-requirements/
- Visual Paradigm, 2023. *Prioritizing Requirements with MoSCoW Method.* https://guides.visual-paradigm.com/prioritizing-requirements-with-moscow-method-a-guide-for-agile-projects/
- Ashraf, R., 2024. *Froala — Content Creation with WYSIWYG Editors.* https://froala.com/blog/general/content-creation-with-wysiwyg-editors-a-developers-guide/
- Skelton, M., 2016. *Redgate — Database Migrations.* https://www.red-gate.com/simple-talk/devops/database-devops/database-migrations-modifying-existing-databases/
- Zhou, J., 2024. *Dragonfly — Blog Schema.* https://www.dragonflydb.io/databases/schema/blog

## 📄 License

This project is shared for portfolio and learning purposes. Add a `LICENSE` file if you want to release it under a specific open-source licence.

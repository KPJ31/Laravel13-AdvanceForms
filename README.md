# Advanced Forms

A small Laravel project for learning forms, validation, CRUD operations, and Eloquent relationships. It contains a student CRUD example and a separate author, book, and genre relationship example.

## Requirements

- PHP and Composer
- A database supported by Laravel, such as SQLite or MySQL
- Node.js and npm (for frontend asset builds)

## Setup

1. Install PHP dependencies:

   ```bash
   composer install
   ```

2. Create the environment file:

   ```bash
   cp .env.example .env
   ```

   On Windows PowerShell, use `Copy-Item .env.example .env`.

3. Set the database connection in `.env`. For MySQL, set `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` to match your local database. For SQLite, create `database/database.sqlite` and set `DB_CONNECTION=sqlite`.

4. Generate an application key and create the tables:

   ```bash
   php artisan key:generate
   php artisan migrate
   ```

5. Install and build frontend dependencies:

   ```bash
   npm install
   npm run build
   ```

6. Start the local server:

   ```bash
   php artisan serve
   ```

Open the address shown by Artisan. The student list is at `/`; the relationship example is at `/authors`.

## Student CRUD

The student example includes create, list, show, edit, and delete pages. Student fields include name, email, phone, address, gender, date of birth, course, hobbies, active status, and an optional profile picture.

Main files:

- `app/Models/Student.php` — student fields and casts
- `app/Http/Controllers/StudentController.php` — validation and CRUD actions
- `resources/views/students/` — student pages
- `database/migrations/2026_12_23_033922_create_students_table.php` — student table

Profile pictures are stored on Laravel's public disk. Create the public storage link with:

```bash
php artisan storage:link
```

## Relationship Example

The Authors, Books, and Genres pages demonstrate three Eloquent relationships:

### One-to-one: Author and AuthorProfile

Each author can have one profile containing a biography and website. The `author_profiles.author_id` column is unique, so an author cannot have multiple profiles.

- `Author::profile()` uses `hasOne(AuthorProfile::class)`.
- `AuthorProfile::author()` uses `belongsTo(Author::class)`.
- Create and edit author pages save the author and profile fields together.

### One-to-many: Author and Book

An author can have multiple books. Each book belongs to one author through `books.author_id`.

- `Author::books()` uses `hasMany(Book::class)`.
- `Book::author()` uses `belongsTo(Author::class)`.
- Add, edit, and delete books from an author's details page.

### Many-to-many: Book and Genre

A book can have multiple genres, and a genre can be assigned to multiple books. Laravel connects them using the `book_genre` pivot table.

- `Book::genres()` uses `belongsToMany(Genre::class)`.
- `Genre::books()` uses `belongsToMany(Book::class)`.
- Select genres with checkboxes when creating or editing a book.
- Manage genre names at `/genres`.

Relationship models are in `app/Models/`. Their tables are created by the migrations beginning with `2026_12_23_110000`.

## Routes

| Path | Purpose |
| --- | --- |
| `/` | Student list |
| `/students/create` | Add a student |
| `/students/{student}` | View a student |
| `/students/{student}/edit` | Edit a student |
| `/authors` | Author list |
| `/authors/create` | Add an author and profile |
| `/authors/{author}` | View an author and their books |
| `/authors/{author}/books/create` | Add a book and select genres |
| `/genres` | Add, rename, and delete genres |

Routes are defined in `routes/web.php`.

## Validation and data behavior

Controllers validate submitted form data before saving. Email and genre names must be unique. Book genre selections must refer to existing genres. Deleting an author removes their profile and books through database foreign key cascades; deleting a book or genre removes its pivot links.

## License

This project uses the Laravel framework, which is open-sourced under the MIT license.

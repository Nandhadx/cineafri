Cineafri is a dynamic network dedicated to African filmmaking. It is the ultimate creative hub, where filmmakers and related companies, reach out to each other; recruit and offer talent, skills and facilities, and share their videos and news with their fans and the world out there.

## Installation

- Clone the repository.
- Run `cd cineafri`.
- Run `composer install` and `npm install`.
- Copy `.env.example` file and rename the copied file to `.env`.
- Run `php artisan key:generate` & **configure** the `.env` file.
- Run `php artisan migrate`.
- Run `php artisan db:seed --class=AdminSeeder`.
- Import the `database/sql/cine_afri_db.sql` file into your database.
- Run `npm run dev`.
- Run `php artisan serve`.

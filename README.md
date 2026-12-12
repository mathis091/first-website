# First Website: Shared Portfolio

> A full-stack PHP and MySQL portfolio site where two students show their profile, skills, education and experience, and edit them from the browser.

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-CDN-06B6D4?logo=tailwindcss&logoColor=white)
![Apache](https://img.shields.io/badge/Apache-php%3A8.2--apache-D22128?logo=apache&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)

![Home page](docs/assets/home.png)

## Overview

**First Website** ("Portfolio Partagé", the shared portfolio) is the final project of the Epitech web bootcamp ("piscine web"), titled *Your First Fullstack Website*. Two team members share one site. Each has a public portfolio page, and an edit page handles the portfolio data through simple CRUD forms.

The site is server-rendered PHP with no framework. It talks to MySQL through PDO and is styled with Tailwind CSS (CDN) and [Lucide](https://lucide.dev) icons. The interface text is in French.

## Features

- **Landing page** (`src/index.php`): introduces the project, with a pill-shaped navbar that links to each member's portfolio.
- **Portfolio view** (`src/view.php?user_id=N`):
  - profile card with picture, full name, e-mail (`mailto:` link) and phone number
  - skills list with a level for each skill
  - **Education** and **Experiences** timelines showing years as `[start - end]`, with `Présent` when there is no end date. Current entries come first, then the rest sorted by most recent date.
  - a pencil icon in the navbar that opens the edit page for the user being viewed
- **Edit page** (`src/edit.php?user_id=N`): full CRUD for the three sections.
  - add, update (inline edit mode via `edit_skill`, `edit_education`, `edit_experience` query parameters) and delete skills, education entries and experiences
  - the forms post to small handlers in `actions/`, which redirect back to the edit page
- **Input checks on the `user_id` parameter**: a non-numeric or negative id returns a styled **400** page ("Mauvaise requête"), and an unknown user returns a **404** page ("Utilisateur introuvable").
- **Responsive layout**: the Tailwind `sm:` / `lg:` breakpoints change the layout between mobile and desktop.
- **Prepared statements** (PDO, emulated prepares off) for every database query.

## Tech Stack

| Layer      | Technology                                                    |
|------------|---------------------------------------------------------------|
| Backend    | PHP 8.2 (plain PHP, PDO / `pdo_mysql`)                         |
| Database   | MySQL 8.0 (`utf8mb4`)                                          |
| Frontend   | HTML, Tailwind CSS (Play CDN), Lucide icons (unpkg)           |
| Web server | Apache (`php:8.2-apache` image, `mod_rewrite` enabled)        |
| Tooling    | Docker and Docker Compose                                     |

## Project Structure

```
first-website/
├── src/                    # Pages served to the browser
│   ├── index.php           # Landing page
│   ├── view.php            # Public portfolio of a user (?user_id=N)
│   └── edit.php            # CRUD editor for a user's portfolio (?user_id=N)
├── actions/                # Form/link handlers (POST for add/update, GET for delete)
│   ├── skill_add.php       skill_update.php       skill_delete.php
│   ├── education_add.php   education_update.php   education_delete.php
│   └── experience_add.php  experience_update.php  experience_delete.php
├── functions/              # Data-access helpers (PDO queries)
│   ├── user.php            # get_user_by_id
│   ├── skill.php           # get/add/update/delete skills
│   ├── education.php       # get/add/update/delete educations
│   └── experience.php      # get/add/update/delete experiences
├── config/
│   └── database.php        # PDO connection, configured via environment variables
├── database/
│   ├── schema.sql          # Tables: users, experiences, educations, skills
│   └── db_testdata.sql     # Sample data for the two team members
├── Dockerfile              # PHP 8.2 + Apache image
└── docker-compose.yml      # web (port 8080) + MySQL (port 3307) services
```

### Data model

```
users (id, lastname, firstname, email UNIQUE, phone, picture)
 ├── skills      (id, user_id → users.id, name, level)
 ├── educations  (id, user_id → users.id, name, description, startdate, enddate NULL)
 └── experiences (id, user_id → users.id, name, description, startdate, enddate NULL)
```

All child tables use `ON DELETE CASCADE`.

## Getting Started

### Prerequisites

- [Docker](https://docs.docker.com/get-docker/) with Docker Compose

### Install and run (Docker)

```bash
git clone https://github.com/mathis091/first-website.git
cd first-website
docker compose up --build
```

On the first start, the MySQL container runs `database/schema.sql` and then `database/db_testdata.sql`, so the site starts with sample data.

| Service | Container       | Host port | Notes                                  |
|---------|-----------------|-----------|----------------------------------------|
| `web`   | `portfolio-web` | `8080`    | Apache + PHP, repo mounted at `/var/www/html` |
| `db`    | `portfolio-db`  | `3307`    | MySQL 8.0, data kept in the `db_data` volume |

Then open **http://localhost:8080/src/index.php**.

To start again from an empty database (the init scripts only run on an empty volume):

```bash
docker compose down -v
docker compose up --build
```

### Configuration

`config/database.php` reads these environment variables. `docker-compose.yml` sets them for the `web` service:

| Variable      | Purpose            | Example          |
|---------------|--------------------|------------------|
| `DB_HOST`     | MySQL host         | `db`             |
| `DB_NAME`     | Database name      | `portfolio_db`   |
| `DB_USER`     | Database user      | `portfolio_user` |
| `DB_PASSWORD` | Database password  | `your_password`  |

The credentials in `docker-compose.yml` are local development defaults. Change them (and the matching `MYSQL_*` values of the `db` service) before deploying anywhere else.

### Running without Docker

You need PHP 8.2 with the `pdo_mysql` extension and a MySQL 8 server.

1. Import `database/schema.sql`, then `database/db_testdata.sql`.
2. Set the `DB_*` environment variables above, or rely on the fallbacks in `config/database.php`.
3. Serve the **repository root** with a PHP-enabled web server such as Apache. The pages in `src/` include `../config`, `../functions` and link to `../actions`, so keep the folder layout as it is.

## Usage

| URL                                    | What it shows                                   |
|----------------------------------------|-------------------------------------------------|
| `/src/index.php`                       | Landing page                                    |
| `/src/view.php?user_id=1`              | Portfolio of user 1 (`user_id=2` for user 2)    |
| `/src/edit.php?user_id=1`              | Edit skills, education and experiences of user 1 |
| `/src/view.php?user_id=abc`            | 400 error page (invalid id)                     |
| `/src/view.php?user_id=999`            | 404 error page (unknown user)                   |

Example: to add a skill, open the edit page, fill in **name** and **level** in the *Compétences* form and submit. The form posts to `actions/skill_add.php`, which inserts the row and redirects back to the editor.

## Screenshots

| Landing page |
|:------------:|
| ![Landing page](docs/assets/home.png) |

The portfolio and edit pages need a running MySQL database, so they are not shown here. Run the project with Docker to see them.

## Team

| Contributor | Git author |
|-------------|------------|
| Mathis      | [mathis091](https://github.com/mathis091) |
| Kilian      | KilianP34  |

Developed from October 30 to November 2, 2025 (53 commits).

## Context

This is a school project from the first year of the **Epitech Bachelor program** (Montpellier, promo 2028). It was the final project of the web bootcamp, meant to bring together the skills learned (HTML, CSS, PHP and SQL) in a first full-stack website. It is a learning exercise and is not meant for production use. For example, the edit pages have no authentication.

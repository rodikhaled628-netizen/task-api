# Task Management RESTful API

A secure RESTful Back-End API built with **PHP & Laravel** featuring token-based authentication via **Laravel Sanctum** and protected CRUD endpoints for managing user tasks.

---

## 🚀 API Endpoints (`/api`)

### Authentication (Public & Protected)
| Method | Endpoint | Auth Required | Description |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | No | Register a new user and issue an API token |
| `POST` | `/api/login` | No | Authenticate user credentials and return a Sanctum token |
| `POST` | `/api/logout` | Yes (`Bearer Token`) | Revoke the current user's access token |

### Tasks Management (Protected via `auth:sanctum`)
| Method | Endpoint | Action | Description |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/tasks` | `index` | Retrieve all tasks for the authenticated user |
| `POST` | `/api/tasks` | `store` | Create a new task |
| `GET` | `/api/tasks/{id}` | `show` | Retrieve details of a specific task |
| `PUT/PATCH` | `/api/tasks/{id}` | `update` | Update an existing task |
| `DELETE` | `/api/tasks/{id}` | `destroy` | Delete a task |

---

## 🛠️ Tech Stack
- **Framework:** Laravel (PHP)
- **Authentication:** Laravel Sanctum (Bearer Tokens)
- **Database:** MySQL (Eloquent ORM & Migrations)
- **API Testing:** Postman

---

## ⚙️ Local Setup
1. Clone the repository: `git clone https://github.com/rodikhaled628-netizen/task-api.git`
2. Install dependencies: `composer install`
3. Copy `.env.example` to `.env` and configure your database credentials
4. Generate app key: `php artisan key:generate`
5. Run migrations: `php artisan migrate`
6. Start local server: `php artisan serve`

---

## 👩‍💻 Author
**Roudaina Khaled** — Junior Back-End Developer (PHP & Laravel) | MIS Graduate

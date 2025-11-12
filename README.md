# Viajes Website

This is a Symfony project running in a Docker environment.

## Letter from Developer

I want to say that I started this project without knowing anything about PHP, Symfony, and Twig. That's the main reason why I took a few extra days to complete it (I was also busy the whole weekend). There was a 4-hour course on YouTube which helped me a lot to get started.

It took me a while, but at least I learned some PHP and Twig. It seems fast and secure. As I said, I had no experience with this development stack, which means that this project isn't perfect, but at least I did it with full motivation.

I hope you like it,
Aleix.

## Minimum requirements

- [x] Develop the application in PHP and use the Symfony framework.
- [x] Create a MySQL database.
- [x] Use Twig for creating the views.
- [x] Do not use Symfony commands to automatically generate a CRUD.
- [x] Create an accessible Git repository.
- [x] It would be great if your project could be deployed using Docker.
- [x] Create a responsive application.

## Deployment

### Prerequisites

- Docker
- Docker Compose

### Setup

1.  **Clone the repository**

    ```bash
    git clone <repository-url>
    cd viajes__website
    ```

2.  **Environment Variables**

    Create a `.env.local` file in the root of the project and configure your database connection.
    You can copy the `.env` file if it exists.

    ```
    DATABASE_URL="mysql://symfony_user:p@ss0ord@db:3306/symfony_db?serverVersion=8.0&charset=utf8mb4"
    ```

3.  **Build and start the containers**

    ```bash
    docker-compose up -d --build
    ```

4.  **Install dependencies**

    This is already handled in the Dockerfile, but if you need to update them:

    ```bash
    docker-compose exec app composer install
    ```

5.  **Database Migration**

    Run the migrations to create the database schema.

    ```bash
    docker-compose exec app php bin/console doctrine:migrations:migrate
    ```

6.  **Accessing the application**

    The application will be available at [http://localhost:8000](http://localhost:8000).

### Useful commands

-   **Stop containers:** `docker-compose down`
-   **Access app container:** `docker-compose exec app bash`
-   **Access db container:** `docker-compose exec db bash`
-   **View logs:** `docker-compose logs -f`

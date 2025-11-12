# Viajes Website

This is a Symfony project running in a Docker environment.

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
    DATABASE_URL="mysql://symfony_user:password@db:3306/symfony_db?serverVersion=8.0&charset=utf8mb4"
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

# How to Run Locally

1. Clone the repository:
    ```bash
    git clone https://github.com/Joenathan-15/sams-web-dashboard.git
    ```
2. Navigate to the project directory:
    ```bash
    cd sams-web-dashboard
    ```
3. Install dependencies:
    ```bash
    npm install
    ```
4. Install Laravel dependencies:
    ```bash
    composer install
    ```
5. Set up the environment variables:
    ```bash
    cp .env.example .env
    ```

    - Update the `.env` file with your database credentials and other necessary configurations.
6. Generate an application key:
    ```bash
    php artisan key:generate
    ```
7. Run database migrations:
    ```bash
    php artisan migrate
    ```

8. Run seeders to populate the database with initial data:
    ```bash
    php artisan db:seed
    ```
9. Start the development server:
    ```bash
    npm run dev
    ```
10. Start the Laravel server:
    ```bash
    php artisan serve
    ```
11. Open your browser and navigate to `http://127.0.0.1:8000` to access the application.

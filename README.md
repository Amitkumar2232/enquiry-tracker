# Enquiry Tracker

A Laravel dashboard for managing property enquiries — search, filter, update status, and export to CSV.

## Running locally

Requires PHP 8.2+, Composer, and MySQL. Copy `.env.example` to `.env`, create a MySQL database named `enquiry_tracker`, and set your DB credentials. Then run `composer install`, `php artisan key:generate`, `php artisan migrate --seed`, and `php artisan serve`. Open [http://localhost:8000](http://localhost:8000).

## Design decision

I began by creating the MySQL database and then completed the entire front-end to finalize the UI and user flow. Next, I developed the back-end by creating migrations, models, controllers, and defining the required routes in web.php. After implementing the business logic in the controller functions, I integrated the front-end with the back-end using AJAX API calls. I followed this approach because it enabled faster development, a well-structured workflow, and timely project delivery.
 
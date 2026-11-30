# Lab 8 – Laravel MVC Demo

Qingtian Shi

## 1. Business purpose

Peer Tutoring Hub gives students a way to request help in a course. A student chooses a course and topics, explains what they need help with, and proposes a date and time. The app saves the request so it can be reviewed from the list or opened on its own detail page.

## 2. Route

In `app/routes/web.php`, the named route `requests.store` maps `POST /requests` to `TutoringRequestController::store()`. Clicking **Request session** on the tutoring request form submits that POST request.

## 3. Controller

`TutoringRequestController` validates the selected course, description, topics, preferred date, and preferred time. After validation, its `store()` method creates a record through the model and redirects the browser to the saved request. The controller's `show()` method passes that request to the detail view.

## 4. Model

`TutoringRequest` is the Eloquent model for a student's request for help. It holds the course, reason, topics, preferred date, and preferred time. The model casts topics to an array and the preferred date to a date object. The application stores the record in SQLite.

## 5. Blade view

`requests/show.blade.php` renders one saved request. The student can review the course, reason, topics, and preferred date and time after submitting the form or opening a request from the list.

## 6. How a request moves through MVC

1. The student clicks **Request session**, sending `POST /requests`.
2. Laravel matches `requests.store` and calls `TutoringRequestController::store()`. The controller validates the form fields.
3. On success, `TutoringRequest::create()` saves the request to SQLite through Eloquent.
4. The controller redirects the browser to the named `requests.show` route. The browser makes a new `GET /requests/{tutoringRequest}` request. Laravel resolves the saved record from its ID through route model binding.
5. `TutoringRequestController::show()` passes the record to `requests.show`. Blade renders the request details as HTML and sends the page back to the browser.

## 7. Comparison with our course project

Our Ski Manufacturing app uses PHP and SQLite and separates the presentation, application, and data layers. Our repositories use PDO prepared statements for product and raw material CRUD. Laravel uses named routes, controllers, Eloquent models, and Blade templates to organize similar responsibilities. One benefit is that a named route gives me a clear starting point for tracing a request through the code. Converting our course project now would mean rewriting and retesting working forms, data access, and CRUD workflows late in the project.

## Evidence of completion

**Running application screenshot**

[Insert your own screenshot of the saved tutoring request detail page opened from Codespaces port 8000. Replace this line with the image or a Markdown link to the screenshot committed alongside these notes.]

**Source file descriptions**

Paths below are relative to the repository root.

| Area | Source file | What it shows |
| --- | --- | --- |
| Route | [`app/routes/web.php`](https://github.com/chinmaythorat92/peer-tutoring-laravel-demo/blob/main/app/routes/web.php) | Connects the form POST and detail GET to controller methods. |
| Controller | [`app/app/Http/Controllers/TutoringRequestController.php`](https://github.com/chinmaythorat92/peer-tutoring-laravel-demo/blob/main/app/app/Http/Controllers/TutoringRequestController.php) | Validates form data, saves valid requests, redirects, and supplies data to the detail template. |
| Model | [`app/app/Models/TutoringRequest.php`](https://github.com/chinmaythorat92/peer-tutoring-laravel-demo/blob/main/app/app/Models/TutoringRequest.php) | Defines the attributes that can be written together and the casts for topics and preferred date. |
| View | [`app/resources/views/requests/show.blade.php`](https://github.com/chinmaythorat92/peer-tutoring-laravel-demo/blob/main/app/resources/views/requests/show.blade.php) | Displays the saved request and formats the preferred date for the user. |

## Reflection

Reading the route file made it easier for me to see where a form submission goes. I could start with the POST route, follow it to the controller, and then see where the model saves the data and where Blade displays it. Route model binding was new to me. The detail action receives a TutoringRequest object even though the URL only contains an ID. Seeing that the redirect triggers a separate GET request helped me understand when Laravel loads the saved record.

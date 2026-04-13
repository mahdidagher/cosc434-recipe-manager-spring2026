# COSC 434 - Lab Session VI

## Student Name
Mahdi Dagher

## Course and Lab
Course: COSC 434 - Advanced Web Programming  
Lab: Lab Session VI - Protecting the Recipe App Using Middleware

## Short Explanation
For this lab, I used middleware to control who can manage recipes.

I added two demo routes:
- `/login-demo` sets a session value (`logged_in = true`)
- `/logout-demo` removes that session value

After that, I created a middleware called `EnsureUserIsLoggedIn` and registered it with the alias `demo.auth`.

The routes are split as required:
- Public routes: `recipes.index` and `recipes.show`
- Protected routes: `recipes.create`, `recipes.store`, `recipes.edit`, `recipes.update`, `recipes.destroy`

I also added Demo Login and Demo Logout links in the layout, plus flash messages for feedback.

## Test Confirmation
I tested the app using the checklist from the lab sheet.

- While logged out, I can open the recipe list and single recipe pages.
- While logged out, create/edit/update/delete routes are blocked.
- After `/login-demo`, I can access create/edit/update/delete routes.
- After `/logout-demo`, those protected routes are blocked again.

I also ran `php artisan test`, and all tests pass.

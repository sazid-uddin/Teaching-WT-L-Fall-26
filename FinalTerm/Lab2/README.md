### Final Term Lab 2 - Nov 29

#### Topics Covered:

##### PHP Sessions:

1. Starting a session with `session_start()`
2. Storing login state and user details in `$_SESSION`
3. Protecting pages with session-based login checks
4. Storing and displaying the last login time
5. Ending a session with `session_unset()` and `session_destroy()`

##### Role-Based Login:

1. Returning the authenticated user's role from the model
2. Storing the role in the session
3. Redirecting users to role-specific dashboards
4. Checking roles before allowing access to student or teacher dashboards

##### User Registration:

1. Creating a registration form
2. Confirming the submitted passwords match
3. Checking whether an account already exists
4. Hashing passwords with `password_hash()`
5. Verifying passwords with `password_verify()`
6. Displaying short-lived registration and login errors using cookies

#### Files:

- `project/view/register.php` - account registration form and validation feedback
- `project/controller/registerController.php` - collects registration form data
- `project/controller/loginController.php` - creates the authenticated user session and redirects by role
- `project/controller/logoutController.php` - clears and destroys the active session
- `project/model/User.php` - handles registration, password hashing, password verification, and role retrieval
- `project/view/dashboard.php` - session-protected dashboard with user and login details
- `project/view/student/dashboard.php` - student-only dashboard
- `project/view/teacher/dashboard.php` - teacher-only dashboard
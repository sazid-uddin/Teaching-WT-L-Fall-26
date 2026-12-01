### Final Term Theory 3 - Dec 1

#### Topics Covered:

##### PHP Database Connection with MySQLi:

1. Creating a reusable database connection class
2. Connecting to MySQL with `new mysqli()`
3. Checking connection errors
4. Returning a connection object for model use
5. Initializing the database connection through a constructor

##### Database Operations:

1. Creating a `users` table with SQL
2. Defining primary keys, auto increment, unique values, and required columns
3. Inserting registered users with an `INSERT` query
4. Retrieving a user by email with a `SELECT` query
5. Checking returned rows with `num_rows`
6. Reading query results with `fetch_assoc()`
7. Verifying a stored password hash during login
8. Returning the database user's role after successful authentication

##### Registration Flow:

1. Collecting name, email, role, password, and confirm password fields
2. Checking the request method with `$_SERVER['REQUEST_METHOD']`
3. Hashing the password before database insertion
4. Redirecting with registration success or error messages
5. Displaying field-specific validation feedback from the session

#### Files:

- `project/db/DBconn.php` - creates and returns the MySQL database connection
- `project/db/setup.sql` - creates the `users` table
- `project/model/User.php` - inserts users and authenticates users through database queries
- `project/controller/registerController.php` - handles POST requests and registration results
- `project/view/register.php` - registration form with name, role, and validation feedback fields

### Final Term Lab 4 - Dec 13

#### Topics Covered:

##### PHP API and JSON:

1. Creating an API endpoint in PHP
2. Retrieving a user list from the model
3. Returning database results with `json_encode()`
4. Using JSON as the response format for client-side data

##### AJAX with XMLHttpRequest:

1. Sending an HTTP GET request with `XMLHttpRequest`
2. Opening and sending a request with `open()` and `send()`
3. Comparing synchronous and asynchronous request behavior
4. Handling request progress with `onreadystatechange`
5. Checking `readyState` and HTTP `status`
6. Reading the API response with `responseText`
7. Converting JSON text with `JSON.parse()`
8. Displaying messages for common request errors

##### Dynamic HTML with JavaScript:

1. Loading data when a button is clicked
2. Creating table rows and cells with `createElement()`
3. Adding text with `innerText`
4. Building table content with `appendChild()`
5. Updating the employee dashboard without reloading the page

##### Self-Validating Forms:

1. Submitting a form to the same PHP page
2. Identifying the request method with `$_SERVER['REQUEST_METHOD']`
3. Running validation only after a POST request
4. Checking required values with `empty()`
5. Displaying validation messages in the same form page

#### Files:

- `project/api/users.php` - returns the user list as JSON
- `project/model/UserModel.php` - retrieves user names and email addresses for the API
- `project/view/employee/dashboard.php` - loads and displays API data with AJAX and JavaScript
- `self_validation/login.php` - validates a login form within the same PHP page

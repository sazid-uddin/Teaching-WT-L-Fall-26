### Final Term Theory 4 - Dec 13

#### Topics Covered:

##### Prepared Statements:

1. Creating MySQL prepared statements with `prepare()`
2. Binding user input with `bind_param()`
3. Executing prepared statements with `execute()`
4. Retrieving results with `get_result()`
5. Using placeholders to separate SQL from user-provided values
6. Applying prepared statements to registration and login queries

##### Profile Form Validation:

1. Validating required name and email fields
2. Validating email format with `filter_var()`
3. Validating optional website URLs
4. Returning field-specific errors from the model
5. Preserving previously entered values after validation errors
6. Passing success and error messages through GET parameters

##### File Upload:

1. Creating a multipart form with `enctype="multipart/form-data"`
2. Accessing uploaded files with `$_FILES`
3. Reading temporary file paths, names, and sizes
4. Restricting uploads to PNG, JPG, and JPEG files
5. Limiting uploaded image size to 5 MB
6. Generating a target filename from the user's email
7. Saving uploaded files with `move_uploaded_file()`

##### Application Routing:

1. Using `index.php` as an entry point
2. Redirecting logged-out users to the login page
3. Redirecting authenticated users to role-specific dashboards

#### Files:

- `project/index.php` - routes users based on login and role state
- `project/model/UserModel.php` - uses prepared statements and handles profile validation and image upload
- `project/view/profile.php` - profile update and image upload form
- `project/controller/profileUpdateController.php` - processes profile data and validation results
- `project/uploads/rahim.png` - sample uploaded profile image

### Final Term Makeup Theory - Original class date: Nov 26

#### Topics Covered:

##### PHP Cookies:

1. Reading cookie values with `$_COOKIE`
2. Checking cookie availability with `isset()`
3. Creating and updating cookies with `setcookie()`
4. Setting a cookie expiry time
5. Setting the cookie path
6. Persisting user preferences in the browser

##### Themeing System:

1. Supporting light and dark themes
2. Loading a CSS file based on the cookie value
3. Using light mode as the default theme
4. Switching themes through `themeController.php`
5. Passing the current theme and page with `$_GET`
6. Saving the selected theme for 30 days
7. Redirecting back to the original page after changing the theme
8. Preserving the selected theme across login and dashboard pages

#### Files:

- `project/view/login.php` - login form with the current theme and theme switch link
- `project/view/dashboard.php` - dashboard page with the current theme and theme switch link
- `project/controller/themeController.php` - switches and saves the selected theme
- `project/view/assets/common.css` - shared page and theme button styles
- `project/view/assets/light.css` - light theme styles
- `project/view/assets/dark.css` - dark theme styles

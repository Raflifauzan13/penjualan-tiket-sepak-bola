# TODO: Add Name Change Functionality to User Profile

## Tasks
- [x] Update profile view (resources/views/user/profil/index.blade.php): Add submit button, set form action, make email readonly, remove usertype field
- [x] Add new route in routes/web.php for profile update (PUT /updateprofil)
- [x] Add updateprofil method in userdashboardcontroller.php for handling name change with validation
- [x] Test the functionality to ensure users can only change their own name

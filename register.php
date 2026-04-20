<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container wide">
        <h2>Registration Form</h2>
        <form id="regForm" action="auth.php" method="POST">
            <div class="row">
                <div class="col">
                    <label>First Name</label>
                    <input type="text" name="fname" required>
                </div>
                <div class="col">
                    <label>Last Name</label>
                    <input type="text" name="lname" required>
                </div>
                <div class="col">
                    <label>Department</label>
                    <select name="dept">
                        <option value="Computer Science">Computer Science</option>
                        <option value="Information Systems">Information Systems</option>
                        <option value="Software Engineering">Software Engineering</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <label>Gender</label>
                    <div class="radio-group">
                        <input type="radio" name="gender" value="Male"> Male<br>
                        <input type="radio" name="gender" value="Female"> Female<br>
                        <input type="radio" name="gender" value="Other"> Other
                    </div>
                </div>
                <div class="col">
                    <label>Hobbies</label>
                    <div class="checkbox-group">
                        <input type="checkbox" name="hobbies[]" value="Reading"> Reading<br>
                        <input type="checkbox" name="hobbies[]" value="Sports"> Sports<br>
                        <input type="checkbox" name="hobbies[]" value="Music"> Music<br>
                        <input type="checkbox" name="hobbies[]" value="Travel"> Travel
                    </div>
                </div>
                <div class="col">
                    <label>Others</label>
                    <textarea name="others" rows="4"></textarea>
                </div>
            </div>

            <div class="button-group">
                <button type="submit" name="register" class="btn-register">Register</button>
                <button type="button" class="btn-clear" onclick="clearForm('regForm')">Clear</button>
            </div>
        </form>
    </div>

    <script>
        function clearForm(id) {
            document.getElementById(id).reset();
        }
    </script>
</body>
</html>
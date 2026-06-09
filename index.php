<!DOCTYPE html>
<html>
<head>
    <title>PHP Form for users</title>
</head>
<body>

    <h2>User Registration Form</h2>

    <form action="process.php" method="post">
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone"><br><br>

        <label>Gender:</label><br>
        <input type="radio" name="gender" value="Male"> Male
        <input type="radio" name="gender" value="Female"> Female
        <br><br>

        <label>Country:</label><br>
        <select name="country">
            <option value="Kenya">Kenya</option>
            <option value="Uganda">Uganda</option>
            <option value="Tanzania">Tanzania</option>
        </select>
        <br><br>

        <input type="submit" value="Submit">
    </form>

</body>
</html>
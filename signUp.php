<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STUDYO- Sign Up</title>
</head>
<body>
    <div class="container">
        <form action="signUp.php" method="post">
            <div class="form-group">
                <input type="text" name="firstName" placeholder="First Name">
            </div>
            <div class="form-group"> 
                <input type="text" name="lastName" placeholder="Last Name">
            </div>
            <div class="form-group"> 
                <input type="text" name="email" placeholder="Email">
            </div>
            <div class="form-group"> 
                <input type="date" name="birthday" placeholder="Select Birthday"> 
            </div>
            <div class="form-group">
                <input type="text" name="phoneNumber" placeholder="Phone Number"> 
            </div>
            <div class="form-group"> 
                <label for="eduLvl">Educational Level:</label>
                <select id="educationalLevel" name="educationalLevel">
                <option value="undergraduate">Undergraduate</option>
                <option value="postgraduate">Postgraduate</option>
                </select>
            </div>
            <div class="form-group"> 
            <input type="password" name="password" placeholder="Password"> 
            </div>
            <div class="form-group">
                <input type="password" name="rPassword" placeholder=" Repeat Password"> 
            </div>
            <div class="form-btn">
                <input type="submit" class="btn btn-primary" value="Register" name="submit">
            </div>
        </form>
    </div>
</body>
</html>
Form Validation 
<?php
$name = $email = $country = $gender =   '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
// if(isset($_POST['btnRegister'])){
    if(isset($_POST['name']) && !empty($_POST['name']) && 
    trim($_POST['name'])){
        $name =  $_POST['name'];
        if(!preg_match('/^[a-zA-Z\s]{5,15}$/',$name)){
            $err['name'] =  'Enter valid name';
        }
    } else {
        $err['name'] =  'Enter name';
    }

    if(isset($_POST['email']) && !empty($_POST['email'])
     && trim($_POST['email'])){
        $email =  $_POST['email'];
        if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
            $err['email'] =  'Enter valid email';
        }
    } else {
        $err['email'] =  'Enter email';
    }

    if(isset($_POST['password']) && !empty($_POST['password'])){
        $password =  $_POST['password'];
        echo 'My password is ' . $password;
    } else {
        $err['password'] =  'Enter password';
    }

    if(isset($_POST['country']) && !empty($_POST['country'])){
        $country =  $_POST['country'];
        echo 'My country is ' . $country;
    } else {
        $err['country'] =  'Choose country';
    }

    if(isset($_POST['gender'])){
        $gender =  $_POST['gender'];
        echo 'My gender is ' . $gender;
    } else {
        $err['gender'] =  'Choose gender';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Form</title>
</head>
<body>
   <h1>Register Form</h1> 
   <!-- 
    - 'action' attribute inside form open tag : location to send your form data
        default is same page with form code, 
    - 'method' attribute inside form open tag : Process of sending form data,
        http: get(default),post, put, patch, delete
    - 'name' attribute inside form element, which will use for 
        data retrival using $_POST or $_GET array

    -->
   <form action="" method="post">
    <label for="name">Name</label>
    <input type="text" name="name" id="name" value="<?php echo $name ?>"
     placeholder="Enter name" />
    <?php echo isset($err['name'])?$err['name']:'' ?>
    <br />
    <label for="email">Email</label>
    <input type="text" name="email" value="<?php echo $email ?>"
    id="email" placeholder="Enter email" />
    <?php echo isset($err['email'])?$err['email']:'' ?>
    <br />
    <label for="password">Password</label>
    <input type="password" name="password" id="password" placeholder="Enter password" />
    <?php echo isset($err['password'])?$err['password']:'' ?>
    <br />
    <label for="country">Country</label>
    <select name="country" id="country">
        <option value="">Select Country</option>
        <option <?php echo ($country == 'Nepal')?'selected':'' ?>>Nepal</option>
        <option value="in" <?php echo ($country == 'in')?'selected':'' ?>>India</option>
    </select>
    <?php echo isset($err['country'])?$err['country']:'' ?>
    <br />
    <label for="gender">Gender</label>
    <input type="radio" name="gender" value="male" id="male" <?php echo ($gender == 'male')?'checked':'' ?>> Male
    <input type="radio" name="gender" value="female" id="female" <?php echo ($gender == 'female')?'checked':'' ?>> Female

    <?php echo isset($err['gender'])?$err['gender']:'' ?>
    <br />
    <input type="submit" name="btnRegister" id="register" value="Register" />
   </form>
</body>
</html>

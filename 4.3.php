<?php
    if(isset($_POST['btnSubmit'])){
        $err=[];
        if(isset($_POST['username']) && !empty($_POST['username']) && trim($_POST['username'])){
            $username =  $_POST['username'];
            if(!preg_match('/^[a-zA-Z]{8,20}$/',$username)){
                $err['username'] =  'Minimum 8 characters';
            }
        } else {
            $err['username'] =  'Enter username';
        }

        if(isset($_POST['email']) && !empty($_POST['email']) && trim($_POST['email'])){
            $email =  $_POST['email'];
            if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
                $err['email'] =  'Enter valid email';
            }
        } else {
            $err['email'] =  'Enter email';
        }
        
        if(isset($_POST['dob']) && !empty($_POST['dob']) && trim($_POST['dob'])){
            $today=time();
            $today_format=date('Y-m-d',$today);
            $dob=$_POST['dob'];
            if($dob>$today_format){
                $err['dob']='Enter valid date of birth';
            }
        }else{
            $err['dob']='Enter your date of birth';
        }

        if(isset($_POST['phone']) && !empty($_POST['phone']) && trim($_POST['phone'])){
            $phone =  $_POST['phone'];
            if(!preg_match('/^[0-9]{10}$/',$phone)){
                $err['phone'] =  'Enter valid phone';
            }
        } else {
            $err['phone'] =  'Enter phone';
        }

        if(count($err)==0){
            echo "Registered Successfully";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Validation</title>
</head>
<body>
    <form action="" method="post">
        <fieldset>
            <legend>Registration</legend>
            <div>
                <label for="username">Username</label>
                <input type="text" name="username" id="username" value="<?php echo isset($username)?$username:'' ?>">
                <?php if(isset($err['username'])) { ?>
                    <span>
                        <?php echo $err['username'] ?>
                    </span>
                <?php } ?>
            </div>
            <div>
                <label for="email">E-mail</label>
                <input type="text" name="email" id="email" value="<?php echo isset($email)?$email:'' ?>">
                <?php if(isset($err['email'])) { ?>
                    <span>
                        <?php echo $err['email'] ?>
                    </span>
                <?php } ?>
            </div>
            <div>
                <label for="dob">Date of Birth</label>
                <input type="text" name="dob" id="dob" placeholder="YYYY-MM-DD" value="<?php echo isset($dob)?$dob:'' ?>">
                <?php if(isset($err['dob'])) { ?>
                    <span>
                        <?php echo $err['dob'] ?>
                    </span>
                <?php } ?>
            </div>
            <div>
                <label for="phone">Phone</label>
                <input type="text" name="phone" id="phone" value="<?php echo isset($phone)?$phone:'' ?>">
                <?php if(isset($err['phone'])) { ?>
                    <span>
                        <?php echo $err['phone'] ?>
                    </span>
                <?php } ?>
            </div>
            <button type="submit" name="btnSubmit">Submit</button>
            <button type="clear">Clear</button>
        </fieldset>
    </form>
</body>
</html>
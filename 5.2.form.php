<?php
//    error_reporting(0);
    $err=[];
    if(isset($_POST['btnSubmit'])){
        if(isset($_POST['stu_name']) && !empty($_POST['stu_name']) && trim($_POST['stu_name'])){
            $stu_name =  $_POST['stu_name'];
        } else {
            $err['stu_name'] =  'Enter stu_name';
        }
        
        if(isset($_POST['stu_rollno']) && !empty($_POST['stu_rollno']) && trim($_POST['stu_rollno'])){
            $stu_rollno=$_POST['stu_rollno'];
            if(!filter_var($stu_rollno,FILTER_VALIDATE_INT)){
                $err['stu_rollno'] =  'Enter valid roll no.';
            }
        } else {
            $err['stu_rollno'] =  'Enter student roll no';
        }

        if(isset($_POST['stu_dob']) && !empty($_POST['stu_dob']) && trim($_POST['stu_dob'])){
            $today=time();
            $today_format=date('Y-m-d',$today);
            $stu_dob=$_POST['stu_dob'];
            if($stu_dob>$today_format){
                $err['stu_dob']='Enter valid date of birth';
            }
        }else{
            $err['dob']='Enter date of birth';
        }
        if(isset($_POST['stu_dept']) && !empty($_POST['stu_dept']) && trim($_POST['stu_dept'])){
            $stu_dept =  $_POST['stu_dept'];
            if(!preg_match('/^[a-zA-Z]{3,10}$/',$stu_dept)){
                $err['stu_dept'] =  'Enter Valid dept';
            }
        } else {
            $err['stu_dept'] =  'Enter student department';
        }
        if(isset($_POST['os_marks']) && !empty($_POST['os_marks']) && trim($_POST['os_marks'])){
            $os_marks=$_POST['os_marks'];
            if(!filter_var($os_marks,FILTER_VALIDATE_INT) && $_POST['os_marks']>60){
                $err['os_marks'] =  'Enter valid marks';
            }
        } else {
            $err['os_marks'] =  'Enter marks obtained';
        }
        if(isset($_POST['nm_marks']) && !empty($_POST['nm_marks']) && trim($_POST['nm_marks'])){
            $nm_marks=$_POST['nm_marks'];
            if(!filter_var($nm_marks,FILTER_VALIDATE_INT) && $_POST['nm_marks']>60){
                $err['nm_marks'] =  'Enter valid marks';
            }
        } else {
            $err['nm_marks'] =  'Enter marks obtained';
        }
        if(isset($_POST['se_marks']) && !empty($_POST['se_marks']) && trim($_POST['se_marks'])){
            $se_marks=$_POST['se_marks'];
            if(!filter_var($se_marks,FILTER_VALIDATE_INT) && $_POST['se_marks']>60){
                $err['se_marks'] =  'Enter valid marks';
            }
        } else {
            $err['se_marks'] =  'Enter marks obtained';
        }
        if(isset($_POST['sl_marks']) && !empty($_POST['sl_marks']) && trim($_POST['sl_marks'])){
            $sl_marks=$_POST['sl_marks'];
            if(!filter_var($sl_marks,FILTER_VALIDATE_INT) && $_POST['sl_marks']>60){
                $err['sl_marks'] =  'Enter valid marks';
            }
        } else {
            $err['sl_marks'] =  'Enter marks obtained';
        }
        if(isset($_POST['dbms_marks']) && !empty($_POST['dbms_marks']) && trim($_POST['dbms_marks'])){
            $dbms_marks=$_POST['dbms_marks'];
            if(!filter_var($dbms_marks,FILTER_VALIDATE_INT) && $_POST['dbms_marks']>60){
                $err['dbms_marks'] =  'Enter valid marks';
            }
        } else {
            $err['dbms_marks'] =  'Enter marks obtained';
        }

        if(count($err)==0){
            $connection=new mysqli('localhost','root','','preeti');

            $sql="INSERT INTO marksheet(stu_name,stu_rollno,stu_dob,stu_dept,marks_os,marks_nm,marks_se,marks_sl,marks_dbms)
            VALUES('$stu_name','$stu_rollno','$stu_dob','$stu_dept','$os_marks','$nm_marks','$se_marks','$sl_marks','$dbms_marks')";
            $connection->query($sql);
            
            if($connection->affected_rows==1 && $connection->insert_id>0){
                echo 'New record added successfully';
            }else{
                echo 'Record addition failed';
            }
        }

    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
    <div class="mini-nav">
        <a href="5.2.studentlist.php"><span>View Student list</span></a>
        <a href="#"><span>Add New Student</span></a>
    </div>
    <form action="" method="post">
        <fieldset>
            <legend>Marks Input</legend>
            <div>
                <label for="stu_name">Student Name</label>
                <input type="text" name="stu_name" id="stu_name" placeholder="Enter stu_name" value="<?php echo isset($stu_name)?$stu_name:'' ?>">
                <?php if(isset($err['stu_name'])) { ?>
                    <span>
                        <?php echo $err['stu_name'] ?>
                    </span>
                <?php } ?>
            </div>
            <div>
                <label for="stu_rollno">Roll No.</label>
                <input type="text" name="stu_rollno" id="stu_rollno" placeholder="Enter stu_rollno" value="<?php echo isset($stu_rollno)?$stu_rollno:'' ?>">
                <?php if(isset($err['stu_rollno'])) { ?>
                    <span>
                        <?php echo $err['stu_rollno'] ?>
                    </span>
                <?php } ?>
            </div>
            <div>
                <label for="stu_dob">Date Of Birth</label>
                <input type="text" name="stu_dob" id="stu_dob" placeholder="YYYY-MM-DD" value="<?php echo isset($stu_dob)?$stu_dob:'' ?>">
                <?php if(isset($err['stu_dob'])) { ?>
                    <span>
                        <?php echo $err['stu_dob'] ?>
                    </span>
                <?php } ?>
            </div>
            <div>
                <label for="stu_dept">Department</label>
                <input type="text" name="stu_dept" id="stu_dept" placeholder="Enter stu_dept" value="<?php echo isset($stu_dept)?$stu_dept:'' ?>">
                <?php if(isset($err['stu_dept'])) { ?>
                    <span>
                        <?php echo $err['stu_dept'] ?>
                    </span>
                <?php } ?>
            </div>
            <div>
                <label for="os_marks">Operating System</label>
                <input type="text" name="os_marks" id="os_marks" placeholder="Enter os_marks" value="<?php echo isset($os_marks)?$os_marks:'' ?>">
                <?php if(isset($err['os_marks'])) { ?>
                    <span>
                        <?php echo $err['os_marks'] ?>
                    </span>
                <?php } ?>
            </div>
            <div>
                <label for="nm_marks">Numerical Methods</label>
                <input type="text" name="nm_marks" id="nm_marks" placeholder="Enter nm_marks" value="<?php echo isset($nm_marks)?$nm_marks:'' ?>">
                <?php if(isset($err['nm_marks'])) { ?>
                    <span>
                        <?php echo $err['nm_marks'] ?>
                    </span>
                <?php } ?>
            </div>
            <div>
                <label for="se_marks">Software Engineering</label>
                <input type="text" name="se_marks" id="se_marks" placeholder="Enter se_marks" value="<?php echo isset($se_marks)?$se_marks:'' ?>">
                <?php if(isset($err['se_marks'])) { ?>
                    <span>
                        <?php echo $err['se_marks'] ?>
                    </span>
                <?php } ?>
            </div>
            <div>
                <label for="sl_marks">Scripting Language</label>
                <input type="text" name="sl_marks" id="sl_marks" placeholder="Enter sl_marks" value="<?php echo isset($sl_marks)?$sl_marks:'' ?>">
                <?php if(isset($err['sl_marks'])) { ?>
                    <span>
                        <?php echo $err['sl_marks'] ?>
                    </span>
                <?php } ?>
            </div>
            <div>
                <label for="dbms_marks">Database Management System</label>
                <input type="text" name="dbms_marks" id="dbms_marks" placeholder="Enter dbms_marks" value="<?php echo isset($dbms_marks)?$dbms_marks:'' ?>">
                <?php if(isset($err['dbms_marks'])) { ?>
                    <span>
                        <?php echo $err['dbms_marks'] ?>
                    </span>
                <?php } ?>
            </div>
            <button type="submit" name="btnSubmit">Submit</button>
        </fieldset>
    </form>
</body>
</html>
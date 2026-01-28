<?php
    $connection=new mysqli('localhost','root','','preeti');
    $sql="SELECT stu_id,stu_name,stu_rollno,stu_dob,stu_dept FROM marksheet";
    $result =$connection->query($sql);
    
    $data=[];
    if($result-> num_rows>0){
        while($row=$result->fetch_assoc()){
            array_push($data,$row);
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
</head>
<body>
    <div class="main">
        <div class="mini-nav">
            <a href="#"><span>View Student list</span></a>
            <a href="5.2.form.php"><span>Add New Student</span></a>
        </div>
        <div>
            <table border="1">
                <thead>
                    <tr>
                        <th>SN</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Student Roll No</th>
                        <th>Student DOB</th>
                        <th>Student Department</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($data)>0){ ?>
                        <?php foreach($data as $key=>$record){ ?>    
                            <tr>
                                <td><?php echo $key+1 ?></td>
                                <td><?php echo $record['stu_id'] ?></td>
                                <td><?php echo $record['stu_name'] ?></td>
                                <td><?php echo $record['stu_rollno'] ?></td>
                                <td><?php echo $record['stu_dob'] ?></td>
                                <td><?php echo $record['stu_dept'] ?></td>
                                <td class="action">
                                    <a href="5.2.marksheet.php?id=<?php echo $record['stu_id'] ?>" class="view">View Marksheet</a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else {?>
                        <tr>
                            <td colspan="7">No students found</td>
                        </tr>
                    <?php }?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
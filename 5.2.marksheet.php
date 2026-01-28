<?php
    error_reporting(0);
    $id=$_GET['id'];
    $connection=new mysqli('localhost','root','','preeti');
    $sql="SELECT stu_id,stu_name,stu_rollno,stu_dob,stu_dept,marks_os,marks_nm,marks_se,marks_sl,marks_dbms FROM marksheet where stu_id='$id'";
    $result =$connection->query($sql);
    
    $data=[];
    if($result-> num_rows>0){
        while($row=$result->fetch_assoc()){
            array_push($data,$row);
        }
    }else{
        $row=[];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marksheet</title>
    <style>
        body{
            background-color: antiquewhite;
            padding: 50px;
            margin: 10px;
            border: 2px solid black;
            font-family: Cambria;
        }
        h1,h2,h4{
            text-align: center;
            line-height: 10px;
        }
        h3{
            text-align: center;
            margin-top: 20px;
            padding: 20px;
            background-color: whitesmoke;
            box-shadow: 0px 0px 5px 0px inset;
        }
        p{
            font-size: 12px;
        }
        table{
            width: auto;
            margin: auto;
        }
        table,tr,td,th{
            border: 2px solid darkslategray;
            border-collapse: collapse;
            text-align: center;
            padding: 4px;
        }
        .left{
            text-align: left;
        }
        .right{
            text-align: right;
        }
    </style>
</head>
<body>
    <h2>TRIBHUVAN UNIVERSITY</h2>
    <h1>PADMA KANYA MULTIPLE CAMPUS</h1>
    <h4>Bagbazar, Kathmandu</h4>
    <h2>Board Examination-2081</h2>
    <h3>Marksheet</h3>
    <?php foreach($data as $key=>$value){ ?>
        <p>THIS GRADESHEET BELONGS TO : <?php echo $value['stu_name'] ?></p>
        <p>ROLL NO. : <?php echo $value['stu_rollno'] ?></p>
        <p>DEPARTMENT : <?php echo $value['stu_dept'] ?></p>
        <p>DATE OF BIRTH : <?php echo $value['stu_dob'] ?></p>
        <?php
            $os=$value['marks_os'];
            $nm=$value['marks_nm'];
            $se=$value['marks_se'];
            $sl=$value['marks_sl'];
            $dbms=$value['marks_dbms'];
            $total=$os+$nm+$se+$sl+$dbms;
            $percentage=round(($total/300)*100,2);

            if($percentage<40){
                $grade='NONE';
            }elseif($percentage<50 && $percentage>=40){
                $grade='C';
            }elseif($percentage<60){
                $grade='C+';
            }elseif($percentage<70){
                $grade='B';
            }elseif($percentage<80){
                $grade='B+';
            }elseif($percentage<90){
                $grade='A';
            }else{
                $grade='A+';
            }

        ?>
        <table>
            <tr>
                <th>SN</th>
                <th>Subject</th>
                <th>Subject Code</th>
                <th>Credit Hour</th>
                <th>Full Marks</th>
                <th>Obtained Marks</th>
            </tr>
            <tr>
                <td>1</td>
                <td class="left">Operating System</td>
                <td>CACS251</td>
                <td>3</td>
                <td>60</td>
                <td><?php echo $os; ?></td>
            </tr>
            <tr>
                <td>2</td>
                <td class="left">Numerical Methods</td>
                <td>CACS252</td>
                <td>3</td>
                <td>60</td>
                <td><?php echo $nm; ?></td>
            </tr>
            <tr>
                <td>3</td>
                <td class="left">Software Engineering</td>
                <td>CACS252</td>
                <td>3</td>
                <td>60</td>
                <td><?php echo $se; ?></td>
            </tr>
            <tr>
                <td>4</td>
                <td class="left">Scripting Language</td>
                <td>CACS254</td>
                <td>3</td>
                <td>60</td>
                <td><?php echo $sl; ?></td>
            </tr>
            <tr>
                <td>5</td>
                <td class="left">Database Management System</td>
                <td>CACS255</td>
                <td>3</td>
                <td>60</td>
                <td><?php echo $dbms; ?></td>
            </tr>
            <tr>
                <td colspan="5" class="right">TOTAL MARKS OBTAINED : </td>
                <td><?php echo $total; ?> </td>
            </tr>
            <tr>
                <td colspan="5" class="right">TOTAL OBTAINED PERCENTAGE : </td>
                <td><?php echo $percentage; ?> </td>
            </tr>
            <tr>
                <td colspan="5" class="right">GRADE : </td>
                <td><?php echo $grade; ?> </td>
            </tr>
        </table>
        <h4>Details of Mark Sheet</h4>
        <table>
            <tr>
                <th>SN</th>
                <th>Percentage</th>
                <th>Grade</th>
            </tr>
            <tr>
                <td>1</td>
                <td class="left">90 to 100</td>
                <td>A+</td>
            </tr>
            <tr>
                <td>2</td>
                <td class="left">80 to 90</td>
                <td>A</td>
            </tr>
            <tr>
                <td>3</td>
                <td class="left">70 to 80</td>
                <td>B+</td>
            </tr>
            <tr>
                <td>4</td>
                <td class="left">60 to 70</td>
                <td>B</td>
            </tr>
            <tr>
                <td>5</td>
                <td class="left">50 to 60</td>
                <td>C+</td>
            </tr>
            <tr>
                <td>6</td>
                <td class="left">40 to 50</td>
                <td>C</td>
            </tr>
            <tr>
                <td>7</td>
                <td class="left">Below 40</td>
                <td>NO GRADE</td>
            </tr>
        </table>
    <?php } ?>
</body>
</html>
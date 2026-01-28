<?php
    error_reporting(0);
    if(isset($_GET['calculate'])){
        if(isset($_GET['income']) && !empty($_GET['income']) && trim($_GET['income'])){
            $income=$_GET['income'];
            if(!filter_var($income,FILTER_VALIDATE_FLOAT)){
                $err['income'] =  'Enter valid value';
            }
        } else {
            $err['income'] =  'Enter income';
        }
        if(isset($_GET['status'])){
            $status =  $_GET['status'];
        } else {
            $err['status'] =  'Choose status';
        }
        if(isset($_GET['gender'])){
            $gender =  $_GET['gender'];
        } else {
            $err['gender'] =  'Choose gender';
        }

        //tax calculation logic
        $tax1=450000*0.01;
        $tax2=100000*0.1;
        $tax3=200000*0.2;
        $tax4=550000*0.3;
        $tax5=250000*0.2;
        $tax6=400000*0.01;

        if($status=='married'){
            if($income<=450000){
                $tax=$income*0.01;
            }elseif($income>450000 && $income<=550000){
                $tax=$tax1+(($income-450000)*0.1);
            }elseif($income>450000 && $income<=750000){
                $tax=$tax1+$tax2+(($income-550000)*0.2);
            }elseif($income>750000 && $income<=1300000){
                $tax=$tax1+$tax2+$tax3+(($income-750000)*0.3);
            }else{
                $tax=$tax1+$tax2+$tax3+$tax4+(($income-1300000)*0.35);
            }
        }else{
            if($income<=400000){
                $tax=$income*0.01;
            }elseif($income>400000 && $income<=500000){
                $tax=$tax6+(($income-400000)*0.1);
            }elseif($income>500000 && $income<=750000){
                $tax=$tax6+$tax2+(($income-500000)*0.2);
            }elseif($income>750000 && $income<=1300000){
                $tax=$tax6+$tax2+$tax5+(($income-750000)*0.3);
            }else{
                $tax=$tax6+$tax2+$tax5+$tax4+(($income-1300000)*0.35);
            }
        }

        if($gender=='female'){
            $tax=$tax-($tax*0.1);
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Calculator</title>
</head>
<body>
    <form action="" method="get">
        <fieldset>
            <legend>Tax Calculation</legend>
            <div>
                <label for="income">Income</label>
                <input type="text" name="income" id="income" placeholder="Enter income" value="<?php echo isset($income)?$income:'' ?>">
                <?php if(isset($err['income'])) { ?>
                    <span>
                        <?php echo $err['income'] ?>
                    </span>
                <?php } ?>
            </div>
            <div>
                <label for="status">Status</label>
                <input type="radio" name="status" value="married" id="married" <?php echo ($status == 'married')?'checked':'' ?>> Married
                <input type="radio" name="status" value="unmarried" id="unmarried" <?php echo ($status == 'unmarried')?'checked':'' ?>> Unmarried
                <?php echo isset($err['status'])?$err['status']:'' ?>
            </div>
            <div>
                <label for="gender">Gender</label>
                <input type="radio" name="gender" value="male" id="male" <?php echo ($gender == 'male')?'checked':'' ?>> Male
                <input type="radio" name="gender" value="female" id="female" <?php echo ($gender == 'female')?'checked':'' ?>> Female

                <?php echo isset($err['gender'])?$err['gender']:'' ?>
            </div>
            <button type="submit" name="calculate">Calculate</button>
            <div>
                <label for="tax">Tax</label>
                <input type="text" name="tax" id="tax" placeholder="Your tax displays here" value="<?php echo $tax; ?>">
            </div>
        </fieldset>
    </form>
</body>
</html>
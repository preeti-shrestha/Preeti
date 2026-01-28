<?php
    error_reporting(0);
    if(isset($_GET['calculate'])){
        if(isset($_GET['principle']) && !empty($_GET['principle']) && trim($_GET['principle'])){
            $principle=$_GET['principle'];
            if(!filter_var($principle,FILTER_VALIDATE_FLOAT)){
                $err['principle'] =  'Enter valid value';
            }
        } else {
            $err['principle'] =  'Enter principle';
        }
        if(isset($_GET['rate']) && !empty($_GET['rate']) && trim($_GET['rate'])){
            $rate=$_GET['rate'];
            if(!filter_var($rate,FILTER_VALIDATE_FLOAT)){
                $err['rate'] =  'Enter valid value';
            }
        } else {
            $err['rate'] =  'Enter rate';
        }
        if(isset($_GET['time']) && !empty($_GET['time']) && trim($_GET['time'])){
            $time=$_GET['time'];
            if(!filter_var($time,FILTER_VALIDATE_INT)){
                $err['time'] =  'Enter valid value';
            }
        } else {
            $err['time'] =  'Enter time';
        }
        $simpleinterest=($principle*$rate*$time)/100;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Interest Calculator</title>
</head>
<body>
    <form action="" method="get">
        <fieldset>
            <legend>Interest</legend>
            <div>
                <label for="principle">Principle</label>
                <input type="text" name="principle" id="principle" placeholder="Enter Principle" value="<?php echo isset($principle)?$principle:'' ?>">
                <?php if(isset($err['principle'])) { ?>
                    <span>
                        <?php echo $err['principle'] ?>
                    </span>
                <?php } ?>
            </div>
            <div>
                <label for="rate">Rate (in %)</label>
                <input type="text" name="rate" id="rate" placeholder="Enter Rate" value="<?php echo isset($rate)?$rate:'' ?>">
                <?php if(isset($err['rate'])) { ?>
                    <span>
                        <?php echo $err['rate'] ?>
                    </span>
                <?php } ?>
            </div>
            <div>
                <label for="time">Time (in year)</label>
                <input type="text" name="time" id="time" placeholder="Enter time in year" value="<?php echo isset($time)?$time:'' ?>">
                <?php if(isset($err['time'])) { ?>
                    <span>
                        <?php echo $err['time'] ?>
                    </span>
                <?php } ?>
            </div>
            <button type="submit" name="calculate">Calculate</button>
            <div>
                <label for="simpleinterest">Simple Interest</label>
                <input type="text" name="simpleinterest" id="simpleinterest" placeholder="Your interest displays here" value="<?php echo $simpleinterest; ?>">
            </div>
        </fieldset>
    </form>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $color=['white','green','red'];
    ?>
    <ol>
        <li><?php echo $color[0].', '.$color[1].', '.$color[2] ?></li>
        <?php sort($color); ?>
        <li>
            <ul>
                <?php for($i=0;$i<count($color);$i++){ ?>
                    <li>
                        <?php echo $color[$i] ?>
                    </li>
                <?php } ?>
            </ul>
        </li>
    </ol>
</body>
</html>
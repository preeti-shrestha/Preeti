<?php
    if(isset($_POST['btnSubmit'])){
        $err=[];
        if(isset($_FILES['img']['error']) && $_FILES['img']['error']==0 ){
            if($_FILES['img']['size']<1048576){
                $filetype=['image/png','image/jpeg'];
                if(in_array($_FILES['img']['type'], $filetype)){
                    if(move_uploaded_file($_FILES['img']['tmp_name'],'img/' . $_FILES['img']['name'])){
                        echo "File Upload Successful";
                    }else{
                        echo "File Upload Failed";
                    }
                }else{
                    $err['img']= "File type doesnot match";
                }
            }else{
                $err['img']= "File size cannot exceed 1MB";
            }
        }else{
            $err['img']= "File cannot be uploaded";
        }
        echo '<br />';
        echo $_FILES['img']['type'];
        echo '<br />';
        echo $_FILES['img']['size'];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Upload</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
        <fieldset>
            <legend>Image Upload</legend>
            <div class="err">
                <?php if(isset($err['img'])){
                    echo $err['img'];
                } ?>
            </div>
            <div>
                <label for="img">Image</label>
                <input type="file" name="img" id="img">
            </div>
            <button type="submit" name="btnSubmit">Submit</button>
        </fieldset>
    </form>
</body>
</html>
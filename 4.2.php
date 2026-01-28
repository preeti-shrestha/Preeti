<?php
    if(isset($_POST['btnSubmit'])){
        $err=[];
        if(isset($_FILES['cv']['error']) && $_FILES['cv']['error']==0 ){
            if($_FILES['cv']['size']<1048576){
                $filetype=['application/vnd.openxmlformats-officedocument.wordprocessingml.document','application/pdf'];
                if(in_array($_FILES['cv']['type'], $filetype)){
                    if(move_uploaded_file($_FILES['cv']['tmp_name'],'cv/' . $_FILES['cv']['name'])){
                        echo "File Upload Successful";
                    }else{
                        echo "File Upload Failed";
                    }
                }else{
                    $err['cv']= "File type doesnot match";
                }
            }else{
                $err['cv']= "File size cannot exceed 1MB";
            }
        }else{
            $err['cv']= "File cannot be uploaded";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Upload</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
        <fieldset>
            <legend>CV Upload</legend>
            <div class="err">
                <?php if(isset($err['cv'])){
                    echo $err['cv'];
                } ?>
            </div>
            <div>
                <label for="cv">CV</label>
                <input type="file" name="cv" id="cv">
            </div>
            <button type="submit" name="btnSubmit">Submit</button>
        </fieldset>
    </form>
</body>
</html>
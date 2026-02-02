<?php
print_r($_REQUEST);

$title =$_REQUEST["title"];
$description =$_REQUEST["description"];
$deadline =$_REQUEST["deadline"];
$errors =[];


if(["$title"]>20){
     $errors['title_error'] = "tiitle can not write more then 20 words?";
}
else if(empty($title)){
   $errors['title_error'] = "where is title?";
}

if(["$description"]>60){
     $errors['description_error'] = "where is description?";
}
else if(empty($description)){
     $errors['description_error'] = "where is description?";
}


?>

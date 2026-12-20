<?php

if(isset($_POST['name'])){

    $name = $_POST['name'];

    echo "welcome " . $name;

} else {
    echo "No name received!";
}

?>
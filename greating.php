<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <label for="name">enter your name</label>
        <input type="text" name="name" id="name">
        <br>
        <br>
        <input type="submit" name="submit" value="submit" class="btn">

        <br><br>
        <p id="display">

        </p>
    </form>

    <!-- <?php 

    if(isset($_POST['submit'])){
        $name= $_POST['name'];

    }
    ?> -->
</body>
</html>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(".btn").click(function(e){

    e.preventDefault();

    let name = $("#name").val();

    $.ajax({
        url: "process.php",
        type: "POST",
        data: {name: name},

        success: function(response){
            $("#display").text(response);
        }
    });

});
</script>
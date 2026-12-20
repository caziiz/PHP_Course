
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <input type="text" id="name">
    <br>
    <button class="btn">Click me</button>
    <p id="display"></p>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        $(".btn").click(function(){

            let name = $("#name").val();

            $("#display").text("Hello " + name);

        });
    </script>
</body>
</html>

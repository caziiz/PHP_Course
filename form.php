<?php

$errMsg = "";
$errFullname = "";
$errEmail = "";
$errBirthplace = "";
$errGender = "";
$errFaculty = "";
$errLanguages = "";

$english = "";
$amharic = "";
$french = "";
$arabic = "";

if (isset($_GET["languages"])) {
    foreach ($_GET["languages"] as $value) {
        if ($value == "English") $english = "checked";
        if ($value == "Amharic") $amharic = "checked";
        if ($value == "French") $french = "checked";
        if ($value == "Arabic") $arabic = "checked";
    }
}

if (isset($_GET["submit"])) {

    if (empty($_GET["fullname"])) {
        $errFullname = "Please fill in your full name.";
        $errMsg .= $errFullname;
    }

    if (empty($_GET["email"])) {
        $errEmail = "Please fill in your email.";
        $errMsg .= $errEmail;
    }

    if (empty($_GET["birthplace"])) {
        $errBirthplace = "Please fill in your place of birth.";
        $errMsg .= $errBirthplace;
    }

    if (empty($_GET["gender"])) {
        $errGender = "Please select your gender.";
        $errMsg .= $errGender;
    }

    if (empty($_GET["faculty"])) {
        $errFaculty = "Please select your faculty.";
        $errMsg .= $errFaculty;
    }

    if (empty($_GET["languages"])) {
        $errLanguages = "Please select at least one language.";
        $errMsg .= $errLanguages;
    }

    if (empty($errMsg)) {

        echo "<h2>Student Information</h2>";

        echo "Fullname: " . $_GET["fullname"] . "<br>";
        echo "Email: " . $_GET["email"] . "<br>";
        echo "Place of Birth: " . $_GET["birthplace"] . "<br>";

        if (!empty($_GET["gender"]))
            echo "Gender: " . $_GET["gender"] . "<br>";

        echo "Faculty: " . $_GET["faculty"] . "<br>";

        echo "Languages: ";
        if (isset($_GET["languages"])) {
            foreach ($_GET["languages"] as $value)
                echo "$value, ";
        }
        echo "<br>";

        echo "Comment: " . $_GET["comment"] . "<br>";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <!-- <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f7ff;
            margin: 0;
            padding: 30px;
        }

        form {
            max-width: 700px;
            margin: 30px auto;
            background: #fff;
            padding: 25px 30px;
            border: 1px solid #dfe8f5;
            border-radius: 14px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
        }

        h1 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 20px;
        }

        fieldset {
            border: 1px solid #d7e1f1;
            border-radius: 10px;
            padding: 18px;
            background: #fafcff;
        }

        legend {
            font-weight: bold;
            color: #1e3a8a;
            padding: 0 8px;
        }

        label {
            display: inline-block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #23395d;
        }

        input[type="text"],
        input[type="email"],
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 12px;
            border: 1px solid #c9d5ea;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 14px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        input[type="radio"],
        input[type="checkbox"] {
            margin-right: 6px;
        }

        input[type="submit"],
        input[type="reset"] {
            background: #1e3a8a;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            margin-right: 10px;
        }

        input[type="reset"] {
            background: #6b7280;
        }

        p {
            padding: 10px 12px;
            border-radius: 8px;
            margin: 0 0 15px 0;
        }

        p[style*="color:red"] {
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        h2 /{
            color: #1e3a8a;
        }
    </style> -->
</head>
<body>

<form method="get" action="">
    <h1>Student Registration</h1>

    <fieldset>
        <legend>Personal Info</legend>

        <label for="fullname">Full Name</label>
        <input type="text" id="fullname" name="fullname" value="<?php if (isset($_GET["fullname"])) echo $_GET["fullname"]; ?>">
        <?php if (!empty($errFullname)) { echo "<div style='color:red; font-size:13px; margin-bottom:8px;'>" . $errFullname . "</div>"; } ?><br>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php if (isset($_GET["email"])) echo $_GET["email"]; ?>">
        <?php if (!empty($errEmail)) { echo "<div style='color:red; font-size:13px; margin-bottom:8px;'>" . $errEmail . "</div>"; } ?><br>

        <label for="birthplace">Place of Birth</label>
        <input type="text" id="birthplace" name="birthplace" value="<?php if (isset($_GET["birthplace"])) echo $_GET["birthplace"]; ?>">
        <?php if (!empty($errBirthplace)) { echo "<div style='color:red; font-size:13px; margin-bottom:8px;'>" . $errBirthplace . "</div>"; } ?><br>

        <label>Gender</label><br>
        <input type="radio" name="gender" value="male" <?php if (isset($_GET["gender"]) && $_GET["gender"] == "male") echo 'checked'; ?>> Male
        <input type="radio" name="gender" value="female" <?php if (isset($_GET["gender"]) && $_GET["gender"] == "female") echo 'checked'; ?>> Female
        <?php if (!empty($errGender)) { echo "<div style='color:red; font-size:13px; margin-top:6px; margin-bottom:8px;'>" . $errGender . "</div>"; } ?><br>

        <label for="faculty">Faculty</label>
        <select name="faculty" id="faculty">
            <option value="" <?php if (empty($_GET["faculty"])) echo 'selected'; ?>>-- Select Faculty --</option>
            <option value="computer" <?php if (isset($_GET["faculty"]) && $_GET["faculty"] == "computer") echo 'selected'; ?>>Computer IT</option>
            <option value="engineering" <?php if (isset($_GET["faculty"]) && $_GET["faculty"] == "engineering") echo 'selected'; ?>>Engineering</option>
            <option value="health" <?php if (isset($_GET["faculty"]) && $_GET["faculty"] == "health") echo 'selected'; ?>>Health</option>
        </select>
        <?php if (!empty($errFaculty)) { echo "<div style='color:red; font-size:13px; margin-bottom:8px;'>" . $errFaculty . "</div>"; } ?><br>

        <label>Languages</label><br>
        <input type="checkbox" name="languages[]" value="English" <?php echo $english; ?>> English
        <input type="checkbox" name="languages[]" value="Amharic" <?php echo $amharic; ?>> Amharic
        <input type="checkbox" name="languages[]" value="French" <?php echo $french; ?>> French
        <input type="checkbox" name="languages[]" value="Arabic" <?php echo $arabic; ?>> Arabic
        <?php if (!empty($errLanguages)) { echo "<div style='color:red; font-size:13px; margin-top:6px; margin-bottom:8px;'>" . $errLanguages . "</div>"; } ?><br>
    </fieldset>
    <br>

    <label for="comment">Comment</label><br>
    <textarea id="comment" name="comment" rows="4" cols="40" placeholder="Write your comment here..."><?php if (isset($_GET["comment"])) echo $_GET["comment"]; ?></textarea><br>

    <input type="submit" name="submit" value="Register">
    <input type="reset" name="reset" value="Clear"><br>
</form>

</body>
</html>
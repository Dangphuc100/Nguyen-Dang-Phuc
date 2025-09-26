<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>task 2 PHP</title>
</head>
<body>
    <?php
        $month = date("F");
        if ($month == "August") {
            echo "It's August, so it's really hot.";
        } else {
            echo "Not August, so at least not in the peak of the heat.";
        }
    ?>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Calculator Form</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h2>Calculator (Add / Subtract / Multiply / Divide)</h2>
    <form action="" method="post">
        <label>Value 1: </label>
        <input type="text" name="val1"><br><br>

        <label>Value 2: </label>
        <input type="text" name="val2"><br><br>

        <input type="radio" name="calc" value="add" checked> Add<br>
        <input type="radio" name="calc" value="sub"> Subtract<br>
        <input type="radio" name="calc" value="mul"> Multiply<br>
        <input type="radio" name="calc" value="div"> Divide<br><br>

        <input type="submit" value="Calculate">
    </form>
</body>
</html>

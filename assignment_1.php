<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>assignment operations</h2>
    <?php
    $a=7;
    $b=7;
    
    echo "addition:".($a+$b)."<br>";
    echo "subtration:".($a-$b)."<br>";
    echo "muliplication:".($a*$b)."<br>";
    echo "division:".($a/$b)."<br>";
    echo "Hello, World!";
    ?>
</body>
</html>
<hr>
<!------------------------------------------------------------------------------------------>
<hr>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>HMM</h2>
    <?php
   for($i=1;$i<=7;$i++)
    echo "$i:hmmm...<br>";
    ?>
</body>
</html>
<hr>
<!------------------------------------------------------------------------------------------>
<hr>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>assignment operations</h2>
    <form action="assignment_1.php" method="get">
        <lable for  = "$c"> enter your first number </lable> <br>
        <input type = "number" name="c" id="c"><br>
        <lable for  = "$d">enter your second number</lable><br>
        <input type = "number" name="d" id="d"><br>
        <input type="submit" value="submit">
    </form>
    <?php
   $c=$_GET['c'];
   $d=$_GET['d'];
  
$max=($c>$d)?$c:$d;
echo " maximum number is $max";
    ?>
</body>
</html>
<hr>
<!------------------------------------------------------------------------------------------>
<hr>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>pre-post increment</h2>
    <form action="assignment_1.php" method="get">
        <label for="$e" >enter your number</label> 
        <input type="number" name="e" id="e">
        <input type="submit" value="submit">
    </form>
         
    <?php
    $e=$_GET['e'];
    echo "your number is $a<br>";
    echo "pre-increment (++e)=".++$e."<br>";
     echo "post-increment (e++)=".$e++."<br>";
     echo "post-increment (e++)=".$e."<br>";
    ?>
</body>
</html>



<?php
$result = '';
if(isset($_POST["calculate"])) {
    $num1 = htmlspecialchars($_POST["num1"]);
    $num2 = htmlspecialchars($_POST["num2"]);
    $operator = htmlspecialchars($_POST["operator"]);

    // validasi
    if(is_numeric($num1) && is_numeric($num2)) {
        switch ($operator){
            case "add":
                $result = $num1 + $num2;
            break;
            
            case "subtract" :
                 $result = $num1 - $num2;
            break;

            case "multiply" :
                 $result = $num1 * $num2;
            break;

            case "devide" :
               // if($num2 != 0 ) {
                 //    $result = $num1 + $num2;
                //}else {
                //$result = "error : pembagian dengan nol tidak diperbolehkan";           
                //}
                // ternaty expresion

                $num2 !=0 ? $result = $num1 /
                 $num2 : $result = "error : pembagian dengan nol tidak diperbolehkan";  
                break;
        }
    }else{
        $result = " angka tidak valid";
    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>calkulator</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="calkulator-container">
        <h1>calkulator sederhana</h1>

        <form action="index.php" class="calculator-form" method="post">
            <input type="text" name="num1" id="num1" placeholder="angka" value="<?php echo isset($_POST['num1'])? $_POST['num1'] : '' ?>">
            <input type="text" name="num2" id="num2" placeholder="angka kedua" value="<?= isset($_POST['num2'])? $_POST['num2'] : '' ?>">

            <select name="operator" class="operator" id="operator">
                <option <?=  isset($_POST ['operator']) && $_POST ['operator'] == 'add' ? "selected": ""  ?> value="add">tambah</option>
                <option <?=  isset($_POST ['operator']) && $_POST ['operator'] == 'subtract' ? "selected": ""  ?> value="subtract">kurang</option>
                <option  <?=  isset($_POST ['operator']) && $_POST ['operator'] == 'multiply' ? "selected": ""  ?> value="multiply">kali</option>
                <option <?=  isset($_POST ['operator']) && $_POST ['operator'] == 'devide' ? "selected": ""  ?> value="devide">bagi</option>
            </select>

            <button type="submit" name="calculate" class="calc-btn">hitung</button>
        </form>
        <div class="result">Result :  <?= htmlspecialchars($result)  ?> </div>
    </div>
</body>

</html>
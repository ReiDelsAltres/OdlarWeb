<!doctype html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OdlarWeb</title>
    <link rel="stylesheet" href="Stheme.css">
    <link rel="stylesheet" href="Snavs.css">
    <link rel="stylesheet" href="SBody.css">
    <script src="source/nav.js" defer></script>
</head>

<body>
    <!--OTHEEEER-->
    <?php
    function addNums($firstnum, $secondnum)
    {
        $result = $firstnum + $secondnum;
        return $result;
    }
    function myMessage()
    {
        echo "Hello, World!";
    }
    ?>

    <div class="navbar" id="menu">
        <a id="logo" class="navs-logo" href="index.html">
            <img src="/assets/logo.png" width="35" height="35" alt="Logo">
            <span id="logo-text">Главная</span>
        </a>
    </div>
    <div class="page">
        <div>
            firstNum: 8;
            secondNum: 3;
            <div style="display: block; width: 200px; border: 1px solid red;">
                <?php
                echo addNums(8, 3);
                ?>
            </div>
        </div>
        -----------------------------
        <br></br>
        <?php
        echo myMessage();
        ?>
        <br></br>
        -----------------------------
        <form method="POST">
            <div style="display: flex; flex-direction: column; gap: 2px;">
                <div>Firstnum: <input style="margin-left: 23px;" name="firstnum" type="number" required></div>
                <div>Secondnum: <input style="margin-left: 1px;" name="secondnum" type="number" required></div>
            </div>
            <button style="margin-left: 99px; width: 185px;" name="submit" type="submit">Send</button>
        </form>
        <div style="display: flex; height: 40px; width: 282px; border: 1px solid black; background-color: white; margin-top: 2px;">
            <div style="margin:auto; text-align: start; margin-left: 5px; width: 10px;"> Result:</div>
            <div style="margin:auto; text-align: center;">
                <?php
                $name = $_POST["firstnum"];
                $surename = $_POST["secondnum"];
                echo addNums($name, $surename);
                ?>
            </div>
        </div>
    </div>
</body>

</html>
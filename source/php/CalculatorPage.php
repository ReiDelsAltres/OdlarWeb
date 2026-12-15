<!doctype html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OdlarWeb</title>
    <link rel="stylesheet" href="/Stheme.css">
    <link rel="stylesheet" href="/Snavs.css">
    <link rel="stylesheet" href="/SBody.css">
    <link rel="stylesheet" href="/SForest.css?v=2">
    <link rel="stylesheet" href="/SComponents.css">
    <link rel="stylesheet" href="/SCalculator.css">
    <script src="/source/forest.js?v=2" defer></script>
    <script src="/source/nav.js" defer></script>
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

    <nav class="navbar" id="menu" aria-label="Основное меню">
        <a id="logo" class="navs-logo" aria-label="ForeSTore — главная" href="/index.html">
            <img src="/assets/logo.png" width="35" height="35" alt="">
            <span>ForeSTore</span>
        </a>
    </nav>
    <div class="page calculator-page">
        <div>
            firstNum: 8;
            secondNum: 3;
            <div class="calculator-example">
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
            <div class="calculator-fields">
                <div>Firstnum: <input name="firstnum" type="number" required></div>
                <div>Secondnum: <input name="secondnum" type="number" required></div>
            </div>
            <button class="calculator-submit" name="submit" type="submit">Send</button>
        </form>
        <div class="calculator-result">
            <span>Result:</span>
            <span>
                <?php
                $name = $_POST["firstnum"];
                $surename = $_POST["secondnum"];
                echo addNums($name, $surename);
                ?>
            </span>
        </div>
    </div>
</body>

</html>

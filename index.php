<?php
if (isset($_POST["submit"])) {
    $_SESSION['CLASSIC_ESPRESSO'] = $_POST['CLASSIC_ESPRESSO'];
    $_SESSION['FRAPPUCCINO'] = $_POST['FRAPPUCCINO'];
    $_SESSION['NON_COFFEE'] = $_POST['NON_COFFEE'];
    $_SESSION['ADD_ONS'] = $_POST['ADD_ONS'];
    $_SESSION['SNACKS'] = $_POST['SNACKS'];

    //Same Variable as
    classicEspresso();
    frappuccino();
    nonCoffee();
    addOns();
    snacks();
    TOTAL();
}

function classicEspresso(): void
{
    switch ($_SESSION['CLASSIC_ESPRESSO']) {
        case 'Spanish Latte':
            $_SESSION['classic_espresso-cost'] = '90';
            break;
        case 'Caramel Macchiato':
            $_SESSION['classic_espresso-cost'] = '100';
            break;
        case 'Salted Caramel':
            $_SESSION['classic_espresso-cost'] = '110';
            break;
        case 'Dark Mocha Latte':
            $_SESSION['classic_espresso-cost'] = '100';
            break;
        case 'Americano':
            $_SESSION['classic_espresso-cost'] = '120';
            break;

        default:
            $_SESSION['classic_espresso-cost'] = 0;
            break;
    }
}
function frappuccino(): void
{
    switch ($_SESSION['FRAPPUCCINO']) {
        case 'Java Chip':
            $_SESSION['frappuccino-cost'] = '130';
            break;
        case 'Caramel Macchiato':
            $_SESSION['frappuccino-cost'] = '130';
            break;
        case 'Dark Mocha':
            $_SESSION['frappuccino-cost'] = '120';
            break;
        case 'Chocolate Chip':
            $_SESSION['frappuccino-cost'] = '120';
            break;
        case 'Pure Matcha Cream':
            $_SESSION['frappuccino-cost'] = '140';
            break;
        default:
            $_SESSION['frappuccino-cost'] = 0;
            break;
    }
}
function nonCoffee(): void
{
    switch ($_SESSION['NON_COFFEE']) {
        case 'Matcha Milk':
            $_SESSION['non_coffee-cost'] = '100';
            break;
        case 'Nutella Milk':
            $_SESSION['non_coffee-cost'] = '120';
            break;
        case 'Hot Matcha':
            $_SESSION['non_coffee-cost'] = '100';
            break;
        case 'Oreo Milk':
            $_SESSION['non_coffee-cost'] = '110';
            break;
        case 'White Hot Chocolate':
            $_SESSION['non_coffee-cost'] = '120';
            break;
        default:
            $_SESSION['non_coffee-cost'] = 0;
            break;
    }
}
function addOns(): void
{
    switch ($_SESSION['ADD_ONS']) {
        case 'Espresso Shot':
            $_SESSION['add_ons-cost'] = '30';
            break;
        case 'Whip Cream':
            $_SESSION['add_ons-cost'] = '20';
            break;
        case 'Choco Chip':
            $_SESSION['add_ons-cost'] = '20';
            break;
        case 'Sea Salt Foam':
            $_SESSION['add_ons-cost'] = '20';
            break;
        case 'Syrup':
            $_SESSION['add_ons-cost'] = '20';
            break;
        default:
            $_SESSION['add_ons-cost'] = 0;
            break;
    }
}
function snacks(): void
{
    switch ($_SESSION['SNACKS']) {
        case 'Plain Fries':
            $_SESSION['snacks-cost'] = '90';
            break;
        case 'Nachos':
            $_SESSION['snacks-cost'] = '130';
            break;
        case 'Cheese Sticks':
            $_SESSION['snacks-cost'] = '50';
            break;
        case 'Chicken Poppers':
            $_SESSION['snacks-cost'] = '150';
            break;
        case 'Chicken Fingers':
            $_SESSION['snacks-cost'] = '160';
            break;
        default:
            $_SESSION['snacks-cost'] = 0;
            break;
    }
}
//Total Function
function TOTAL()
{
    $_SESSION['TOTAL'] = $_SESSION['classic_espresso-cost'] + $_SESSION['frappuccino-cost'] + $_SESSION['non_coffee-cost'] + $_SESSION['add_ons-cost'] + $_SESSION['snacks-cost'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riosora, Cyra Mae</title>
</head>

<body>
    <center>
        <div style="background-color: red; margin:20px; padding: 10px;">
            <div style="text-align: center; margin-bottom: 30px;">
                <p style="color: #ccc; font-size: 0.85em; letter-spacing: 2px; margin: 5px 0;">COFFEE SHOP</p>
            </div>

          
            <h1>Menu Order</h1>
            <br>

            <table border="1px" style="background-color: white;">
                <thead>
                    <th>Classic Espresso</th>
                    <th>Frappuccino</th>
                    <th>Non Coffee</th>
                    <th>Add Ons</th>
                    <th>Snacks</th>
                </thead>

                <tbody>
                    <form method="post">
                        <?php

                        $CLASSIC_ESPRESSO = array('Spanish Latte', 'Caramel Macchiato', 'Salted Caramel', 'Dark Mocha Latte', 'Americano');
                        $FRAPPUCCINO = array('Java Chip', 'Caramel Macchiato', 'Dark Mocha', 'Chocolate Chip', 'Pure Matcha Cream');
                        $NON_COFFEE = array('Matcha Milk', 'Nutella Milk', 'Hot Matcha', 'Oreo Milk', 'White Hot Chocolate');
                        $ADD_ONS = array('Espresso Shot', 'Whip Cream', 'Choco Chip', 'Sea Salt Foam', 'Syrup');
                        $SNACKS = array('Plain Fries', 'Nachos', 'Cheese Sticks', 'Chicken Poppers', 'Chicken Fingers');


                        for ($i = 0; $i <= 4; $i++) {
                            echo '<tr>';

                            echo '<td><input type="radio" name="CLASSIC_ESPRESSO" id="classic_espresso-' . $CLASSIC_ESPRESSO[$i] . '" value="' . $CLASSIC_ESPRESSO[$i] . '"> <label for="classic_espresso-' . $CLASSIC_ESPRESSO[$i] . '">' . $CLASSIC_ESPRESSO[$i] . '</label></td>';
                            //classic espresso

                            echo '<td><input type="radio" name="FRAPPUCCINO" id="frappuccino-' . $FRAPPUCCINO[$i] . '" value="' . $FRAPPUCCINO[$i] . '"> <label for="frappuccino-' . $FRAPPUCCINO[$i] . '">' . $FRAPPUCCINO[$i] . '</label></td>';
                            //frappuccino

                            echo '<td><input type="radio" name="NON_COFFEE" id="non_coffee-' . $NON_COFFEE[$i] . '" value="' . $NON_COFFEE[$i] . '"> <label for="non_coffee-' . $NON_COFFEE[$i] . '">' . $NON_COFFEE[$i] . '</label></td>';
                            //non coffee

                            echo '<td><input type="radio" name="ADD_ONS" id="add_ons-' . $ADD_ONS[$i] . '" value="' . $ADD_ONS[$i] . '"> <label for="add_ons-' . $ADD_ONS[$i] . '">' . $ADD_ONS[$i] . '</label></td>';
                            //add ons

                            echo '<td><input type="radio" name="SNACKS" id="snacks-' . $SNACKS[$i] . '" value="' . $SNACKS[$i] . '"> <label for="snacks-' . $SNACKS[$i] . '">' . $SNACKS[$i] . '</label></td>';
                            //snacks

                            echo '</tr>';
                        }
                        ?>

                </tbody>
            </table>
            <br>
            <!-- Submit  -->
            <input type="submit" name="submit">
            </form>

            <hr>

            <!-- Labels -->
            <label for="classic_espresso">CLASSIC ESPRESSO:</label>
            <input type="text" id="classic_espresso" value="<?= $_SESSION['CLASSIC_ESPRESSO'] . ' - ₱ ' . $_SESSION['classic_espresso-cost'] ?>" disabled>
            <br>

            <label for="frappuccino">FRAPPUCCINO:</label>
            <input type="text" id="frappuccino" value="<?= $_SESSION['FRAPPUCCINO'] . ' - ₱ ' . $_SESSION['frappuccino-cost'] ?>" disabled>
            <br>

            <label for="non_coffee">NON COFFEE:</label>
            <input type="text" id="non_coffee" value="<?= $_SESSION['NON_COFFEE'] . ' - ₱ ' . $_SESSION['non_coffee-cost'] ?>" disabled>
            <br>

            <label for="add_ons">ADD ONS:</label>
            <input type="text" id="add_ons" value="<?= $_SESSION['ADD_ONS'] . ' - ₱ ' . $_SESSION['add_ons-cost'] ?>" disabled>
            <br>
            <label for="snacks">SNACKS:</label>
            <input type="text" id="snacks" value="<?= $_SESSION['SNACKS'] . ' - ₱ ' . $_SESSION['snacks-cost'] ?>" disabled>
            <br>


            <hr>

            <label for="total">TOTAL COST:</label>
            <input type="text" id="total" value="<?= '₱' . $_SESSION['TOTAL'] ?>" disabled>



            <style>
                 * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 50%, #0f1420 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 20px;
        }

        center > div {
            background: rgba(15, 20, 32, 0.4) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1.5px solid rgba(168, 213, 247, 0.25);
            border-radius: 30px;
            box-shadow: 0 8px 32px 0 rgba(20, 50, 90, 0.3), inset 0 1px 1px rgba(255, 255, 255, 0.1), 0 0 60px 0 rgba(84, 153, 217, 0.1);
            max-width: 1100px;
            margin: 20px auto !important;
            padding: 50px !important;
            position: relative;
            overflow: hidden;
        }

        center > div::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle at center, rgba(84, 153, 217, 0.15), transparent);
            border-radius: 50%;
            filter: blur(60px);
            pointer-events: none;
        }

        center > div::after {
            content: '';
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle at center, rgba(84, 153, 217, 0.1), transparent);
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
        }

        h1 {
            color: #c9d9e8;
            font-weight: 400;
            letter-spacing: 2px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        table {
            width: 100%;
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(84, 153, 217, 0.25) !important;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.05);
            border-collapse: collapse;
            position: relative;
            z-index: 1;
        }

        thead th {
            background: linear-gradient(180deg, rgba(84, 153, 217, 0.2), rgba(50, 100, 150, 0.2));
            color: #a8d5f7;
            padding: 15px 12px;
            border-bottom: 2px solid rgba(84, 153, 217, 0.3);
            font-weight: 600;
            letter-spacing: 1px;
            text-align: left;
            text-transform: uppercase;
            font-size: 0.9em;
        }

        tbody td {
            padding: 15px;
            border: 1px solid rgba(84, 153, 217, 0.15) !important;
            background: rgba(255, 255, 255, 0.02);
            color: #d4dce8;
            transition: all 0.3s ease;
        }

        tbody tr:hover td {
            background: rgba(84, 153, 217, 0.08);
            transition: background 0.3s ease;
            border-color: rgba(84, 153, 217, 0.3);
        }

        input[type="radio"] {
            accent-color: #5499d9;
            cursor: pointer;
            margin-right: 8px;
            width: 16px;
            height: 16px;
        }

        label {
            color: #d4dce8;
            cursor: pointer;
            font-weight: 400;
            transition: color 0.2s ease;
        }

        label:hover {
            color: #9bc3e8;
        }

        input[type="text"] {
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(84, 153, 217, 0.4) !important;
            color: #9bc3e8;
            padding: 12px 15px;
            border-radius: 8px;
            font-weight: 500;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            margin-left: 10px;
            font-size: 14px;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, rgba(84, 153, 217, 0.5), rgba(50, 100, 150, 0.5));
            border: 2px solid rgba(84, 153, 217, 0.6);
            color: #fff;
            padding: 14px 35px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            letter-spacing: 1.5px;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(84, 153, 217, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.2);
            margin-top: 20px;
            text-transform: uppercase;
            font-size: 0.95em;
            position: relative;
            z-index: 1;
        }

        input[type="submit"]:hover {
            background: linear-gradient(135deg, rgba(100, 170, 230, 0.7), rgba(70, 120, 170, 0.7));
            border-color: rgba(150, 200, 255, 0.8);
            box-shadow: 0 8px 25px rgba(84, 153, 217, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        input[type="submit"]:active {
            transform: translateY(0);
        }

        hr {
            border: none;
            border-top: 1px solid rgba(84, 153, 217, 0.25);
            margin: 25px 0;
            position: relative;
            z-index: 1;
        }

        .form-group {
            margin-top: 12px;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .form-group label {
            display: inline-block;
            min-width: 140px;
            color: #9bc3e8;
            font-weight: 500;
            margin-right: 10px;
        }

        .form-group input[type="text"] {
            margin-left: 0;
        }

        #total {
            color: #5fe3d0 !important;
            font-weight: 700 !important;
        }
            </style>
        </div>
    </center>
</body>

</html>
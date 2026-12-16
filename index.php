<?php
date_default_timezone_set("Asia/Manila");



$json_check = file_get_contents("borrowers.json");
$npw = json_decode($json_check, true);

function inPut($npw) {
    $json_d = json_encode($npw, JSON_PRETTY_PRINT);
    file_put_contents("borrowers.json", $json_d);
}


function addInterest($amount, $percent, $period) {
    $mon = 12;
    $yer = 1;

    $interest = 0;
    if ($period == "yearly") {
        $interest = $amount * ($percent / 100) * $yer;
    }else{
        $interest = $amount * ($percent / 100) * $mon;
    }

    return round($amount + $interest, 2);
}

if (!is_array($npw)) {
    $npw = [];
}

$message = "";
$total = 0;

if (isset($_POST["action"])) {

    $name = trim($_POST["name"]);
    $amount = (float)$_POST["amount"];
    $percent = (float)$_POST["percent"];
    $period = $_POST["period"];

    if (!empty($name) && $amount > 0) {
        if (!isset($npw[$name])) {
            if ($percent > 0) {
                $amount = addInterest($amount, $percent, $period);
                $message = "Added! Total with {$percent}% ({$period}) interest: ₱{$amount}";
            } else {
                $message = "Added!";
            }

            $npw[$name] = $amount;
            inPut($npw);
        } else {
            $message = "this user already exists, please try again";
        }
    } else {
        $message = "please enter a valid name or amount";
    }
}

elseif (isset($_POST["action1"])) {

    $name = trim($_POST["name"]);
    $amount = (float)$_POST["amount"];

    if (!empty($name) && $amount > 0) {
        if (isset($npw[$name])) {
            $message = "Updated!";
            $p =  $npw[$name];
            $p = $p + $amount;
            $npw[$name] = $p;
            inPut($npw);
        } else {
            $message = "this user is doesn't exists, please click the add button";
        }
    } else {
        $message = "please enter a valid name or amount";
    }
}

elseif (isset($_POST["action2"])) {

    $name = trim($_POST["name"]);
    $amount = (float)$_POST["amount"];

    if (!empty($name) && $amount > 0) {
        if (isset($npw[$name])) {
            $value = $npw[$name];

            if (!($amount > $value)) {
                $r = round($value - $amount, 2);
                $message = "{$value} - {$amount} remaining debt: {$r}";
                $npw[$name] = $r;
                inPut($npw);

                if ($r == 0) {
                    unset($npw[$name]);
                    inPut($npw);
                    $message = "{$message}<br>since {$name} already paid off its debt, then {$name} will automatically be removed from this program";
                }
            } else {
                $message = "the amount you have entered exceeds to the debt amount, <b>{$name}</b> have only debt of <b>P{$value}</b>";
            }
        } else {
            $message = "you entered that doesn't exists in this program, please add that person first";
        }
    } else {
        $message = "please enter a valid name or amount";
    }
}

elseif (isset($_POST["action3"])) {
    $total = 0;
    foreach ($npw as $key => $value) {
        $total = $total + $value;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debt Management System</title>
    <link rel="stylesheet" href="style.css?v=4">
</head>

<body>
    <header class="topbar">
        <div class="topbar-inner">
            <div class="brand">
                <h1>Debt Management System</h1>
            </div>
            <a href="index.php" class="reset-link">Reset View</a>
        </div>
    </header>

    <div class="page">
        <div class="workspace">
            <div class="pane pane-form">
                <div class="pane-header">
                    <h2 class="pane-title">Manage Debt</h2>
                </div>

                <form action="index.php" method="POST">
                    <div class="form-group">
                        <label for="name">Borrower Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter borrower name">
                    </div>

                    <div class="form-group">
                        <label for="amount">Amount</label>
                        <div class="input-group">
                            <span class="input-addon">₱</span>
                            <input type="number" step="0.01" id="amount" name="amount" placeholder="0.00">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="label-row">
                            <label for="percent">Interest Rate</label>
                            <span class="field-hint">Optional</span>
                        </div>
                        <div class="row">
                            <select name="period">
                                <option value="monthly">Monthly</option>
                                <option value="yearly">Yearly</option>
                            </select>
                            <div class="input-group">
                                <input type="text" id="percent" name="percent" placeholder="0">
                                <span class="input-addon input-addon-right">%</span>
                            </div>
                        </div>
                    </div>

                    <div class="actions">
                        <button type="submit" name="action" class="btn btn-primary">Add New Borrower</button>

                        <div class="btn-row">
                            <button type="submit" name="action1" class="btn btn-secondary">Update Borrower's debt</button>
                            <button type="submit" name="action2" class="btn btn-secondary">Payment</button>
                        </div>

                        <div class="actions-footer">
                            <button type="submit" name="action3" class="btn btn-ghost">View all borrowers and the total</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="pane pane-records">
                <div class="pane-header">
                    <h2 class="pane-title">Records &amp; Result</h2>
                </div>

                <?php
                if (!empty($message)) {
                    echo "<div class='message-box'>{$message}</div>";
                }

                if (isset($_POST["action3"])) {
                    if (empty($npw)) {
                        echo "<div class='empty-state'><p class='empty-title'>No borrowers recorded yet</p><p class='empty-desc'>Add a borrower using the form to start tracking balances.</p></div>";
                    } else {
                        echo "<div class='table-wrap'>";
                        echo "<table class='debt-table'>";
                        echo "<thead><tr><th>Borrower</th><th class='col-amount'>Balance</th></tr></thead>";
                        echo "<tbody>";

                        foreach ($npw as $key => $value) {
                            echo "<tr><td>{$key}</td><td class='col-amount'>₱{$value}</td></tr>";
                        }

                        echo "</tbody>";
                        echo "</table>";
                        echo "<div class='total-bar'>";
                        echo "<span class='total-label'>Total Outstanding</span>";
                        echo "<strong class='total-value'>₱{$total}</strong>";
                        echo "</div>";
                        echo "</div>";
                    }
                }

                if (empty($message) && !isset($_POST["action3"])) {
                    echo "<div class='empty-state'><p class='empty-title'>No action yet</p><p class='empty-desc'>Fill out the form on the left or click View all borrowers and the total.</p></div>";
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>
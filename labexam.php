<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Lab Exam</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: #5f78a1;
        }

        .quest-card {
            border-radius: 16px;
        }

        .btn-quest:hover {
            transform: translateY(-1px);
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card shadow">
                    <div class="card-body">
                        <h2 style="text-align: center;">Eco-Friendly Electric Bill App</h2>

                        <?php
                        $error = $name = $type = $usage = $rate = $total = "";
                        if ($_SERVER["REQUEST_METHOD"] === "POST") {
                            $name = trim($_POST["name"] ?? "");
                            $prev = $_POST["prev"] ?? null;
                            $curr = $_POST["curr"] ?? null;
                            $type = $_POST["type"] ?? "Residential";

                            if ($name === "" || $prev === null || $curr === null) {
                                $error = "Please fill in all fields.";
                            } else {
                                $prev = (float)$prev;
                                $curr = (float)$curr;

                                if ($curr < $prev) {
                                    $error = "Current reading cannot be lower than previous.";
                                } else {
                                    $usage = $curr - $prev;
                                    if ($usage > 200) {
                                        $rate = 15.00;
                                    } else {
                                        $rate = 10.00;
                                    }
                                    $base = $usage * $rate;
                                    $surcharge = $type === "Commercial" ? 500.00 : 0.00;
                                    $total = $base + $surcharge;
                                }
                            }
                        }
                        ?>  

                        <form method="POST" action="">
                            <label for="consumerName" class="form-label">Consumer Name:</label>
                            <input id="consumerName" name="name" type="text" class="form-control" placeholder="Type your name..." value="<?php echo htmlspecialchars($name); ?>" />

                            <label for="previousReading" class="form-label">Previous Reading (kWh):</label>
                            <input id="previousReading" name="prev" type="number" class="form-control" placeholder="Type your Previous Reading..." value="<?php echo htmlspecialchars($_POST['prev'] ?? ''); ?>" />

                            <label for="currentReading" class="form-label">Current Reading (kWh):</label>
                            <input id="currentReading" name="curr" type="number" class="form-control" placeholder="Type your Current Reading..." value="<?php echo htmlspecialchars($_POST['curr'] ?? ''); ?>" />

                            <label for="customerType" class="form-label">Customer Type:</label>
                            <select id="customerType" name="type" class="form-select">
                                <option value="Residential">Residential</option>
                                <option value="Commercial">Commercial</option>
                            </select>

                            <button id="submitBtn" class="btn btn-primary w-100 mt-2 btn-quest">Calculate Bill</button>
                        </form>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger mt-3"><?php echo $error; ?></div>
                        <?php elseif (!empty($total)): ?>
                            <div class="alert alert-success mt-3">
                                <p><strong>Consumer Name:</strong> <?php echo htmlspecialchars($name); ?></p>
                                <p><strong>Customer Type:</strong> <?php echo htmlspecialchars($type); ?></p>
                                <p><strong>Usage:</strong> <?php echo $usage; ?> kWh</p>
                                <p><strong>Rate per kWh:</strong> ₱<?php echo number_format($rate, 2); ?></p>
                                <p><strong>Total Bill:</strong> ₱<?php echo number_format($total, 2); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
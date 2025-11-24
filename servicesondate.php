<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Поиск</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="styleform.css">
    <link rel="stylesheet" href="showstyle.css">
    <style>
        .search-container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 32px;
            margin: 32px 0;
        }

        .search-form {
            background-color: transparent;
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="search-container">
            <div class="search-form">
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
                    <h2>Услуги стоматологии</h2>
                    <label>
                        <span>Введите дату посещения стоматологии</span>
                        <input type="date" name="date" id="date" required>
                    </label>
                    <button type="submit">OK</button>
                </form>
            </div>
            <div class="result-cards">
                <?php
                if (isset($_POST['date'])) {
                    $date = date_create($_POST['date']);
                    $date = date_format($date, 'Y-m-d');

                    include "conection.php";

                    $sql = "SELECT * FROM patient INNER JOIN services ON patient.PatientCode = services.PatientCode
                            WHERE services.ServiceDate = '$date'";
                    $result = $conn->query($sql);

                    $total = 0;

                    if ($result->num_rows > 0) {
                        echo "<table class='table table-hover'>
                            <thead>
                                <tr>
                                    <th><i class='fas fa-user'></i> Фамилия</th>
                                    <th><i class='fas fa-user'></i> Имя</th>
                                    <th><i class='fas fa-envelope'></i> Почта</th>
                                    <th><i class='fas fa-phone'></i> Телефон</th>
                                    <th><i class='fas fa-calendar-alt'></i> Дата рождения</th>
                                </tr>
                            </thead>
                            <tbody>";
                        while ($row = $result->fetch_assoc()) {
                            $total += $row["ServiceTax"];
                            
                            echo "<tr>
                                <td>{$row["PatientSurname"]}</td>
                                <td>{$row["PatientName"]}</td>
                                <td>{$row["Email"]}</td>
                                <td>{$row["Telefon"]}</td>
                                <td>{$row["DateOfBirth"]}</td>
                            </tr>";
                        }
                        echo "<tr>
                                <th>Общий доход: </th>
                                <td colspan='4'>$total лей</td>
                            </tr>
                            </tbody></table>";
                    } else {
                        echo "<div class='no-results'>
                            Нет пациентов, которые воспользовались услугами стоматологии в этот день
                        </div>";
                    }
                    $conn->close();
                }
                ?>
            </div>
        </div>
        <a href='main.html' class='back-button'>
            <i class='fas fa-arrow-left'></i>
            Вернуться на главное меню
        </a>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Затраты пациентов</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="showstyle.css">
</head>
<body>
    <div class="container mt-5">
        <h3 class="mb-4">Общая сумма затрат для каждого пациента (если в течении года пациент обращается повторно, то ему предоставляется скидка 5%)</h3>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th><i class="fas fa-user"></i> Фамилия</th>
                    <th><i class="fas fa-user"></i> Имя</th>
                    <th><i class="fas fa-money-bill-alt"></i> Общая сумма затрат</th>
                    <th><i class="fas fa-money-bill-alt"></i> Цена со скидкой</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include "conection.php";

                $sql = "SELECT patient.PatientCode, PatientSurname, PatientName, SUM(ServiceTax) AS TotalCost, COUNT(services.PatientCode) AS CountVisit, MAX(ServiceDate) AS LastVisit
                        FROM patient INNER JOIN services ON patient.PatientCode = services.PatientCode
                        GROUP BY patient.PatientCode";
                $result = $conn->query($sql);

                $current_year = date('Y');

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $total = $row["TotalCost"];
                        $count = (int)$row["CountVisit"];
                        $last_visit = date('Y', strtotime($row['LastVisit']));

                        echo "<tr>
                        <td>{$row["PatientSurname"]}</td>
                        <td>{$row["PatientName"]}</td>
                        <td>$total лей</td>";
                        if ($count > 1 && ($current_year - $last_visit) <= 1)
                            echo "<td>" . $total * 0.95. " лей". "</td>";
                        else echo "<td></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<div class='info'>
                        <div class='no-results'>Ошибка</div>
                </div>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
        <a href='main.html' class='back-button'>
            <i class='fas fa-arrow-left'></i>
            Вернуться на главное меню
        </a>
    </div>
</body>
</html>
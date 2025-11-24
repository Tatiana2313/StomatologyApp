<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Услуги</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="showstyle.css">
</head>
<body>
    <div class="container my-5">
        <h2 class="mb-4">Стоматологические услуги</h2>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th><i class="fas fa-tooth"></i> Название услуги</th>
                    <th><i class="fas fa-user"></i> Фамилия</th>
                    <th><i class="fas fa-user"></i> Имя</th>
                    <th><i class="fas fa-money-bill-alt"></i> Цена</th>
                    <th><i class="fas fa-calendar-alt"></i> Дата</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include "conection.php";

                $sql = "SELECT PatientSurname, PatientName, ServiceName, ServiceTax, ServiceDate 
                        FROM patient INNER JOIN services ON patient.PatientCode = services.PatientCode";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                        <td>{$row["ServiceName"]}</td>
                        <td>{$row["PatientSurname"]}</td>
                        <td>{$row["PatientName"]}</td>
                        <td>{$row["ServiceTax"]}</td>
                        <td>{$row["ServiceDate"]}</td>
                        </tr>";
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
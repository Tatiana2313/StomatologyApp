<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список стоматологических услуг</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="showstyle.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f7ff, #d0e4ff);
        }

        .container {
            max-width: 900px;
            margin: 60px auto;
        }

        .service-card {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
        }

        .service-card h3 {
            color: #0077b6;
            margin-bottom: 20px;
        }

        .service-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .service-info i {
            color: #0077b6;
            margin-right: 10px;
        }

        .service-info span {
            font-weight: 600;
        }

        .back-button {
            background-color: #0077b6;
        }

        .back-button:hover {
            background-color: #005b8f;
        }

        .summary {
            font-weight: bold;
            text-align: right;
            padding: 10px;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-4" style="color: #0077b6;">Список стоматологических услуг со списком пациентов</h2>

        <?php include "conection.php";

        $sql = "SELECT ServiceName, PatientSurname, PatientName, Email, Telefon 
                FROM patient INNER JOIN services ON patient.PatientCode = services.PatientCode 
                order BY ServiceName";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $currentService = ""; 
            $patientCount = 0;

            while ($row = $result->fetch_assoc()) {
                if ($currentService !== $row['ServiceName']) {
                    
                    if ($currentService !== "") {
                        echo "</tbody></table>";
                        echo "<div class='summary'>Итого по услуге: {$patientCount} чел.</div>";
                        echo "</div>";
                    }
                    
                    $currentService = $row['ServiceName'];
                    $patientCount = 0; 
                    echo "<div class='service-card'>";
                    echo "<h3>{$currentService}</h3>";
                    echo "<table class='table table-hover'>
                            <thead>
                                <tr>
                                    <th><i class='fas fa-user'></i> Фамилия</th>
                                    <th><i class='fas fa-user'></i> Имя</th>
                                    <th><i class='fas fa-envelope'></i> Почта</th>
                                    <th><i class='fas fa-phone'></i> Телефон</th>
                                </tr>
                            </thead>
                            <tbody>";
                }
                
                echo "<tr>
                        <td>{$row["PatientSurname"]}</td>
                        <td>{$row["PatientName"]}</td>
                        <td>{$row["Email"]}</td>
                        <td>{$row["Telefon"]}</td>
                    </tr>";
                $patientCount++; 
            }

            if ($currentService !== "") {
                echo "</tbody></table>";
                echo "<div class='summary'>Итого по услуге: {$patientCount} чел.</div>";
                echo "</div>";
            }
        } else {
            echo "<div class='info'>
              <div class='no-results'>Error</div>
            </div>";
        }
        $conn->close();
        ?>
        <a href='main.html' class='back-button'>
            <i class='fas fa-arrow-left'></i> Вернуться на главное меню
        </a>
    </div>
</body>
</html>
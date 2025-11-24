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
            margin: 48px 0;
        }

        .search-form {
            background-color: transparent;
            width: 100%;
            max-width: 550px;
        }

       .result-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            width: 600px;
        }

        .result-card {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .result-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        }

        .result-card h3 {
            margin-top: 0;
            color: #3b82f6;
            font-size: 24px;
            font-weight: 600;
        }

        .result-card p {
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            font-size: 15.2px;
            color: #6b7280;
        }

        .result-card i {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="search-container">
            <div class="search-form">
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
                    <h2>Поиск</h2>
                    <label>
                        <span>Фамилия</span>
                        <input type="text" name="surname" id="surname" placeholder="Введите фамилию пациента" required>
                    </label>
                    <label>
                        <span>Имя</span>
                        <input type="text" name="name" id="name" placeholder="Введите имя пациента" required>
                    </label>
                    <button type="submit">Поиск</button>
                </form>
            </div>
            <div class="result-cards">
                <?php
                if (isset($_POST['surname']) && isset($_POST['name'])) {
                    $surname = $_POST['surname'];
                    $name = $_POST['name'];

                    include "conection.php";

                    $sql = "SELECT * FROM patient WHERE PatientSurname = '$surname' AND PatientName = '$name'";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<div class='result-card'>
                                <h3>{$row["PatientSurname"]} {$row["PatientName"]}</h3>
                                <p><span style='color: black; font-weight: bold'><i class='fas fa-envelope'></i></span> {$row["Email"]}</p>
                                <p><span style='color: black; font-weight: bold'><i class='fas fa-phone'></i></span> {$row["Telefon"]}</p>
                                <p><span style='color: black; font-weight: bold'><i class='fas fa-calendar-alt'></i></span> {$row["DateOfBirth"]}</p>
                            </div>";
                        }
                    } else {
                        echo "<div class='no-results'>
                            Нет такого пациента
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
<?php
require_once "config/db.php";

$query = trim($_GET['query'] ?? '');

if (!$query) {
    die("No search query");
}

// 🔥 بحث بالاسم فقط
$sql = "SELECT * FROM patients WHERE name LIKE ?";
$stmt = $conn->prepare($sql);

$search = "%$query%";
$stmt->bind_param("s", $search);

$stmt->execute();
$patients = $stmt->get_result();
?>

<!DOCTYPE html> // declare of version 5 
<html>

<head>
    <title>Patient Details</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            overflow-x: hidden;
        }

        .bg-video {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
            filter: brightness(40%);
        }

        .overlay {
            position: fixed;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            z-index: -1;
        }

        .content {
            padding: 40px;
        }

        .card {
            border-radius: 20px;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(6px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.02);
        }

        .patient-img {
            border-radius: 50%;
            border: 4px solid #0d6efd;
        }

        h2 {
            color: white;
        }
    </style>
</head>

<body>

<video autoplay muted loop class="bg-video">
    <source src="h4.mp4" type="video/mp4">
</video>

<div class="overlay"></div>

<div class="container content">

    <h2 class="text-center mb-5 animate__animated animate__fadeInDown">
        🔍 Patient Details
    </h2>

    <?php if ($patients->num_rows > 0): ?>

        <?php while ($patient = $patients->fetch_assoc()): ?>

            <!-- بيانات المريض -->
            <div class="card p-4 mb-4 animate__animated animate__zoomIn">

                <div class="row align-items-center">

                    <div class="col-md-3 text-center">
                        <?php if ($patient['image']): ?>
                            <img src="<?= $patient['image'] ?>" width="120" height="120" class="patient-img">
                        <?php endif; ?>
                    </div>

                    <div class="col-md-9">

                        <!-- الاسم أحمر -->
                        <h4 style="color:#dc3545; font-weight:bold;">
                            <?= $patient['name'] ?>
                        </h4>

                        <p><strong>📞 Phone:</strong> <?= $patient['phone'] ?></p>
                        <p><strong>🎂 Age:</strong> <?= $patient['age'] ?></p>
                        <p><strong>🩺 Diagnosis:</strong> <?= $patient['diagnosis'] ?></p>

                    </div>

                </div>

            </div>

            <?php
            $stmt2 = $conn->prepare("SELECT * FROM appointments WHERE patient_id = ?");
            $stmt2->bind_param("i", $patient['id']);
            $stmt2->execute();
            $appointments = $stmt2->get_result();
            ?>

            <!-- المواعيد -->
            <div class="card p-4 mb-4 animate__animated animate__fadeInUp">

                <h5 class="mb-3">📅 Appointments</h5>

                <?php if ($appointments->num_rows > 0): ?>

                    <table class="table table-bordered table-striped">
                        <thead class="table-primary">
                            <tr>
                                <th>Date</th>
                                <th>Notes</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while ($app = $appointments->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $app['appointment_date'] ?></td>
                                    <td><?= $app['notes'] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>

                <?php else: ?>
                    <div class="alert alert-warning">
                        No appointments
                    </div>
                <?php endif; ?>

            </div>

        <?php endwhile; ?>

        <!-- ✅ زرار Back مرة واحدة بس -->
        <div class="text-center mb-5 animate__animated animate__fadeInUp">
            <button onclick="history.back()" class="btn btn-danger px-4 py-2">
                ⬅ Back
            </button>
        </div>

    <?php else: ?>

        <div class="alert alert-danger text-center animate__animated animate__shakeX">
            ❌ No patient found
        </div>

    <?php endif; ?>

</div>

</body>
</html>
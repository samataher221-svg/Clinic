<?php
session_start();

// حماية الصفحة
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// الاتصال
$conn = mysqli_connect("localhost", "root", "", "clinic management system");

if (!$conn) {
    die("Connection Error: " . mysqli_connect_error());
}

// دعم العربي
mysqli_set_charset($conn, "utf8mb4");

// المرضى
$patients_result = mysqli_query($conn, "SELECT * FROM patients ORDER BY id ASC");

// المواعيد
$appointments_result = mysqli_query($conn, "
    SELECT appointments.*, patients.name 
    FROM appointments
    JOIN patients ON appointments.patient_id = patients.id
    ORDER BY appointments.id ASC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <title>Clinic System</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        /* 🎬 Video */
        .video-bg {
            position: fixed;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -2;
        }

        .overlay {
            position: fixed;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: -1;
        }

        /* Cards */
        .card {
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        /* Buttons */
        .btn {
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn:hover {
            transform: scale(1.1);
        }

        /* Action buttons */
        .action-btns {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 25px;
        }

        img {
            object-fit: cover;
            border-radius: 50%;
        }

        .search-input {
            padding-left: 50px;
            /* نزود مسافة شوية */
            height: 48px;
            border-radius: 12px;
            font-size: 15px;
            border: 1px solid #ddd;
            transition: 0.3s;
        }

        .search-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #0d6efd;
            /* ← بدون أي رموز قبلها */
            font-size: 18px;
            pointer-events: none;
        }

        .search-input:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 12px rgba(13, 110, 253, 0.25);
        }

        .search-input:focus+.search-icon {
            color: #0a58ca;
        }
    </style>

</head>

<body>

    <!-- 🎬 Video -->
    <video autoplay muted loop class="video-bg">
        <source src="hospital background video free.mp4" type="video/mp4">
    </video>

    <div class="overlay"></div>

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-primary shadow">
        <span class="navbar-brand">
            <i class="fa fa-hospital"></i> Clinic Management System
        </span>

        <a href="handlers/logout.php" class="btn btn-danger" onclick="return confirmLogout()">
            <i class="fa fa-sign-out-alt"></i> Logout
        </a>
    </nav>

    <script>
        function confirmLogout() {
            return confirm("Are you sure you want to logout?");
        }
    </script>

    <div class="container mt-5">

        <!-- Alerts -->
        <?php if (isset($_SESSION['success'])) : ?>
            <div class="alert alert-success text-center animate__animated animate__fadeIn">
                <?= $_SESSION['success'];
                unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['errors'])) : ?>
            <div class="alert alert-danger text-center animate__animated animate__shakeX">
                <?= $_SESSION['errors'];
                unset($_SESSION['errors']); ?>
            </div>
        <?php endif; ?>
        <div class="card shadow p-3 mb-3">
            <h5 class="mb-3">
                <i class="fa fa-search text-primary"></i> Search Patient
            </h5>

            <div class="row align-items-center">

                <div class="col-md-10 position-relative">

                    <i class="fa-solid fa-magnifying-glass search-icon"></i>

                    <input type="text"
                        id="searchInput"
                        class="form-control search-input"
                        placeholder="Search patient by name...">
                </div>

                <div class="col-md-2">
                    <button type="button"
                        id="searchBtn"
                        class="btn btn-primary w-100">
                        Search
                    </button>
                </div>

            </div>
        </div>
        <!-- ================= ADD PATIENT ================= -->
        <div class="card shadow p-4 mb-4 animate__animated animate__fadeInDown">

            <h4 class="text-center mb-4">
                <i class="fa fa-user-plus text-primary"></i> Add Patient
            </h4>

            <form action="handlers/store-patient.php" method="POST" enctype="multipart/form-data">

                <div class="input-group mb-3">
                    <span class="input-group-text bg-primary text-white"><i class="fa fa-user"></i></span>
                    <input type="text" name="name" class="form-control" placeholder="Patient Name" required>
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text bg-success text-white"><i class="fa fa-phone"></i></span>
                    <input type="text" name="phone" class="form-control" placeholder="Phone">
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text bg-warning text-white"><i class="fa fa-birthday-cake"></i></span>
                    <input type="number" name="age" class="form-control" placeholder="Age">
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text bg-danger text-white"><i class="fa fa-stethoscope"></i></span>
                    <textarea name="diagnosis" class="form-control" placeholder="Diagnosis"></textarea>
                </div>

                <!-- 🖼️ Upload Image -->
                <label class="form-label fw-bold">🖼️ Upload Patient Image</label>
                <input type="file" name="image" class="form-control mb-3" accept="image/*">

                <!-- 📁 Upload File -->
                <label class="form-label fw-bold">📁 Upload Medical File (PDF / Doc)</label>
                <input type="file" name="file" class="form-control mb-3">
                <button class="btn btn-primary btn-block">
                    <i class="fa fa-plus"></i> Add Patient
                </button>

            </form>
        </div>

        <!-- ================= PATIENTS ================= -->
        <div class="card shadow p-3 animate__animated animate__fadeInUp">

            <h4 class="text-center mb-3">
                <i class="fa fa-bed text-danger"></i> Patients List
            </h4>

            <table class="table table-bordered text-center">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Age</th>
                        <th>Diagnosis</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="patientsTableBody">

                    <?php $i = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($patients_result)) : ?>

                        <tr>
                            <td><?= $i++; ?></td>

                            <td>
                                <img src="<?= $row['image']; ?>" width="60" height="60">
                            </td>

                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= $row['phone']; ?></td>
                            <td><?= $row['age']; ?></td>
                            <td><?= $row['diagnosis']; ?></td>

                            <td>
                                <div class="action-btns">

                                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>

                                        <a href="handlers/delete-patient.php?id=<?= $row['id']; ?>" class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>

                                        <a href="update.php?id=<?= $row['id']; ?>" class="btn btn-info">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                    <?php else: ?>

                                        <span class="text-muted">No Permission</span>

                                    <?php endif; ?>

                                </div>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>
            </table>

        </div>

        <!-- ================= ADD APPOINTMENT ================= -->
        <div class="card shadow p-4 mt-4 animate__animated animate__fadeInUp">

            <h4 class="text-center mb-3">
                <i class="fa fa-calendar-check text-success"></i> Add Appointment
            </h4>

            <form action="handlers/store-appointment.php" method="POST">

                <select name="patient_id" class="form-control mb-3" required>
                    <option value="">Select Patient</option>

                    <?php
                    $patients = mysqli_query($conn, "SELECT * FROM patients");
                    while ($p = mysqli_fetch_assoc($patients)) :
                    ?>
                        <option value="<?= $p['id']; ?>"><?= $p['name']; ?></option>
                    <?php endwhile; ?>

                </select>

                <input type="date" name="appointment_date" class="form-control mb-3" required>

                <textarea name="notes" class="form-control mb-3" placeholder="Notes"></textarea>

                <button class="btn btn-success btn-block">
                    <i class="fa fa-plus"></i> Add Appointment
                </button>

            </form>
        </div>

        <!-- ================= APPOINTMENTS ================= -->
        <div class="card shadow p-3 mt-4 animate__animated animate__fadeInUp">

            <h4 class="text-center mb-3">
                <i class="fa fa-calendar text-primary"></i> Appointments
            </h4>

            <table class="table table-bordered text-center">
                <thead class="bg-success text-white">
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Date</th>
                        <th>Notes</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $j = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($appointments_result)) : ?>

                        <tr>
                            <td><?= $j++; ?></td>
                            <td><?= $row['name']; ?></td>
                            <td><?= $row['appointment_date']; ?></td>
                            <td><?= $row['notes']; ?></td>
                        </tr>

                    <?php endwhile; ?>

                </tbody>
            </table>

        </div>

    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="script.js"></script>
</body>

</html>
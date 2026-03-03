<?php
include './config/connection.php';
include './common_service/common_functions.php';

$message = '';

// Check if the form is submitted
if (isset($_POST['update_appointment'])) {
    $appointmentId = $_POST['appointment_id'];
    $appointmentDate = $_POST['appointment_date'];
    $appointmentTime = $_POST['appointment_time'];

    $query = "UPDATE `appointments` SET `appointment_date` = '$appointmentDate', `appointment_time` = '$appointmentTime' WHERE `id` = '$appointmentId';";

    try {
        $con->beginTransaction();
        $stmtAppointment = $con->prepare($query);
        $stmtAppointment->execute();
        $con->commit();
        $message = 'Appointment updated successfully.';
    } catch(PDOException $ex) {
        $con->rollback();
        echo $ex->getMessage();
        echo $ex->getTraceAsString();
        exit;
    }

    // Redirect with message
    header("Location: congratulation.php?goto_page=appointments.php&message=$message");
    exit;
}

// Retrieve appointment details
if (isset($_GET['id'])) {
    $appointmentId = $_GET['id'];
    try {
        $query = "SELECT `id`, `appointment_date`, `appointment_time` FROM `appointments` WHERE `id` = '$appointmentId';";
        $stmtAppointment = $con->prepare($query);
        $stmtAppointment->execute();
        $appointment = $stmtAppointment->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $ex) {
        echo $ex->getMessage();
        echo $ex->getTraceAsString();
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include './config/site_css_links.php';?>
    <title>Update Appointment - MINSU Clinic's Management System</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body class="hold-transition sidebar-mini dark-mode layout-fixed layout-navbar-fixed">
<div class="wrapper">
    <?php include './config/header.php';?>
    <?php include './config/sidebar.php';?>
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Update Appointment</h1>
                    </div>
                </div>
            </div>
        </section>
        <section class="content">
            <div class="card card-outline card-primary rounded-0 shadow">
                <div class="card-body">
                    <!-- Display success message -->
                    <?php if (!empty($message)) : ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>
                    <form method="post">
                        <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                        <div class="form-group">
                            <label for="appointment_date">Appointment Date</label>
                            <input type="date" class="form-control" id="appointment_date" name="appointment_date" value="<?php echo $appointment['appointment_date']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="appointment_time">Appointment Time</label>
                            <input type="time" class="form-control" id="appointment_time" name="appointment_time" value="<?php echo $appointment['appointment_time']; ?>" required>
                        </div>
                        <button type="submit" name="update_appointment" class="btn btn-primary">Update Appointment</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
</div>
</body>
</html>

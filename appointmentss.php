<?php
include './config/connection.php';
include './common_service/common_functions.php';

$message = '';
if (isset($_POST['save_appointment'])) {

    $patientId = $_POST['patient_id'];
    $appointmentDate = $_POST['appointment_date'];
    $appointmentTime = $_POST['appointment_time'];

    if ($patientId != '' && $appointmentDate != '' && $appointmentTime != '') {
        $query = "INSERT INTO `appointments`(`patient_id`, `appointment_date`, `appointment_time`)
              VALUES('$patientId', '$appointmentDate', '$appointmentTime');";

        try {
            $con->beginTransaction();
            $stmtAppointment = $con->prepare($query);
            $stmtAppointment->execute();
            $con->commit();
            $message = 'Appointment added successfully.';
        } catch(PDOException $ex) {
            $con->rollback();
            echo $ex->getMessage();
            echo $ex->getTraceAsString();
            exit;
        }

        // Redirect with message
        header("Location: congratulation.php?goto_page=appointments.php&message=$message");
        exit;
    } else {
        $message = 'Please fill in all fields.';
    }
}

try {
    $query = "SELECT `id`, `patient_name` FROM `patients` ORDER BY `patient_name` ASC;";
    $stmtPatients = $con->prepare($query);
    $stmtPatients->execute();
} catch(PDOException $ex) {
    echo $ex->getMessage();
    echo $ex->getTraceAsString();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include './config/site_css_links.php';?>
    <?php include './config/data_tables_css.php';?>
    <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <link rel="stylesheet" href="stylee.css">
    <title>Appointments - MINSU Clinic's Management System</title>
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
                        <h1>Appointments</h1>
                    </div>
                </div>
            </div>
        </section>
        <section class="content">
            <div class="card card-outline card-primary rounded-0 shadow">
                <div class="card-header">
                    <h3 class="card-title">Add Appointment</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Display success message -->
                    <?php if (!empty($message)) : ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>
                    <form method="post">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="patient_id">Patient</label>
                                    <select class="form-control" id="patient_id" name="patient_id" required>
                                        <option value="">Select Patient</option>
                                        <?php while ($row = $stmtPatients->fetch(PDO::FETCH_ASSOC)) { ?>
                                            <option value="<?php echo $row['id']; ?>"><?php echo $row['patient_name']; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="appointment_date">Appointment Date</label>
                                    <input type="date" class="form-control" id="appointment_date" name="appointment_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="appointment_time">Appointment Time</label>
                                    <input type="time" class="form-control" id="appointment_time" name="appointment_time" required>
                                </div>
                            </div>
                        </div>
                        <button type="submit" name="save_appointment" class="btn btn-primary">Save Appointment</button>
                    </form>
                </div>
            </div>
        </section>

        <!-- Display list of appointments -->
        <section class="content">
            <div class="card card-outline card-primary rounded-0 shadow">
                <div class="card-header">
                    <h3 class="card-title">Appointments</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row table-responsive">
                        <table id="all_appointments" class="table table-striped dataTable table-bordered dtr-inline" role="grid" aria-describedby="all_appointments_info">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Patient Name</th>
                                    <th>Appointment Date</th>
                                    <th>Appointment Time</th>
                                    <th>Action</th> <!-- New header for the action button -->
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Fetch and display appointments from database -->
                                <?php
                                $query = "SELECT `appointments`.`id`, `patients`.`patient_name`, `appointments`.`appointment_date`, `appointments`.`appointment_time` FROM `appointments` LEFT JOIN `patients` ON `patients`.`id` = `appointments`.`patient_id`";
                                $stmtAppointments = $con->prepare($query);
                                $stmtAppointments->execute();
                                $count = 0;
                                while ($row = $stmtAppointments->fetch(PDO::FETCH_ASSOC)) {
                                    $count++;
                                    ?>
                                    <tr>
                                        <td><?php echo $count; ?></td>
                                        <td><?php echo $row['patient_name']; ?></td>
                                        <td><?php echo $row['appointment_date']; ?></td>
                                        <td><?php echo $row['appointment_time']; ?></td>
                                        <td>
                                            <a href="update_appointment.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm btn-flat">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php 
 include './config/footer.php';

  $message = '';
  if(isset($_GET['message'])) {
    $message = $_GET['message'];
  }
?>  
  <!-- /.control-sidebar -->


<?php include './config/site_js_links.php'; ?>
<?php include './config/data_tables_js.php'; ?>


<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>

<script>
  showMenuSelected("#mnu_appointments", "#mi_appointments");

  var message = '<?php echo $message;?>';

  if(message !== '') {
    showCustomMessage(message);
  }
  $('#date_of_birth').datetimepicker({
        format: 'L'
    });
      
    
  

   
</script>
</div>
</body>
</html>

<?php
include('../controllers/AuthController.php');

if ($_SESSION['role'] != "admin") {
    header('location:http://second-awal.test/views/dashboard.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Patient</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/add-patient.css">
</head>

<body>
    <?php include('../layouts/sideNavbar.php') ?>

    <main>
        <?php include('../layouts/topNavbar.php') ?>

        <form class="form-container">
            <div class="mb-3 input-container">
                <label for="name-patient">Name Patient</label>
                <input class="form-control" id="name-input" type="text" name="name-patient" required placeholder="input name">
            </div>

            <div class="mb-3 input-container">
                <label for="name-address">Address</label>
                <input class="form-control" id="address-input" type="text" name="name-address" required placeholder="input address">
            </div>

            <div class="mb-3 input-container">
                <label for="name-patient">Date of Birth</label>
                <input class="form-control" id="birth-date-patient" type="date" name="name-patient" style="width: 200px;" required>
            </div>

            <button id="submit-button" class="btn btn-primary">Add</button>
        </form>
    </main>

    <script type="text/javascript" src="../env.js"></script>
    <script src="../js/logout.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>

<script>
    let id_delete;

    $(document).ready(function() {
        $('#submit-button').on('click', function(e) {
            e.preventDefault();
            console.log('submit button clicked');

            const name = $('#name-input').val().trim();
            const address = $('#address-input').val().trim();
            const birthDate = $('#birth-date-patient').val();

            $.ajax({
                type: 'POST',
                url: '../controllers/addPatientController.php',
                data: {
                    name: name,
                    address:address,
                    birthDate: birthDate
                },
                success: function(result) {
                    Swal.fire({
                        title: "Data successfully added",
                        icon: "success"
                    });
                    emptyForm();
                    console.log(result);
                }
            })
        })
    });

    function emptyForm() {
        $('#name-input').val('');
        $('#birth-date-patient').val('');
    }
</script>
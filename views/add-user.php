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
    <title>Add User</title>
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
                <label for="name-user">User Name</label>
                <input class="form-control" id="name-input" type="text" name="name-user" required placeholder="input user name">
            </div>

            <div class="mb-3 input-container">
                <label for="name-email">User Email</label>
                <input class="form-control" id="email-input" type="text" name="email-user" required placeholder="input email name">
            </div>

            <div class="mb-3 input-container">
                <label for="password-user">Password</label>
                <input class="form-control" id="password-input" type="text" name="password-user" required placeholder="input password">
            </div>

            <div class="mb-3 input-container">
                <label for="role-user">Role</label>
                <select id="role-input" name="role-user" class="form-select" aria-label="Default select example" required>
                    <option value="1">Admin</option>
                    <option value="2">User</option>
                </select>
            </div>

            <button id="submit-button" class="btn btn-primary">Add User</button>
        </form>
    </main>

    <script type="text/javascript" src="../env.js"></script>
    <script src="../js/logout.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>

<script>
    $(document).ready(function() {
        $('#submit-button').on('click', function(e) {
            e.preventDefault();
            console.log('submit button clicked');

            const name = $('#name-input').val().trim();
            const email = $('#email-input').val().trim();
            const password = $('#password-input').val().trim();
            const role = $('#role-input').val();


            $.ajax({
                type: 'POST',
                url: '../controllers/addUserController.php',
                data: {
                    name: name,
                    email: email,
                    password: password,
                    role: role
                },
                success: function(result) {
                    if (status == 'success') {
                        Swal.fire({
                            title: "Data berhasil ditambahkan",
                            text: result.message,
                            icon: "success"
                        });
                        emptyForm();
                    } else {
                        Swal.fire({
                            title: result.message,
                            text: result.message,
                            icon: "error"
                        });
                    }
                    console.log(result);
                }
            })
        })
    });

    function emptyForm() {
        $('#name-input').val('');
        $('#email-input').val('');
        $('#password-input').val('');
        $('#role-input').val('1');
    }
</script>
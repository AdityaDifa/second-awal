<?php
include('../controllers/AuthController.php');

if ($_SESSION['role'] != "admin") {
    header('location:http://second-awal.test/views/dashboard.php');
    exit;
}

if (isset($_GET['iddoctor'])) {
    $idPatient = $_GET['iddoctor'];
    $data[] = $idPatient;

    $sql = 'SELECT * FROM dokter WHERE id=?';
    $row =  $koneksi->prepare($sql);
    $row->execute($data);
    $result = $row->fetch();
} else{
    header('location:http://second-awal.test/views/dashboard.php?message=error');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Doctor</title>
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

            <input id="id-input" type="text" style="display: none;" value="<?php echo $result['id'] ?>">
            <div class="mb-3 input-container">
                <label for="name-user">Doctor Name</label>
                <input class="form-control" id="name-input" type="text" name="name-user" required placeholder="input user name" value="<?php echo $result['nama'] ?>">
            </div>



            <div id="select-role" class="mb-3 input-container">
                <label for="role-user">Doctor Role</label>
                <select id="role-input" name="role-user" class="form-select" aria-label="Default select example" required value="<?php echo $result['id_doctor_role'] ?>">
                    
                </select>
            </div>

            <button id="submit-button" class="btn btn-primary">Edit User</button>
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
        getAllRole();

        $('#submit-button').on('click', function(e) {
            e.preventDefault();
            console.log('submit button clicked');

            const name = $('#name-input').val().trim();
            const role = $('#role-input').val();
            const id = $('#id-input').val();


            $.ajax({
                type: 'POST',
                url: '../controllers/editDoctorController.php',
                data: {
                    name: name,
                    role: role,
                    id:id
                },
                success: function(result) {
                    Swal.fire({
                        title: "Data successfully edited",
                        icon: "success"
                    });
                    // emptyForm();
                    console.log(result);
                }
            })
        });
    });

    function emptyForm() {
        $('#name-input').val('');
        $('#role-input').val('1');
    }

    function getAllRole() {
        $.ajax({
            type: 'GET',
            url: '../controllers/getAllDoctorRole.php',
            success: function(result) {
                const topSelectHtml = `
                    <label for="role-user">Doctor Role</label>
                    <select id="role-input" name="role-user" class="form-select" aria-label="Default select example" required>
                `
                const endSelectHtml = `
                    </select>
                `
                const contentSelectHtml = result.data.map(role => `
                    <option value="${role.id_role_dokter}">${role.nama_role}</option>
                `).join('');

                const selectContentHtml = topSelectHtml + contentSelectHtml + endSelectHtml;
                $('#select-role').html(selectContentHtml);

                //ganti selectnya
                $('#role-input').val('<?php echo $result['id_doctor_role']; ?>')
            }
        })
    }
</script>
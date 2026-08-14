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
    <title>Role Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/add-patient.css">
</head>

<body>
    <?php include('../layouts/sideNavbar.php') ?>

    <main>
        <?php include('../layouts/topNavbar.php') ?>

        <button id="add-user-button" class="btn btn-primary" style="margin:20px 0">Add User</button>
        <div class="search-container">
            <input class="form-control" id="search-user" type="text" style="border-radius:4px;border:1px solid #d3d2d2;padding:4px;width: 100%;" placeholder="Input user name">
        </div>

        <div class="table-container" style="margin-top:20px">

        </div>
    </main>

    <script type="text/javascript" src="../env.js"></script>
    <script src="../js/logout.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>

<script>
    $(document).ready(function() {
        renderTable();

        $("#search-user").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#user-table tr.list-table").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        $("#add-user-button").on("click", function(){
            window.location.href = domain_link + `views/add-user.php`;
        })
    });

    $(document).on('change', '#selectRole', function(){
        const idRole = $(this).val();
        const idUser = $(this).attr('idUser');
        editRole(idRole, idUser);
    })

    function renderTable() {
        $.ajax({
            type: 'GET',
            url: '../controllers/getRoleUserController.php',

            success: function(result) {
                console.log(result);

                tableGenerator(result.data);
                // console.log(result.data[0].nama)
            }
        })
    }

    function tableGenerator(dataUser) {

        function generatorSelectRole(idRole, idUser) {
            return `
                    <select id='selectRole' idUser='${idUser}' class='form-select' aria-label='Select Role'>
                        <option value='1' ${idRole == 1 ? 'selected' : ''}>Admin</option>
                        <option value='2' ${idRole == 2 ? 'selected' : ''}>User</option>
                    </select>
                `
        }

        let topTableHtml = `
            <table id='user-table' class='table table-hover'>
                <tr>
                    <th>No</th>
                    <th>Id</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
        `;

        const endTableHtml = `
            </table>
        `;

        let contentTable = ``;

        for (let i = 0; i < dataUser.length; i++) {
            contentTable += `
                <tr class='list-table'>
                    <td>${i+1}</td>
                    <td>${dataUser[i].id_user}</td>
                    <td>${dataUser[i].name}</td>
                    <td>${dataUser[i].email}</td>
                    <td>${dataUser[i].password}</td>
                    <td>${generatorSelectRole(dataUser[i].id_role, dataUser[i].id_user)}</td>
                    
                </tr>
            `;
        }

        resultTable = topTableHtml + contentTable + endTableHtml;
        $('.table-container').empty();
        $('.table-container').append(resultTable);
        console.log('table generated');
    }

    function editRole(idRole, idUser){
        $.ajax({
            type: 'POST',
            url: '../controllers/editRoleUserController.php',
            data: {
                idRole:idRole,
                idUser:idUser
            },
            success: function(result) {
                console.log(result);
            }
        })
    }
</script>
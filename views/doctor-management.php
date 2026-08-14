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
    <title>Doctor Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/add-patient.css">
</head>

<body>
    <?php include('../layouts/sideNavbar.php') ?>

    <main>
        <?php include('../layouts/topNavbar.php') ?>

        <button id="add-user-button" class="btn btn-primary" style="margin:20px 0">Add Doctor</button>
        <button id="add-role-button" class="btn btn-primary" style="margin:20px 0" data-bs-toggle="modal" data-bs-target="#modal-add-role">Add Role</button>
        <button id="custom-role-button" class="btn btn-primary" style="margin:20px 0" data-bs-toggle="modal" data-bs-target="#modal-custom-role">Custom Role</button>

        <div class="search-container">
            <input class="form-control" id="search-user" type="text" style="border-radius:4px;border:1px solid #d3d2d2;padding:4px;width: 100%;" placeholder="Input user name">
        </div>

        <div class="table-container" style="margin-top:20px">

        </div>
    </main>

    <!-- modal add role -->
    <div id="modal-add-role" class="modal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Role</h5>
                </div>
                <div class="modal-body">
                    <form style="display: flex;flex-direction: column;gap:8px">
                        <div style="display: flex;flex-direction: column;gap:4px">
                            <label for="name-role">Name Role</label>
                            <input class="form-control" id="role-name-input" type="text" name="name-role">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button id="submit-role" type="button" class="btn btn-primary">Add Role</button>
                </div>
            </div>
        </div>
    </div>

    <!-- modal custom role -->
    <div id="modal-custom-role" class="modal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Custom Role</h5>
                </div>
                <div class="modal-body" style="height: 400px;overflow: scroll;width: 100%;position:relative">
                    <div style="background-color: white;position:sticky;top: 0;">
                        <input class="form-control mt-3 mb-3" type="text" id="search-custom-role" style="width: 100%;" placeholder="search">
                    </div>    

                    <div id="table-custom-role-container">

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript" src="../env.js"></script>
    <script src="../js/logout.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>

<script>
    $(document).ready(function() {
        renderTable();

        $("#search-custom-role").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#table-custom-role-container tr.list-table").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        $("#search-user").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#user-table tr.list-table").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        $("#add-user-button").on("click", function() {
            window.location.href = domain_link + `views/add-doctor.php`;
        });

        $(document).on('click', '.edit-button', function() {
            idDoctor = $(this).parent().parent().attr('data-id');
            window.location.href = domain_link + `views/edit-doctor.php?iddoctor=${idDoctor}`;
        });

        $(document).on('click', '.delete-button', function(e) {
            e.preventDefault()
            idDoctor = $(this).parent().parent().attr('data-id');
            Swal.fire({
                title: 'Are you sure delete this doctor?',
                text: "You can revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, proceed'
            }).then((result) => {
                if (result.isConfirmed) {
                    deleteDoctor(idDoctor);
                    Swal.fire('Done!', 'Action completed.', 'success');
                }
            });
        });

        $('#submit-role').on('click', function(e) {
            e.preventDefault();

            const roleName = $('#role-name-input').val();
            $.ajax({
                type: 'POST',
                url: '../controllers/addRoleDoctorController.php',
                data: {
                    roleName: roleName
                },
                success: function(result) {
                    if (result.status == 'success') {
                        Swal.fire({
                            title: "Role Successfully Added",
                            icon: "success"
                        });
                        $('#role-name-input').val('');
                        $('#modal-add-role').modal('hide');
                    } else {
                        Swal.fire({
                            title: "Role Already Exist!",
                            icon: "error"
                        });
                    }
                }
            });
        })

        $('#custom-role-button').on('click', function(e) {
            e.preventDefault();

            $.ajax({
                type: 'GET',
                url: '../controllers/getAllDoctorRole.php',

                success: function(result) {
                    console.log(result);

                    let topTableHtml = `
                        <table id='user-table' class='table table-hover'>
                            <tr>
                                <th>No</th>
                                <th>Id</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        `;

                    const endTableHtml = `
                        </table>
                    `;

                    let contentTable = ``;

                    for (let i = 0; i < result.data.length; i++) {
                        contentTable += `
                            <tr class='list-table' data-id='${result.data[i].id}'>
                                <td>${i+1}</td>
                                <td>${result.data[i].id_role_dokter}</td>
                                <td>${result.data[i].nama_role}</td>
                                <td><button style='margin-right:8px' class='btn btn-danger'>Delete</button><button class='btn btn-warning'>Edit</button></td>
                            </tr>
                        `;
                    }

                    const resultTableHtml = topTableHtml + contentTable + endTableHtml;
                    $('#table-custom-role-container').html(resultTableHtml);
                }
            })
        })
    });

    function renderTable() {
        $.ajax({
            type: 'GET',
            url: '../controllers/getDoctorDataController.php',

            success: function(result) {
                console.log(result);

                tableGenerator(result.data);
                // console.log(result.data[0].nama)
            }
        })
    }

    function tableGenerator(dataUser) {
        let topTableHtml = `
            <table id='user-table' class='table table-hover'>
                <tr>
                    <th>No</th>
                    <th>Id</th>
                    <th>Nama Dokter</th>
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
                <tr class='list-table' data-id='${dataUser[i].id}'>
                    <td>${i+1}</td>
                    <td>${dataUser[i].id}</td>
                    <td>${dataUser[i].nama}</td>
                    <td>${dataUser[i].nama_role}</td>
                    <td><button style='margin-right:8px' class='delete-button btn btn-danger'>Delete</button><button class='edit-button btn btn-warning'>Edit</button></td>
                </tr>
            `;
        }

        resultTable = topTableHtml + contentTable + endTableHtml;
        $('.table-container').empty();
        $('.table-container').append(resultTable);
        console.log('table generated');
    }

    function deleteDoctor(idDoctor) {
        console.log(`delete this ${idDoctor}`);

        $.ajax({
            type: 'POST',
            url: '../controllers/deleteDoctorController.php',
            data: {
                idDoctor: idDoctor
            },
            success: function(result) {
                console.log(result);

                renderTable();
                // console.log(result.data[0].nama)
            }
        })
    }
</script>
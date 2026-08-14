<?php
include('../controllers/AuthController.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient-Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>

<body>
    <?php include('../layouts/sideNavbar.php') ?>

    <main>
        <?php include('../layouts/topNavbar.php') ?>

        <button id="add-patient-button" class="btn btn-primary" style="margin:20px 0">Add Patient</button>
        <div class="search-container">
            <input class="form-control" id="search-patient" type="text" style="border-radius:4px;border:1px solid #d3d2d2;padding:4px;width: 100%;" placeholder="Input patient name">
        </div>

        <div class="table-container">

        </div>
    </main>

    <!-- delete modal -->
    <div class="modal" tabindex="-1" id="modal-warning-delete">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Warning Delete!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah anda ingin hapus?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-danger" id="confirm-delete-btn">Hapus</button>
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
    let id_delete;

    $(document).ready(function() {
        renderTable();

        $("#search-patient").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#patient-table tr.list-table").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });

    $(document).on('click', '#add-patient-button', function(){
        window.location.href = domain_link + `views/add-patient.php`;
    });


    $(document).on('click', '.delete-button', function() {
        id_delete = $(this).attr('data-id');
        console.log(`ambil data id yang akan dihapus ${id_delete}`);
    });

    $(document).on('click', '.edit-button', function() {
        idPatient = $(this).attr('data-id');
        window.location.href = domain_link + `views/edit-patient.php?idpatient=${idPatient}`;

    });

    $('#confirm-delete-btn').on("click", function(event) {
        event.preventDefault();

        $.ajax({
            type: 'POST',
            url: '../controllers/deletePatientController.php',
            data: {
                id: id_delete
            },
            success: function(result) {
                Swal.fire({
                    title: "Data berhasil dihapus",
                    icon: "success"
                });
                console.log(result);
                $('#modal-warning-delete').modal('toggle');
                id_delete = "";
                renderTable();
            }
        })
    })

    function renderTable() {
        $.ajax({
            type: 'GET',
            url: '../controllers/getPatientData.php',

            success: function(result) {
                console.log(result);

                tableGenerator(result.data, result.role);
                // console.log(result.data[0].nama)
            }
        })
    }

    function tableGenerator(dataPatient, role) {
        let topTableHtml = `
            <table id='patient-table' class='table table-hover'>
                <tr>
                    <th>No</th>
                    <th>id</th>
                    <th>nama</th>
                    <th>alamat</th>
                    <th>tanggal lahir</th>
                    <th>action</th>
                </tr>
        `;

        const endTableHtml = `
            </table>
        `;

        let contentTable = ``;

        if (role == "admin") {
            for (let i = 0; i < dataPatient.length; i++) {
                contentTable += `
                <tr class='list-table'>
                    <td>${i+1}</td>
                    <td>${dataPatient[i].id_pasien}</td>
                    <td>${dataPatient[i].nama}</td>
                    <td>${dataPatient[i].alamat}</td>
                    <td>${dataPatient[i].tanggal_lahir}</td>
                    <td><button data-id='${dataPatient[i].id_pasien}' type='button' class='btn btn-warning edit-button'>Edit</button> <button data-id='${dataPatient[i].id_pasien}' type='button' class='btn btn-danger delete-button' data-bs-toggle='modal' data-bs-target='#modal-warning-delete'>Delete</button></td>
                </tr>
            `;
            }
        } else {
            topTableHtml = `
            <table id='patient-table' class='table table-hover'>
                <tr>
                    <th>No</th>
                    <th>id</th>
                    <th>nama</th>
                    <th>Alamat</th>
                    <th>tanggal lahir</th>
                </tr>
        `;
            for (let i = 0; i < dataPatient.length; i++) {
                contentTable += `
                <tr class='list-table'>
                    <td>${i+1}</td>
                    <td>${dataPatient[i].id_pasien}</td>
                    <td>${dataPatient[i].nama}</td>
                    <td>${dataPatient[i].alamat}</td>
                    <td>${dataPatient[i].tanggal_lahir}</td>
                </tr>
            `;
            }
        }


        resultTable = topTableHtml + contentTable + endTableHtml;
        $('.table-container').empty();
        $('.table-container').append(resultTable);
        console.log('table generated');
    }
</script>
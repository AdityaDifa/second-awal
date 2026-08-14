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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js">
    </script>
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
                <label for="name-patient">Date of Birth</label>
                <input class="form-control" id="birth-date-patient" type="date" name="name-patient" style="width: 200px;" required>
            </div>

            <div class="mb-3 input-container">
                <label for="name-address">Address</label>
                <input class="form-control" id="address-input" type="text" name="name-address" required placeholder="input address">
            </div>

            <div class="mb-3 input-container">
                <label for="name-provinsi">Provinsi</label>
                <select id="propinsi-input" name="name-provinsi" class="form-select" aria-label="Default select example" required>
                    <option disabled selected value> -- select an option -- </option>
                </select>
            </div>

            <div class="mb-3 input-container">
                <label for="name-kabupaten">Kabupaten</label>
                <select id="kabupaten-input" name="name-kabupaten" class="form-select" aria-label="Default select example" required>
                    <option disabled selected value> -- select an option -- </option>
                </select>
            </div>

            <div class="mb-3 input-container">
                <label for="name-kecamatan">Kecamatan</label>
                <select id="kecamatan-input" name="name-kecamatan" class="form-select" aria-label="Default select example" required>
                    <option disabled selected value> -- select an option -- </option>
                </select>
            </div>

            <div class="mb-3 input-container">
                <label for="name-desa">Desa</label>
                <select id="desa-input" name="name-desa" class="form-select" aria-label="Default select example" required>
                    <option disabled selected value> -- select an option -- </option>
                </select>
            </div>


            <button id="submit-button" type="submit" class="btn btn-primary">Add</button>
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
        $('#propinsi-input,#kabupaten-input,#kecamatan-input,#desa-input').select2();
        $('#propinsi-input,#kabupaten-input,#kecamatan-input,#desa-input').val('');
        getDaerah('propinsi');

        $('#propinsi-input').on('change', function() {
            console.log(`ambil id propinsi ${$(this).val()}`);
            getDaerah('kabupaten', 'propinsi', $(this).val());

            emptyOption('kecamatan');
            emptyOption('desa');
        });

        $('#kabupaten-input').on('change', function() {
            console.log(`ambil id kabupaten ${$(this).val()}`);
            getDaerah('kecamatan', 'kabupaten', $(this).val());

            emptyOption('desa');
        });

        $('#kecamatan-input').on('change', function() {
            console.log(`ambil id kecamatan ${$(this).val()}`);
            getDaerah('desa', 'kecamatan', $(this).val());
        });

        $('#submit-button').on('click', function(e) {
            e.preventDefault();
            console.log('submit button clicked');

            const name = $('#name-input').val().trim();
            const address = $('#address-input').val().trim();
            const birthDate = $('#birth-date-patient').val();
            const propinsiInput = $('#propinsi-input').val();
            const kabupatenInput = $('#kabupaten-input').val();
            const kecamatanInput = $('#kecamatan-input').val();
            const desaInput = $('#desa-input').val();

            if (!name && !address && !birthDate && !provinsiInput && !kabupatenInput && !kecamatanInput && !desaInput) {
                return Swal.fire({
                    title: "Isi lengkap semua data",
                    icon: "error"
                });
            }

            $.ajax({
                type: 'POST',
                url: '../controllers/addPatientController.php',
                data: {
                    name: name,
                    address: address,
                    birthDate: birthDate,
                    propinsi:propinsiInput,
                    kabupaten:kabupatenInput,
                    kecamatan:kecamatanInput,
                    desa:desaInput,
                },
                success: function(result) {
                    Swal.fire({
                        title: "Data successfully added",
                        icon: "success"
                    });
                    emptyForm();
                    emptyOption('propinsi');
                    emptyOption('kabupaten');
                    emptyOption('kecamatan');
                    emptyOption('desa');
                    console.log(result);
                }
            })
        })
    });

    function emptyForm() {
        $('#name-input').val('');
        $('#birth-date-patient').val('');
    }

    function getDaerah(daerah, induk_daerah = null, kode_induk_daerah = null) {
        $.ajax({
            type: 'GET',
            url: `../controllers/getDaerahController.php`,
            data: {
                daerah: daerah,
                induk_daerah: induk_daerah,
                kode_induk_daerah: kode_induk_daerah
            },
            success: function(result) {
                // console.log(result);
                selectOptionGenerator(result.data, `${daerah}-input`, daerah);
            }
        })
    }

    function selectOptionGenerator(data, id_select, daerah) {
        html = `<option disabled selected value> -- select an option -- </option>`;
        html += data.map(each_data => {
            const value = each_data[`kode_${daerah}`];
            const name = each_data[`nama_${daerah}`];
            return `<option value="${value}">${name}</option>`
        }).join('');

        $(`#${id_select}`).html(html);
        $(`#${id_select}`).select2();
        $(`#${id_select}`).val('');
    }

    function emptyOption(daerah) {
        const id_select_daerah = `${daerah}-input`;
        html = `<option disabled selected value> -- select an option -- </option>`;
        $(`#${id_select_daerah}`).html(html);
        $(`#${id_select_daerah}`).select2();
    }
</script>

<?php $currentLink = str_replace('-',' ', str_replace('.php', '', str_replace('/views/', '', $_SERVER['PHP_SELF']))) ?>

<nav style="background-color: #cccccc;width: 180px;display: flex;flex-direction: column;gap:8px;padding:40px 16px">
    <a class="side-nav-action <?php if($currentLink == 'dashboard')echo 'active' ?>" href="dashboard.php">Dashboard</a>
    <?php 
        if($_SESSION['role'] == 'admin'){
            $activeLink = '';
            if($currentLink == 'add patient'){
                $activeLink = 'active';
            }
            echo "<a class='side-nav-action ". $activeLink  ."' href='add-patient.php'>Add Patient</a>";
        }

        if($_SESSION['role'] == 'admin'){
            $activeLink = '';
            if($currentLink == 'doctor management'){
                $activeLink = 'active';
            }
            echo "<a class='side-nav-action ". $activeLink  ."' href='doctor-management.php'>Doctor Management</a>";
        }
        
        if($_SESSION['role'] == 'admin'){
            $activeLink = '';
            if($currentLink == 'role settings'){
                $activeLink = 'active';
            }
            echo "<a class='side-nav-action ". $activeLink  ."' href='role-settings.php'>Role Settings</a>";
        }

        if($_SESSION['role'] == 'admin'){
            $activeLink = '';
            if($currentLink == 'log periksa'){
                $activeLink = 'active';
            }
            echo "<a class='side-nav-action ". $activeLink  ."' href='log-periksa.php'>Log Periksa</a>";
        }

    ?>
</nav>
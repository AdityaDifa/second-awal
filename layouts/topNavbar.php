<nav style="box-shadow: 0px 0px 12px -6px #000000;border:1px solid #efefef;;border-radius:20px; width: 100%;display: flex;padding: 8px;justify-content: space-between;height:fit-content">
    <h2><?php echo ucfirst(str_replace('-',' ', str_replace('.php', '', str_replace('/views/', '', $_SERVER['PHP_SELF'])))) ?></h2>

    <div style="display: flex;gap:8px;align-items:center">
        <h4>Welcome <?php echo $_SESSION['name'] ?></h4>
        <button type="button" class="btn btn-danger" onclick="logoutAction()">Logout</button>
    </div>
</nav>
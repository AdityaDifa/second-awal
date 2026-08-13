function logoutAction() {
        $.ajax({
            type: 'POST',
            url: '../controllers/LogoutController.php',
            success: function(result) {
                console.log(result);
                window.location.href = domain_link;
            }
        })
    }

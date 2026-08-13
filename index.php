<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
        body{
            background-color:#f7f7f6;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
            margin:0;
        }

        main{
            border-radius:4px;
            box-shadow: 0px 0px 16px -6px #000000;
            background-color:white;
            display:flex;
            flex-direction:column;
            height:fit-content;
            padding:16px;
            gap:8px;
            min-width: 500px;

        }

        #input-email,#input-password{
            border-radius: 4px;
            padding:8px;
            border:1px solid #cacaca;
        }

        p{
            margin:0
        }
    </style>
</head>
<body>
    <main>
        <h1 style="text-align: center;">Welcome</h1>
        
        <div id="alert-notification" class="alert alert-danger" style="display: none;" role="alert">
            Failed to login. Please check again your email and password!
        </div>

        <input id="input-email" type="text" placeholder="Work Email">

        <div style="position: relative; display:flex;align-items:center">
            <input style="width: 100%;" id="input-password" type="password" placeholder="Password">
            <img id="toggle-password-button" style="position:absolute;right:10px" src="icons/hide.png" width="20px">
        </div>

        <p style="font-size: 12px;color:#7a7a7a;">Call it support if you forget your password</p>
        <button id="login-button" class="btn btn-primary" onclick="loginAction()">Login</button>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>

<script type="text/javascript" src="env.js"></script>
<script>
    $(document).ready(function(){
        $('#toggle-password-button').on('click', function(){
            const currentIcon = $(this).attr('src');
            //hide the password input
            if(currentIcon == 'icons/hide.png'){
                $(this).attr('src', 'icons/view.png');
                $('#input-password').attr('type', 'text');
            }else{
                $(this).attr('src', 'icons/hide.png');
                $('#input-password').attr('type', 'password');
            }
        })
    })

    function loginAction(){
        console.log('login button');
        const email = $('#input-email').val().trim();
        const password = $('#input-password').val().trim();


        $.ajax({
            type: 'POST',
            url: 'controllers/LoginController.php',
            data: {
                email:email,
                password:password,
                action:'login-account'
            },
            success: function(result) {
                console.log(result);

                if(result.status == false){
                    $('#alert-notification').fadeIn(300);
                }else if(result.status == true){
                    window.location.href = domain_link + 'views/dashboard.php' ;
                }
            }
        })
    }
</script>
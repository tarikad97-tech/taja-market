
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - TAJA Market</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">

<style>
body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(13deg, #030314ff, #171524ff);
}

.login-card {
    display: flex;
    max-width: 900px;
    width: 100%;
   
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    overflow: hidden;
}

.login-card .login-image {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    
    min-height: 400px;
}

.login-card .login-form {
    flex: 1;
    padding: 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.login-form h2 {
    color: #ff9900;
    margin-bottom: 30px;
    font-weight: bold;
    display: flex;
    justify-content: center;
}

.login-form .form-group {
    position: relative;
    margin-bottom: 20px;
}

.login-form .form-group i {
    position: absolute;
    top: 50%;
    left: 15px;
    transform: translateY(-50%);
    color: #ff9900;
}

.login-form input {
    width: 100%;
    padding: 12px 15px 12px 40px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 16px;
 
}

.login-form input:focus {
    outline: none;
    border-color: #ff9900;
    box-shadow: 0 0 5px rgba(255,153,0,0.5);
}

.login-form button {
    background: #ff9900;
    width: 260px;
    color: #fff;
    font-weight: bold;
    padding: 12px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s;
    display: flex;
    justify-content: center;
}

.login-form button:hover {
    background: #e68a00;
}

@media (max-width: 768px) {
    .login-card {
        flex-direction: column;
    }
    .login-card .login-image {
        min-height: 200px;
    }
}
</style>
</head>
<body>

<div class="login-card">
    <div class="login-image">
        <img src="../assets/images/picto_espaceclient.png" alt="">
    </div>

    <div class="login-form">
        <h2>Admin Login</h2>

        <form action="log.php" method="POST">

            <div class="form-group">
                <i class="fa-solid fa-envelope"></i>
                <input type="email" name="em" required placeholder="Email">
            </div>

            <div class="form-group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="pas" required placeholder="Password">
            </div>

            <center>
                <button type="submit">Login</button>
            </center>

        </form>
    </div>
</div>

</body>
</html>

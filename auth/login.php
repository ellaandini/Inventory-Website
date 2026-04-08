<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin IT</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            min-height: 100vh;
            background: linear-gradient(135deg, #5f7cff, #7b5dbb);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }
        .login-card{
            background: #fff;
            width: 380px;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .login-title{
            font-weight: bold;
            color: #3b5bdb;
        }
        .login-subtitle{
            font-size: 14px;
            color: #6c757d;
        }
        .form-control{
            border-radius: 10px;
        }
        .btn-login{
            background: linear-gradient(135deg, #4c6ef5, #7950f2);
            border: none;
            border-radius: 12px;
            padding: 10px;
            font-weight: bold;
        }
        .btn-login:hover{
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h3 class="login-title">Halo Admin IT</h3>
    <p class="login-subtitle">
        Silakan login untuk mengelola sistem inventaris
    </p>

    <form method="post" action="proses_login.php">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn btn-login w-100 text-white">
            Login
        </button>
    </form>
</div>

</body>
</html>

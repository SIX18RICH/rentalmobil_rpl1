<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Rental Mobil Premium</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root{
            --navy:#002349;
            --gold:#957C3D;
            --gold-hover:#7a6531;
            --white:#ffffff;
            --text:#1f2937;
            --border:#d1d5db;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(
                135deg,
                #001a36 0%,
                #002349 60%,
                #0a305c 100%
            );
            padding:20px;
        }

        .login-card{
            width:100%;
            max-width:460px;
            background:var(--white);
            border-radius:18px;
            padding:45px;
            box-shadow:0 20px 50px rgba(0,0,0,0.30);
            animation:fadeIn .6s ease;
            position:relative;
            overflow:hidden;
        }

        .login-card::before{
            content:"";
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:6px;
            background:var(--gold);
        }

        .logo{
            width:90px;
            height:90px;
            margin:auto;
            border-radius:50%;
            background:var(--gold);
            color:white;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:38px;
            margin-bottom:20px;
            box-shadow:0 8px 20px rgba(149,124,61,0.35);
        }

        .login-header{
            text-align:center;
            margin-bottom:30px;
        }

        .login-header h1{
            color:var(--navy);
            font-size:30px;
            margin-bottom:5px;
            letter-spacing:1px;
        }

        .login-header p{
            color:#6b7280;
            font-size:14px;
        }

        .alert-error{
            background:#fef2f2;
            color:#b91c1c;
            padding:12px;
            border-radius:10px;
            margin-bottom:20px;
            text-align:center;
            font-weight:600;
            border-left:4px solid #dc2626;
        }

        .form-group{
            margin-bottom:18px;
        }

        .form-group label{
            display:block;
            margin-bottom:8px;
            color:var(--navy);
            font-weight:600;
        }

        .input-group{
            position:relative;
        }

        .input-group i{
            position:absolute;
            left:15px;
            top:50%;
            transform:translateY(-50%);
            color:#64748b;
        }

        .form-group input{
            width:100%;
            height:52px;
            border:1px solid var(--border);
            border-radius:10px;
            padding-left:45px;
            font-size:14px;
            transition:.3s;
        }

        .form-group input:focus{
            outline:none;
            border-color:var(--gold);
            box-shadow:0 0 0 4px rgba(149,124,61,.15);
        }

        .btn-login{
            width:100%;
            height:54px;
            border:none;
            border-radius:10px;
            background:var(--gold);
            color:white;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
            transition:.3s;
            margin-top:10px;
        }

        .btn-login:hover{
            background:var(--gold-hover);
            transform:translateY(-2px);
        }

        .footer{
            text-align:center;
            margin-top:25px;
            color:#6b7280;
            font-size:13px;
        }

        .footer strong{
            color:var(--gold);
        }

        @keyframes fadeIn{
            from{
                opacity:0;
                transform:translateY(20px);
            }
            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        @media(max-width:576px){

            .login-card{
                padding:30px 25px;
            }

            .login-header h1{
                font-size:24px;
            }

            .logo{
                width:75px;
                height:75px;
                font-size:30px;
            }
        }
    </style>
</head>
<body>

    <div class="login-card">

        <div class="login-header">

            <div class="logo">
                <i class="bi bi-car-front-fill"></i>
            </div>

            <h1>RENTAL MOBIL</h1>

            <p>Premium Vehicle Rental Service</p>

        </div>

        <?php if(isset($_GET['error'])) { ?>
            <div class="alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                Username atau Password Salah
            </div>
        <?php } ?>

        <form action="proses_login.php" method="POST">

            <div class="form-group">
                <label>Username</label>

                <div class="input-group">
                    <i class="bi bi-person-fill"></i>

                    <input
                        type="text"
                        name="username"
                        placeholder="Masukkan username"
                        required>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>

                <div class="input-group">
                    <i class="bi bi-lock-fill"></i>

                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right"></i>
                Login
            </button>

        </form>

        <div class="footer">
            © <?php echo date('Y'); ?>
            <strong>Rental Mobil Premium</strong>
        </div>

    </div>

</body>
</html>
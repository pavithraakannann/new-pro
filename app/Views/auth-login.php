<!DOCTYPE html>
<html x-data="main" class="">


<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Skymatrimony" />
    <meta name="author" content="Skyamatrimony" />

    <title>Skymatrimony</title>

    <link rel="shortcut icon" href="<?= base_url() ?>favicon.ico" />

    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>admin/assets/css/style.css" />
    <style>
        #toolbarContainer{
            display: none !important;
        }
        body {
            padding-top: 100px;
            background: linear-gradient(120deg, #faa3cd 0%, #ad5ab7 100%);
            font-family: 'Montserrat', Arial, sans-serif;
        }
        .login-bg {
            min-height: 100vh;
            align-items: center;
            justify-content: center;
        }
        .admin-login {
            
            background: #ffffff;
            box-shadow: 0 8px 32px rgba(34,52,90,0.32);
            padding: 2.5rem 2rem 2rem 2rem;
            max-width: 400px;
            width: 100%;
            margin: 0 auto;
        }

        .loginform h1 {
            color: #000;
            font-size: 25px;
            text-align: center;
            margin-bottom: 2.5rem;
        }
        .input-group {
            position: relative;
            margin-bottom: 2rem;
        }
        .form-input {
            width: 100%;
            padding: 0.9rem 2.8rem 0.9rem 1.1rem;
            border-radius: 6px;
            border: none;
            background: rgba(255,255,255,0.06);
            color: #fff;
            font-size: 1.1rem;
            box-shadow: 0 2px 8px rgba(34,52,90,0.08);
            outline: none;
            transition: box-shadow 0.2s;
        }
        .form-input:focus {
            box-shadow: 0 0 0 2px #a3bffa;
            background: rgba(255,255,255,0.12);
        }
        .input-icon {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #b460b9;
            font-size: 1.2rem;
            pointer-events: none;
        }
        .sky-signin {
            width: 100%;
            background: #000000;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 1.2rem;
            font-family: 'Montserrat', Arial, sans-serif;
            font-weight: 400;
            padding: 0.7rem 0;
            margin-top: 1.5rem;
            margin-bottom: 0.5rem;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(34,52,90,0.12);
            transition: background 0.2s;
        }
        .loginform .form-input:focus, .loginform .form-select:focus, .loginform .form-textarea:focus
        .sky-signin:hover {
            box-shadow: 0 0 0 2px #a3bffa;
            background: rgba(255,255,255,0.12);
        }
        .lost-password {
            display: block;
            text-align: right;
            color: #b460b9;
            font-size: 0.98rem;
            text-decoration: none;
            margin-top: -1.2rem;
            margin-bottom: 1.5rem;
            transition: color 0.2s;
        }
        .lost-password:hover {
            color: #fff;
            text-decoration: underline;
        }
        .text-red-600 {
            color: #ff6b6b;
        }
        footer {
            background: transparent;
            color: #ffffff;
            text-align: center;
            font-size: 0.9rem;
            margin-top: 2rem;
        }
        @media (max-width: 500px) {
            .admin-login {
                padding: 1.5rem 0.7rem 1.2rem 0.7rem;
            }
        }
    </style>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
</head>

<body class="login-bg">
    <div class="admin-login loginform">
        <h1 >ADMIN LOGIN</h1>
        
        <form class="mb-4" action="<?= base_url('auth/login/check') ?>" autocomplete="off" method="post">
            <!-- Email Field -->
            <div class="input-group">
                <input type="email" name="email" autocomplete="off" value="<?= old('email') ?>" placeholder="Username"
                    class="form-input" />
                <span class="input-icon"><i class="fa fa-user"></i></span>
                <?php if (isset($validation) && $validation->hasError('email')): ?>
                    <div class="text-red-600 text-sm mt-1">
                        <?= $validation->getError('email') ?>
                    </div>
                <?php endif; ?>
            </div>
            <!-- Password Field -->
            <div class="input-group">
                <input type="password" name="password" autocomplete="off" placeholder="Password"
                    class="form-input" />
                <span class="input-icon"><i class="fa fa-lock"></i></span>
                <?php if (isset($validation) && $validation->hasError('password')): ?>
                    <div class="text-red-600 text-sm mt-1">
                        <?= $validation->getError('password') ?>
                    </div>
                <?php endif; ?>
            </div>
            <!-- <a href="#" class="lost-password">Lost Password?</a> -->
            <!-- Submit Button -->
            <button type="submit"
                class="sky-signin">
                Login
            </button>
        </form>
        <!-- <p class="text-center text-black/80 dark:text-white/40">Not a Member yet? <a href="/auth/register" class="text-lightpurple-300">Sign Up</a></p> -->
    </div>
    <footer class="p-7  items-center justify-center">
        <p>&copy; 2025 <?= env('app.name') ?></p>
    </footer>
    <script src="<?= base_url() ?>admin/assets/js/alpine-collaspe.min.js"></script>
    <script src="<?= base_url() ?>admin/assets/js/alpine-persist.min.js"></script>
    <script src="<?= base_url() ?>admin/assets/js/alpine.min.js" defer></script>
    <script src="<?= base_url() ?>admin/assets/js/custom.js"></script>
</body>



</html>
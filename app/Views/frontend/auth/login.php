<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>
<style>
    .input-group-text {
        padding: 0.595rem 9.52px 0.75rem !important;
        background-color: #ffffffa1 !important;
        border: var(--bs-border-width) solid var(--bs-border-color);
        border-radius: 0px 5px 5px 0px !important;
    }

    /* Hide browser's native password reveal icon (Chrome, Edge, etc.) */
    input[type="password"]::-ms-reveal,
    input[type="password"]::-ms-clear {
        display: none;
    }

    input[type="password"]::-webkit-credentials-auto-fill-button,
    input[type="password"]::-webkit-contacts-auto-fill-button {
        display: none !important;
    }
</style>
<style>
    input::placeholder {
        color: #ffffffa3 !important;
        /* Replace with your desired color */
        opacity: 1;
        /* Optional: ensures color is not faded in some browsers */
    }
</style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>


<!-- <section>
    <div class="login">
        <div class="container">
            <div class="row">

                <div class="inn">
                    <div class="lhs">
                        <div class="tit">
                            <h2>Now <b>Find <br> your life partner</b> Easy and fast.</h2>
                        </div>
                        <div class="im">
                            <img src="assets/images/gallery/cart-3.jpg" alt="">
                        </div>

                    </div>
                    <div class="rhs">
                        <div>
                            <div class="form-tit">
                                <h1>Login to Matrimony</h1>
                                <p>Not a member? <a href="<?= base_url('/register') ?>" class="text-danger"> Sign up
                                        now</a></p>
                            </div>
                            <div class="form-login">
                                <form action="<?= base_url('forms/public/login') ?>" method="POST">
                                    <?= csrf_field() ?>

                                    <div class="form-group">
                                        <label class="lb">Enter Email/Phone number <span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control 
                                                       <?= (session('validation') && session('validation')->getError('email_or_phone')) || (session('custom_errors.email_or_phone')) ? 'is-invalid' : '' ?>"
                                            id="email_or_phone" placeholder="Enter email" name="email_or_phone"
                                            value="<?= old('email_or_phone') ?>" required>

                                        <?php if (session('validation') && session('validation')->getError('email_or_phone')): ?>
                                            <small
                                                class="text-danger"><?= session('validation')->getError('email_or_phone') ?></small>
                                        <?php endif; ?>

                                        <?php if (session('custom_errors.email_or_phone')): ?>
                                            <small class="text-danger"><?= session('custom_errors.email_or_phone') ?></small>
                                        <?php endif; ?>
                                    </div>

                                    <div class="form-group position-relative">
                                        <label class="lb">Password <span class="text-danger">*</span></label>

                                        <div class="input-group">
                                            <input type="password"
                                                class="form-control 
                                               <?= (session('validation') && session('validation')->getError('password')) || (session('custom_errors.password')) ? 'is-invalid' : '' ?>"
                                                id="password" placeholder="Enter password" name="password" required>
                                            <div class="input-group-append">
                                                <span class="input-group-text" onclick="togglePassword()" style="cursor: pointer;">
                                                    <i id="eyeIcon" class="fa fa-eye"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <?php if (session('validation') && session('validation')->getError('password')): ?>
                                            <small class="text-danger"><?= session('validation')->getError('password') ?></small>
                                        <?php endif; ?>

                                        <?php if (session('custom_errors.password')): ?>
                                            <small class="text-danger"><?= session('custom_errors.password') ?></small>
                                        <?php endif; ?>
                                    </div>


                                   

                                    <button type="submit" class="button btn btn-primary">Log In</button>
                                </form>
                            </div>
                            <div>
                                <a href="<?= base_url('/reset-password') ?>">
                                    <p class="text-end pt-3 text-danger">Forgot Password?</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
<script>
    function togglePassword() {
        const passwordInput = document.getElementById("password");
        const eyeIcon = document.getElementById("eyeIcon");
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            eyeIcon.classList.remove("fa-eye");
            eyeIcon.classList.add("fa-eye-slash");
        } else {
            passwordInput.type = "password";
            eyeIcon.classList.remove("fa-eye-slash");
            eyeIcon.classList.add("fa-eye");
        }
    }
</script> -->


<section>
    <div class="str">
        <div class="ban-inn ab-ban pg-cont">
            <div class="banner-image">
                <img src="<?= base_url('frontend/assets/images/ban-bg.jpg') ?>" alt="Contact Banner" class="w-100">
            </div>
            <div class="overlay"></div>
            <div class="container">
                <div class="row">
                    <div class="hom-ban">
                        <div class="ban-tit">
                            <h1>Login</h1>
                            <p>Most Trusted and premium Matrimony Service in the World.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section>
    <div class="login pt-0">
        <div class="container">
            <div class="row">
                <div class="inn">
                    <div class="lhs">
                        <div class="tit">
                            <h2 class="text-dark"> <b>Welcome back!</b> Continue your search for love.</h2>
                        </div>
                        <div class="im">
                            <img src="images/login-couple.png" alt="">
                        </div>
                        <div class="log-bg">&nbsp;</div>
                    </div>
                    <div class="rhs">
                        <div>
                            <div class="form-tit">
                                <h1>Sign in to Matrimony</h1>
                                <p class="text-dark">Not a member? <a href="<?= base_url('/register') ?>">Sign up now</a></p>
                            </div>
                            <div class="form-login">
                                <form action="<?= base_url('forms/public/login') ?>" method="POST">
                                    <?= csrf_field() ?>

                                    <div class="form-group">
                                        <label class="lb text-dark">Enter Email/Phone number <span class="text-danger">*</span></label>
                                        <input type="text"
                                            class="form-control 
                                                       <?= (session('validation') && session('validation')->getError('email_or_phone')) || (session('custom_errors.email_or_phone')) ? 'is-invalid' : '' ?>"
                                            id="email_or_phone" placeholder="Enter email" name="email_or_phone"
                                            value="<?= old('email_or_phone') ?>" required>

                                        <?php if (session('validation') && session('validation')->getError('email_or_phone')): ?>
                                            <small
                                                class="text-danger"><?= session('validation')->getError('email_or_phone') ?></small>
                                        <?php endif; ?>

                                        <?php if (session('custom_errors.email_or_phone')): ?>
                                            <small class="text-danger"><?= session('custom_errors.email_or_phone') ?></small>
                                        <?php endif; ?>
                                    </div>

                                    <div class="form-group position-relative">
                                        <label class="lb text-dark">Password <span class="text-danger">*</span></label>

                                        <div class="input-group">
                                            <input type="password"
                                                class="form-control 
                                               <?= (session('validation') && session('validation')->getError('password')) || (session('custom_errors.password')) ? 'is-invalid' : '' ?>"
                                                id="password" placeholder="Enter password" name="password" required>
                                            <div class="input-group-append">
                                                <span class="input-group-text" onclick="togglePassword()" style="cursor: pointer;">
                                                    <i id="eyeIcon" class="fa fa-eye"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <?php if (session('validation') && session('validation')->getError('password')): ?>
                                            <small class="text-danger"><?= session('validation')->getError('password') ?></small>
                                        <?php endif; ?>

                                        <?php if (session('custom_errors.password')): ?>
                                            <small class="text-danger"><?= session('custom_errors.password') ?></small>
                                        <?php endif; ?>
                                    </div>
                                    <button type="submit" class="button btn btn-primary">Log In</button>
                                </form>
                                <div class="text-end pt-2">
                                        <a href="<?= base_url('/reset-password') ?>" class="forgot-password">Forget Password?</a>
                                    </div>
                            </div>
                            <!-- <div class="form-login">
                                <form>
                                    <div class="form-group">
                                        <label class="lb">Email:</label>
                                        <input type="email" class="form-control" id="email"
                                            placeholder="Enter email" name="email">
                                    </div>
                                    <div class="form-group">
                                        <label class="lb">Password:</label>
                                        <input type="password" class="form-control" id="pwd"
                                            placeholder="Enter password" name="pswd">
                                    </div>
                                    <button type="submit" class="btn btn-primary">Sign in</button>
                                    <div class="text-end pt-2">
                                        <a href="<?= base_url('/reset-password') ?>" class="forgot-password">Forget Password?</a>
                                    </div>
                                </form>

                            </div> -->
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
<script>
    function togglePassword() {
        const passwordInput = document.getElementById("password");
        const eyeIcon = document.getElementById("eyeIcon");
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            eyeIcon.classList.remove("fa-eye");
            eyeIcon.classList.add("fa-eye-slash");
        } else {
            passwordInput.type = "password";
            eyeIcon.classList.remove("fa-eye-slash");
            eyeIcon.classList.add("fa-eye");
        }
    }
</script>

<?= $this->endSection() ?>
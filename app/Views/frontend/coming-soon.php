<!DOCTYPE html>
<html lang="en">
<head>
    <title>Skymatrimony</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="theme-color" content="#f6af04">
    <meta name="description" content="">
    <meta name="keyword" content="">
    <link rel="stylesheet" href="<?= base_url('frontend/assets/css/bootstrap.css') ?>">
    <link rel="stylesheet" href="<?= base_url('frontend/assets/css/font-awesome.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('frontend/assets/css/animate.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('frontend/assets/css/style.css') ?>">
</head>

<body>

    <section>
        <div class="login pg-soon mt-md-0 pt-md-0">
            <div class="container">
                <div class="row">
                    <div class="inn">
                        <div class="tit">
                            <h4>We are building our website.</h4>
                            <h2 class="fw-bold pt-4 text-danger">SUKKIRA YOGAA MATRIMONY</h2>
                            <h1 class="">Coming soon</h1>
                        </div>
                        <div class="menu-pop-soci">
                            <ul>
                                <li><a href="#!"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                                <li><a href="#!"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                                <li><a href="#!"><i class="fa fa-whatsapp" aria-hidden="true"></i></a></li>
                                <li><a href="#!"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                                <li><a href="#!"><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
                                <li><a href="#!"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                            </ul>
                        </div>
                        <div class="counter">
                            <div class="timer">
                                <div><span class="days">0</span><i>Days</i></div>
                                <div><span class="hours">0</span><i>Hours</i></div>
                                <div><span class="minutes">0</span><i>Minutes</i></div>
                                <div><span class="seconds">0</span><i>Seconds</i></div>
                            </div>
                        </div>
                        <div>
                            <a href="<?= base_url('/') ?>" class="btn btn-primary px-5 fs-5">Click here to launch</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="<?= base_url('frontend/assets/js/bootstrap.min.js') ?>"></script>
    <script>
        const targetDate = new Date("2025-01-14T00:00:00").getTime();
        function updateTimer() {
            const now = new Date().getTime();
            const timeDifference = targetDate - now;

            if (timeDifference > 0) {
                const days = Math.floor(timeDifference / (1000 * 60 * 60 * 24));
                const hours = Math.floor((timeDifference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((timeDifference % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((timeDifference % (1000 * 60)) / 1000);

                document.querySelector(".days").textContent = days;
                document.querySelector(".hours").textContent = hours;
                document.querySelector(".minutes").textContent = minutes;
                document.querySelector(".seconds").textContent = seconds;
            } else {
                document.querySelector(".timer").innerHTML = "Countdown Ended";
                clearInterval(timerInterval);
            }
        }

        const timerInterval = setInterval(updateTimer, 1000);
        updateTimer();
    </script>

</body>
</html>
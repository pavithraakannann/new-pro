
<!DOCTYPE html>
<html lang="en">


<head>
    <title>Sky-matrimony</title>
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

<?= $this->renderSection('header') ?>

<body>

   

    <div id="main">
        <?= $this->include('layout/frontend/header') ?>
        <?= $this->renderSection('content') ?>
        <?= $this->include('layout/frontend/footer') ?>
    </div>

    <script src="<?= base_url('frontend/assets/js/jquery.min.js') ?>"></script>
    <script src="<?= base_url('frontend/assets/js/popper.min.js') ?>"></script>
    <script src="<?= base_url('frontend/assets/js/bootstrap.min.js') ?>"></script>
    <script src="<?= base_url('frontend/assets/js/select-opt.js') ?>"></script>
    <script src="<?= base_url('frontend/assets/js/slick.js') ?>"></script>
    <script src="<?= base_url('frontend/assets/js/custom.js') ?>"></script>
    <?= $this->renderSection('footer') ?>
</body>

</html>
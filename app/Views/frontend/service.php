<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>


<?= $this->endSection() ?>
<?= $this->section('content') ?>

<section>
    <div class="blog-main pt-5">
        <div class="container pt-5">
            <div class="row">
                <div class="col-12 pt-5">
                    <?php foreach ($listings as $listing): ?>
                        <div class="blog-home-box">
                            <div class="im">
                                <img src="<?= base_url("uploads/projects/$listing->hero_image") ?>" alt="Services" loading="lazy">
                                <span class="blog-date"><?= esc(date('F d, Y', strtotime($listing->created_on))) ?></span>
                                <div class="shar-1">
                                    <i class="fa fa-share-alt" aria-hidden="true"></i>
                                    <ul>
                                        <li><a href="#!"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                                        <li><a href="#!"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                                        <li><a href="#!"><i class="fa fa-whatsapp" aria-hidden="true"></i></a></li>
                                        <li><span><i class="fa fa-link" aria-hidden="true" data-toggle="modal" data-target="#sharepop"></i></span></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="txt">
                                <div>
                                    <?= $listing->content ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>


<?= $this->endSection() ?>
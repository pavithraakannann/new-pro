<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<section>
    <div class="blog-main blog-detail">
        <div class="container">
            <div class="row">
                <div class="inn p-0">
                    <div class="mt-md-5 mt-3">
                        <!--BIG POST START-->
                        <div class="blog-home-box mt-5 ">

                            <div class="txt p-md-5 p-2 mt-5">
                                <span class="blog-cate">Wedding</span><span class="blog-cate">Events</span><span
                                    class="blog-cate">Decoration</span>
                                <h2><?= $blog->heading ?></h2>
                                <div class="im mb-3">
                                    <img src="<?= base_url("uploads/blogs/$blog->hero_image") ?>" alt loading="lazy">
                                    <span class="blog-date">Posted Date : <?= esc(date('d-m-y', strtotime($blog->created_on))) ?>
                                    </span>
                                </div>
                                <div class="pt-5 text-dark">
                                <?= $blog->content ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="blog-rel slid-inn">
        <div class="container">
            <div class="row">
                <div class="home-tit">
                    <p>Related Blogs</p>
                    <h2><span>Similar Blogs</span></h2>
                </div>
                <div class="cus-revi mb-0">
                    <ul class="slider3">
                        <?php if (!empty($related_blogs)): ?>
                            <?php foreach ($related_blogs as $blog): ?>
                                <li>
                                    <div class="blog-home-box">
                                        <div class="im">
                                            <img src="<?= base_url("uploads/blogs/$blog->hero_image") ?>" alt="" loading="lazy">
                                            <span class="blog-date">Posted Date: <?= esc(date('d-m-y', strtotime($blog->created_on))) ?></span>
                                        </div>
                                        <div class="txt">
                                            <h2 class="text-dark pt-0"><?= esc($blog->heading) ?></h2>
                                            <p class="text-dark"><?= esc($blog->meta_description) ?></p>
                                            <a href="<?= base_url("blog/$blog->slug") ?>" class="cta-dark">
                                                <span>Read more</span>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>No related blogs found.</p>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
<?= $this->section('footer') ?>

<?= $this->endSection() ?>
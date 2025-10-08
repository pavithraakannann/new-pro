<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>
<link rel="canonical" href="https://www.empireconstruction.co/blog">

<?= $this->endSection() ?>
<?= $this->section('content') ?>

<section>
    <div class="str">
        <div class="ban-inn ab-ban pg-cont">
            <div class="banner-image">
                <img src="<?= base_url('frontend/assets/images/ban-bg.jpg') ?>" alt="Matrimony Services Banner" class="w-100">
            </div>
            <div class="overlay"></div>
            <div class="container">
                <div class="row">
                    <div class="hom-ban">
                        <div class="ban-tit">
                            <h1>Our Blog</h1>
                            <p>Explore our latest articles on marriage traditions, compatibility, and relationship advice for different communities</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="blog-main">
        <div class="container">
            <div class="row">
                <div class="inn">
                    <div class="lhs">
                        <div class="blog-com-tit">
                            <h2>Latest &amp; Popular Matrimony Insights</h2>
                        </div>
                        <ul class="blog-listing-ul">
                            <?php foreach ($listings as $listing): ?>
                            <li>
                                <div class="blog-home-box">
                                    <div class="im">
                                        <img src="<?= base_url("uploads/blogs/$listing->hero_image") ?>" alt="<?= esc($listing->heading) ?>" loading="lazy">
                                        <span class="blog-date"><?= esc(date('F d, Y', strtotime($listing->created_on))) ?></span>
                                     
                                    </div>
                                    <div class="txt">
                                        <?php if (!empty($listing->category)): ?>
                                        <span class="blog-cate"><?= esc($listing->category) ?></span>
                                        <?php endif; ?>
                                        <h2 class="pt-0"><?= esc($listing->heading) ?></h2>
                                        <p class="text-dark"><?= esc($listing->meta_description) ?></p>
                                        <div class="blog-info">
                                            <div class="blog-pro-info">
                                                <?php if (!empty($listing->author_image)): ?>
                                                <img src="<?= base_url("uploads/blogs/{$listing->author_image}") ?>" alt="" loading="lazy">
                                                <?php else: ?>
                                                <?php endif; ?> 
                                                 <!-- <h5 class="text-dark"><?= esc($listing->author_name ?? 'Admin') ?>
                                                    <?php if (!empty($listing->author_role)): ?>
                                                    <span class="forgot-password"><?= esc($listing->author_role) ?></span>
                                                    <?php endif; ?> 
                                                </h5> -->
                                            </div>
                                        </div>
                                        <a href="<?= base_url("blog/$listing->slug") ?>" class="fclick"></a>
                                    </div>
                                </div>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="page-nation">
                            <ul class="pagination pagination-sm">
                                <li class="page-item"><a class="page-link" href="#!">Previous</a></li>
                                <li class="page-item active"><a class="page-link" href="#!">1</a></li>
                                <li class="page-item"><a class="page-link" href="#!">2</a></li>
                                <li class="page-item"><a class="page-link" href="#!">3</a></li>
                                <li class="page-item"><a class="page-link" href="#!">Next</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="rhs">
                        <div class="blog-com-rhs">
                            <div class="blog-soci">
                                <h4>Social media</h4>
                                <ul>
                                    <li><a target="_blank" href="#!"
                                            class="sm-fb-big"><b>3k</b> Facebook</a></li>
                                    <li><a target="_blank" href="#!"
                                            class="sm-tw-big"><b>10K</b> Twitter</a></li>
                                    <li><a target="_blank" href="#!"
                                            class="sm-li-big"><b>1k</b> Linkedin</a></li>
                                    <li><a target="_blank"
                                            href="#!"
                                            class="sm-yt-big"><b>100K</b> Youtube</a></li>
                                </ul>
                            </div>
                            <div class="blog-rhs-cate">
                                <h4>Matrimony Categories</h4>
                                <ul>
                                    <li><a href="#!"><span>1</span><b>Hindu Matrimony</b></a></li>
                                    <li><a href="#!"><span>2</span><b>Christian Matrimony</b></a></li>
                                    <li><a href="#!"><span>3</span><b>Muslim Matrimony</b></a></li>
                                    <li><a href="#!"><span>4</span><b>Interfaith Marriages</b></a></li>
                                    <li><a href="#!"><span>5</span><b>Traditional Practices</b></a></li>
                                    <li><a href="#!"><span>6</span><b>Modern Relationships</b></a></li>
                                    <li><a href="#!"><span>7</span><b>Compatibility</b></a></li>
                                </ul>
                            </div>
                             <div class="hot-page2-hom-pre blog-rhs-trends">
                                <h4>Recent Blogs</h4>
                                <ul>
                                    <?php foreach ($listings as $listing): ?>
                                        <li>
                                            <div class="hot-page2-hom-pre-1">
                                                <img src="<?= base_url("uploads/blogs/$listing->hero_image") ?>"
                                                    alt="<?= esc($listing->heading) ?>" loading="lazy">
                                            </div>
                                            <div class="hot-page2-hom-pre-2">
                                                <h5><?= esc($listing->heading) ?></h5>
                                            </div>
                                            <a href="<?= base_url("blog/$listing->slug") ?>" class="fclick"></a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
<?= $this->section('footer') ?>
<?= $this->endSection() ?>
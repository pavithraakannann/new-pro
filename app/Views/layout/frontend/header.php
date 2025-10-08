<div class="head-top">
    <div class="container">
        <div class="row">
            <div class="lhs">
                <ul>
                    <li><a href="#!" class="ser-open"><i class="fa fa-search" aria-hidden="true"></i></a></li>
                    <li><a href="<?= base_url('/about') ?>">About</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="<?= base_url('/contact-us') ?>">Contact</a></li>

                </ul>
            </div>
            <div class="rhs">
                <ul>
                    <li><a href="tel:+98925851528"><i class="fa fa-phone" aria-hidden="true"></i>&nbsp;89258 51528</a></li>
                    <li><a href="mailto:info@example.com"><i class="fa fa-envelope-o" aria-hidden="true"></i>&nbsp;
                            skythirumanam@gmail.com</a></li>
                    <li><a href="#!"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                    <li><a href="#!"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                    <li><a href="#!"><i class="fa fa-whatsapp" aria-hidden="true"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php
$session = session();
$login = $session->get('login');
$userId = $session->get('user_id'); // session user id
$profileCreated = false;

if ($login) {
    $db = \Config\Database::connect();
    $builder = $db->table('create_profile'); // change to your table name
    $builder->where('user_id', $userId);
    $query = $builder->get();

    if ($query->getNumRows() > 0) {
        $profileCreated = true;
    }
}
?>
<div class="hom-top">
    <div class="container">
        <div class="row">
            <div class="hom-nav">
                <div class="logo">
                    <a href="#" class="logo-brand mt-1">
                        <img src="<?= base_url('frontend/assets/images/logo.png') ?>" alt="SKY Matrimony Logo" loading="lazy" class="ic-logo">
                    </a>
                </div>
                <div class="bl justify-content-end ">
                    <ul>
                        <li><a href="<?= base_url('/') ?>">Home</a></li>
                        <li><a href="<?= base_url('/about') ?>">About us</a></li>
                        <li><a href="<?= base_url('/service') ?>">Service</a></li>
                        <li><a href="<?= base_url('/blogs') ?>">Blogs</a></li>
                        <li><a href="<?= base_url('/contact-us') ?>">Contact us</a></li>
                        <?php if ($login): ?>
                            <?php if ($profileCreated): ?>
                                <li><a href="<?= base_url('/dashboard') ?>">My Dashboard</a></li>
                            <?php endif; ?>
                    </ul>
                    <a href="<?= base_url('/logout') ?>" class="btn-secondary btn px-3 mx-4">Logout</a>
                <?php else: ?>
                    <a href="<?= base_url('/register') ?>" class="bg-white text-dark btn mx-4 px-3 pt-2">Register</a>
                    <a href="<?= base_url('/login') ?>" class="btn-secondary btn px-3">Login</a>
                <?php endif; ?>
                </div>
                <div class="mob-menu">
                    <div class="mob-me-ic">

                        <span class="mobile-exprt" data-mob="dashbord">
                            <img src="<?= base_url('frontend/assets/images/icon/users.svg') ?>" alt="" loading="lazy">
                        </span>
                        <span class="mobile-menu" data-mob="mobile">
                            <img src="<?= base_url('frontend/assets/images/icon/menu.svg') ?>" alt="" loading="lazy">
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="mob-me-all mobile_menu">
    <div class="mob-me-clo"><img src="<?= base_url('frontend/assets/images/icon/close.svg') ?>" alt="" loading="lazy"></div>
    <div class="mv-bus">
        <h4 class="text-dark"> EXPLORE CATEGORY</h4>
        <ul>
            <li><a href="<?= base_url('/') ?>">Home</a></li>
            <li><a href="<?= base_url('/about') ?>">About Us</a></li>
            <li><a href="<?= base_url('/service') ?>">Service</a></li>
            <li><a href="<?= base_url('/blogs') ?>">Blogs</a></li>
            <li><a href="<?= base_url('/contact-us') ?>">Contact us</a></li>
        </ul>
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
        <div class="late-news">
            <h4 class="text-dark">Latest news</h4>
            <ul>
                <li>
                    <div class="rel-pro-img">
                        <img src="<?= base_url('frontend/assets/images/couples/1.jpg') ?>" alt="" loading="lazy">
                    </div>
                    <div class="rel-pro-con">
                        <h5>Long established fact that a reader distracted</h5>
                        <span class="ic-date">12 Dec 2025</span>
                    </div>
                    <a href="#" class="fclick"></a>
                </li>
                <li>
                    <div class="rel-pro-img">
                        <img src="<?= base_url('frontend/assets/images/couples/3.jpg') ?>" alt="" loading="lazy">
                    </div>
                    <div class="rel-pro-con">
                        <h5>Long established fact that a reader distracted</h5>
                        <span class="ic-date">12 Dec 2025</span>
                    </div>
                    <a href="#" class="fclick"></a>
                </li>
                <li>
                    <div class="rel-pro-img">
                        <img src="<?= base_url('frontend/assets/images/couples/4.jpg') ?>" alt="" loading="lazy">
                    </div>
                    <div class="rel-pro-con">
                        <h5>Long established fact that a reader distracted</h5>
                        <span class="ic-date">12 Dec 2023</span>
                    </div>
                    <a href="#" class="fclick"></a>
                </li>
            </ul>
        </div>
        <div class="prof-rhs-help">
            <div class="inn">
                <h3>Tell us your Needs</h3>
                <p>Tell us what kind of service you are looking for.</p>
                <a href="#">Register for free</a>
            </div>
        </div>
    </div>
</div>
<div class="mob-me-all dashbord_menu">
    <div class="mob-me-clo"><img src="<?= base_url('frontend/assets/images/icon/close.svg') ?>" alt="" loading="lazy"></div>
    <div class="mv-bus">
        <ul>
            <?php if (session()->get('login')): ?>
                <li><a href="<?= base_url('/dashboard') ?>">My Dashboard</a></li>
                <li><a href="<?= base_url('/search_profile') ?>">Search Profile</a></li>
                <li><a href="<?= base_url('/interest') ?>">Interest</a></li>
                <li><a href="<?= base_url('/profile/my-profile') ?>">My Profile</a></li>
                <li>
                    <a href="<?= base_url('/settings') ?>">Settings</a>
                </li>
                <li><a href="<?= base_url('/logout') ?>" class="btn-secondary btn px-3 mt-2 text-white">Logout</a></li>
            <?php else: ?>
                <li><a href="<?= base_url('/login') ?>">Login</a></li>
                <li><a href="<?= base_url('/register') ?>">Sign-up</a></li>
            <?php endif; ?>
        </ul>
    </div>
</div>



<!-- 
<div class="hom-top">
    <div class="container">
        <div class="row">
            <div class="hom-nav">
                <div class="logo d-flex mt-3">
                    <a href="<?= base_url('/') ?>" class="logo-brand">
                        <img src="<?= base_url('frontend/assets/images/logo.png') ?>" alt="logo" class="ic-logo"
                            loading="lazy">
                    </a>

                </div>
                <div class="bl text-end">
                    <ul>
                        <li><a href="<?= base_url('/') ?>">Home</a></li>
                        <li><a href="<?= base_url('/about') ?>">About us</a></li>
                        <li><a href="<?= base_url('/service') ?>">Service</a></li>
                        <li><a href="<?= base_url('/blogs') ?>">Blogs</a></li>
                        <li><a href="<?= base_url('/contact-us') ?>">Contact us</a></li>

                        <?php if (session()->get('login')): ?>
                            <li><a href="<?= base_url('/dashboard') ?>">My Dashboard</a></li>
                            <li><a href="<?= base_url('/logout') ?>" class="btn-secondary btn px-3">Logout</a></li>
                        <?php else: ?>
                            <li><a href="<?= base_url('/register') ?>" class="bg-white text-dark btn  px-3 pt-2">Register</a>
                            </li>
                            <li>
                            <li> <a href="<?= base_url('/login') ?>" class="btn-secondary btn px-3">Login</a></li>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="mob-menu">
                    <div class="mob-me-ic">
                        <span class="mobile-exprt" data-mob="dashbord">
                            <img src="<?= base_url('frontend/assets/images/icon/users.svg') ?>" alt="" loading="lazy">
                        </span>
                        <span class="mobile-menu" data-mob="mobile">
                            <img src="<?= base_url('frontend/assets/images/icon/menu.svg') ?>" alt="" loading="lazy">
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mob-me-all mobile_menu">
    <div class="mob-me-clo"><img src="<?= base_url('frontend/assets/images/icon/close.svg') ?>" alt="" loading="lazy">
    </div>
    <div class="mv-bus">
        <ul>
            <li><a href="<?= base_url('/') ?>">Home</a></li>
            <li><a href="<?= base_url('/about') ?>">About</a></li>
            <li><a href="<?= base_url('/service') ?>">Service</a></li>
            <?php if (session()->get('login')): ?>
                <li><a href="<?= base_url('/dashboard') ?>">My Dashboard</a></li>
                <li><a href="<?= base_url('/logout') ?>" class="cta-3 py-0 px-3 text-white">Logout</a></li>
            <?php else: ?>
                <li><a href="<?= base_url('/login') ?>" class="cta-3 py-0 px-3 text-white">Login</a></li>
            <?php endif; ?>
            <li><a href="<?= base_url('/contact-us') ?>">Contact Us</a></li>
        </ul>

    </div>
</div>

<div class="mob-me-all dashbord_menu">
    <div class="mob-me-clo"><img src="<?= base_url('frontend/assets/images/icon/close.svg') ?>" alt="" loading="lazy">
    </div>
    <div class="mv-bus">
        <ul>
            <li>
                <a href="tel:+918825817917"><i class="fa fa-phone" aria-hidden="true"></i>&nbsp;+91 88258 17917</a>
            </li>
            <li>
                <a href="mailto:info@example.com"><i class="fa fa-envelope-o" aria-hidden="true"></i>&nbsp;
                    support@sukkirayogaamatrimony.com</a>
            </li>
        </ul>
    </div>
</div> -->
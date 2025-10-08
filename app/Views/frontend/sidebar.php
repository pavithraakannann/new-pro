<div class="col-md-4 col-lg-3">
    <div class="db-nav">
        <div class="db-nav-pro text-center ">
            <img src="<?= base_url('frontend/assets/images/gallery/cart-3.jpg') ?>" class="w-75" alt="Profile Image"
                loading="lazy">
        </div>
        <div class="db-nav-list">
            <ul>
                <li class="<?= (url_is('/dashboard')) ? 'active' : '' ?>">
                    <a href="<?= base_url('/dashboard') ?>">
                        <i class="fa fa-tachometer" aria-hidden="true"></i>Dashboard
                    </a>
                </li>
                <li class="<?= (url_is('/profile/my-profile')) ? 'active' : '' ?>">
                    <a href="<?= base_url('/profile/my-profile') ?>">
                        <i class="fa fa-male" aria-hidden="true"></i> My Profile
                    </a>
                </li>
                <li class="<?= (url_is('/search_profile')) ? 'active' : '' ?>">
                    <a href="<?= base_url('/search_profile') ?>">
                        <i class="fa fa-handshake-o" aria-hidden="true"></i>Search Profiles
                    </a>
                </li>
                <li class="<?= (url_is('/interest')) ? 'active' : '' ?>">
                    <a href="<?= base_url('/interest') ?>">
                        <i class="fa fa-heart" aria-hidden="true"></i>Interests
                    </a>
                </li>
                <li class="<?= (url_is('/settings')) ? 'active' : '' ?>">
                    <a href="<?= base_url('/settings') ?>">
                        <i class="fa fa-cog" aria-hidden="true"></i>Setting
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('/logout') ?>">
                        <i class="fa fa-sign-out" aria-hidden="true"></i>Log out
                    </a>
                </li>
            </ul>
        </div>

    </div>
</div>

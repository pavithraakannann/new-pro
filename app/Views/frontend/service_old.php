<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>
<style>
    .form-popup-bg {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        background-color: rgba(0, 0, 0, 0.7) !important;
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        z-index: 1000 !important;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease, visibility 0s 0.3s;
    }

    .form-popup-bg.is-visible {
        opacity: 1;
        visibility: visible;
        transition: opacity 0.3s ease, visibility 0s;
    }

    .form-container {
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        max-width: 600px;
        width: 100%;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        position: relative;
    }

    .close-button {
        position: absolute;
        top: 10px;
        right: 10px;
        background: none;
        border: 1px solid #ccc;
        font-size: 16px;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        cursor: pointer;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
    }

    .error-message {
        color: red;
        font-size: 12px;
    }

    .dropdown-arrow {
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        pointer-events: none;
    }

    @media (max-width: 600px) {
        .form-container {
            padding: 20px;
            width: 95%;
        }
    }
</style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>

<section>
    <div class="blog-main blog-detail">
        <div class="container">
            <div class="row">
                <?php foreach ($listings as $listing): ?>
                    <div class="inn">
                        <div class="lhs">
                            <div class="blog-home-box">
                                <div class="im">
                                    <img src="<?= base_url("uploads/projects/$listing->hero_image") ?>" alt=""
                                        loading="lazy">
                                </div>
                                <div class="txt">
                                    <span class="blog-cate">Wedding</span><span class="blog-cate">Events</span><span
                                        class="blog-cate">Decoration</span>
                                    <?= $listing->content ?>
                                    <div class="d-flex justify-content-end">
                                        <button id="btnOpenForm" class='cta cta-sendint button btn btn-primary'>Enquiry now</button>
                                    </div>

                                </div>

                            </div>
                        </div>
                        <div class="rhs">
                            <div class="blog-com-rhs">
                                <div class="blog-rhs-cate">
                                    <h4>Our Services</h4>
                                    <ul>
                                        <li><a href="#!"><b>Astrology</b></a></li>
                                        <li><a href="#!"><b>Matrimony</b></a></li>
                                        <li><a href="#!"><b>Wedding Events</b></a></li>
                                        <li><a href="#!"><b>Catering Services</b></a></li>
                                        <li><a href="#!"><b>Celebrity’s Event Management </b></a></li>
                                        <li><a href="#!"><b>Corporate Events</b></a></li>
                                        <li><a href="#!"><b>Photography for Auspicious Day</b></a></li>
                                        <li><a href="#!"><b>Mehndi Ceremony</b></a></li>
                                        <li><a href="#!"><b>Spiritual and Joy Tourism and Jolly </b></a></li>
                                        <li><a href="#!"><b>Legal Service</b></a></li>
                                    </ul>
                                </div>
                                <div class="hot-page2-hom-pre blog-rhs-trends">
                                                <h4>Recent Blogs</h4>
                                                <ul>
                                                    <?php foreach ($blogs as $blog): ?>
                                                        <li>
                                                            <div class="hot-page2-hom-pre-1">
                                                                <img src="<?= base_url("uploads/blogs/$blog->hero_image") ?>"
                                                                    alt="<?= esc($blog->heading) ?>" loading="lazy">
                                                            </div>
                                                            <div class="hot-page2-hom-pre-2">
                                                                <h5><?= esc($blog->heading) ?></h5>
                                                            </div>
                                                            <a href="<?= base_url("blog/$blog->slug") ?>" class="fclick"></a>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>

                                <!--TOP POSTS-->
                                <!-- SOCIAL MEDIA START-->
                                <div class="blog-soci mt-4">
                                    <h4>Social media</h4>
                                    <ul>
                                        <li><a target="_blank" href="#!" class="sm-fb-big"><b>3k</b> Facebook</a></li>
                                        <li><a target="_blank" href="#!" class="sm-tw-big"><b>10K</b> Twitter</a></li>
                                        <li><a target="_blank" href="#!" class="sm-li-big"><b>1k</b> Linkedin</a></li>
                                        <li><a target="_blank" href="#!" class="sm-yt-big"><b>100K</b> Youtube</a></li>
                                    </ul>
                                </div>
                                <!-- SOCIAL MEDIA END-->
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="blog-rel slid-inn">
        <div class="container">
            <div class="row">
                <div class="home-tit">
                    <p>Blog & Articles</p>
                    <h2><span>Our blogs</span></h2>
                </div>
                <div class="cus-revi">
                    <ul class="slider3">
                        <?php foreach ($blogs as $blog): ?>
                            <li>
                                <div class="blog-home-box">
                                    <div class="im ">
                                        <img src="<?= base_url("uploads/blogs/$blog->hero_image") ?>" alt="" loading="lazy">
                                        <span class="blog-date">Posted Date :
                                            <?= esc(date('d-m-y', strtotime($blog->created_on))) ?>
                                        </span>
                                    </div>
                                    <div class="txt ">
                                        <h2><?= esc($blog->heading) ?></h2>
                                        <p><?= esc($blog->meta_description) ?></p>
                                        <a href="<?= base_url("blog/$blog->slug") ?>" class="cta-dark">
                                            <span>Read more</span>
                                        </a>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="form-popup-bg">
    <div class="form-container">
        <button id="btnCloseForm" class="close-button">X</button>
        <h1>Enquiry Form</h1>
        <p>For more information, please complete this form.</p>
        <div id="successPopup" class="popup-message" style="display:none;">
            <p>Thank you for your enquiry! We will get back to you shortly.</p>
        </div>

        <form id="enquiryForm" method="POST" action="<?= base_url('forms/public/enquiry') ?>" onsubmit="return validateForm(event)">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Enter name..." required />
                <span class="error-message" id="name-error"></span>
            </div>

            <div class="form-group">
                <label for="email">E-Mail Address</label>
                <input type="email" id="email" name="email" placeholder="Enter email..." required />
                <span class="error-message" id="email-error"></span>
            </div>

            <div class="form-group">
                <label for="telephone">Phone Number</label>
                <input type="text" id="telephone" name="telephone" placeholder="Enter telephone number..." required />
                <span class="error-message" id="telephone-error"></span>
            </div>

            <div class="form-group">
                <label for="service">Select Service</label>
                <select id="service" name="service" required>
                    <option value="">Select a service</option>
                    <option value="Astrology">Astrology</option>
                    <option value="Matrimony">Matrimony</option>
                    <option value="Wedding Events">Wedding Events</option>
                    <option value="Catering Services">Catering Services</option>
                    <option value="Celebrity’s Event Management">Celebrity’s Event Management</option>
                    <option value="Corporate Events">Corporate Events</option>
                    <option value="Photography for Auspicious Day">Photography for Auspicious Day</option>
                    <option value="Mehndi Ceremony">Mehndi Ceremony</option>
                    <option value="Spiritual and Joy Tourism and Jolly">Spiritual and Joy Tourism and Jolly</option>
                    <option value="Legal Service">Legal Service</option>
                </select>
                <span class="error-message" id="service-error"></span>
            </div>

            <div class="form-group">
                <label for="comments">Comments</label>
                <textarea id="comments" name="comments" placeholder="Enter your comments..." required></textarea>
                <span class="error-message" id="comments-error"></span>
            </div>

            <div class="d-flex justify-content-center">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#btnOpenForm').on('click', function(event) {
            event.preventDefault();
            $('.form-popup-bg').addClass('is-visible');
        });

        $('#btnCloseForm').on('click', function(event) {
            event.preventDefault();
            $('.form-popup-bg').removeClass('is-visible');
        });

        $('.form-popup-bg').on('click', function(event) {
            if ($(event.target).is('.form-popup-bg')) {
                event.preventDefault();
                $('.form-popup-bg').removeClass('is-visible');
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        $('#btnCloseForm').on('click', function(event) {
            event.preventDefault();
            $('.form-popup-bg').removeClass('is-visible');
        });

        $('.form-popup-bg').on('click', function(event) {
            if ($(event.target).is('.form-popup-bg')) {
                event.preventDefault();
                $('.form-popup-bg').removeClass('is-visible');
            }
        });

        $("#enquiryForm").on("submit", function(event) {
            event.preventDefault(); 
            let isValid = validateForm();

            if (isValid) {
                $("#successPopup").fadeIn();

                setTimeout(() => {
                    this.submit(); 
                }, 2000); 
            }
        });

        function validateForm() {
            let isValid = true;
            $(".error-message").text("");

            let name = $("#name").val().trim();
            if (name === "") {
                $("#name").next(".error-message").text("Name is required.");
                isValid = false;
            }

            let email = $("#email").val().trim();
            let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email === "") {
                $("#email").next(".error-message").text("Email is required.");
                isValid = false;
            } else if (!emailPattern.test(email)) {
                $("#email").next(".error-message").text("Enter a valid email address.");
                isValid = false;
            }

            let telephone = $("#telephone").val().trim();
            let phonePattern = /^[0-9]{10}$/;
            if (telephone === "") {
                $("#telephone").next(".error-message").text("Phone number is required.");
                isValid = false;
            } else if (!phonePattern.test(telephone)) {
                $("#telephone").next(".error-message").text("Enter a valid 10-digit phone number.");
                isValid = false;
            }

            let service = $("#service").val();
            if (service === "") {
                $("#service").next(".error-message").text("Please select a service.");
                isValid = false;
            }

            let comments = $("#comments").val().trim();
            if (comments === "") {
                $("#comments").next(".error-message").text("Comments cannot be empty.");
                isValid = false;
            }

            return isValid;
        }
    });
</script>
<?= $this->endSection() ?>
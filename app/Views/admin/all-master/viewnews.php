<?= $this->extend('layout/admin/main') ?>
<?= $this->section('head') ?>

<link rel="stylesheet" type="text/css" media="screen" href=" <?= base_url("admin/assets/css/simple-datatables.css") ?>" />
<script src="<?= base_url("admin/assets/js/simple-datatables.js") ?>"></script>
<script src="<?= base_url("admin/assets/js/init-datatables.js") ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section>
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <?php foreach ($news as $index => $item) : ?>
                    <div class="main-container fl-wrap fix-container-init">

                        <div class="single-post-header fl-wrap">
                            <!-- <a class="post-category-marker" href="category.html">Technology</a> -->
                            <div class="clearfix"></div>
                            <h1><?= $item->title ?></h1>
                            
                            <div class="clearfix"></div>
                            <div class="author-link"><a href="author-single.html"><img src="<?= base_url() ?>uploads/news/x3.jpg" alt=""> <span>By Mark Rose</span></a></div>
                            <span class="post-date"><i class="far fa-clock"><?= $item->created_date ?></i></span>
                            <ul class="post-opt">
                                <li><i class="far fa-comments-alt"></i> 4 </li>
                                <li><i class="fal fa-eye"></i> 980 </li>
                            </ul>
                        </div>
                        <!-- single-post-header end   -->
                        <!-- single-post-media   -->
                        <div class="single-post-media fl-wrap">
                            <div class="single-slider-wrap fl-wrap">
                                <div class="single-slider fl-wrap">
                                    <div class="swiper-container">
                                        <div class="swiper-wrapper lightgallery">
                                            <!-- swiper-slide   -->
                                            <div class="swiper-slide hov_zoom">
                                                <img src="<?= base_url() ?>uploads/news/x3.jpg" alt="">
                                                <a href="images/all/20.jpg" class="box-media-zoom   popup-image"><i class="fas fa-search"></i></a>
                                                <span class="post-media_title pmd_vis">© Image Copyrights Title</span>
                                            </div>
                                            <!-- swiper-slide end   -->
                                            <!-- swiper-slide   -->
                                            <div class="swiper-slide hov_zoom">
                                                <img src="<?= base_url() ?>uploads/news/x3.jpg" alt="">
                                                <a href="images/all/13.jpg" class="box-media-zoom   popup-image"><i class="fas fa-search"></i></a>
                                                <span class="post-media_title pmd_vis">© Image Copyrights Title</span>
                                            </div>
                                            <!-- swiper-slide end   -->
                                            <!-- swiper-slide   -->
                                            <div class="swiper-slide hov_zoom">
                                                <img src="<?= base_url() ?>uploads/news/x3.jpg" alt="">
                                                <a href="images/all/15.jpg" class="box-media-zoom   popup-image"><i class="fas fa-search"></i></a>
                                                <span class="post-media_title pmd_vis">© Image Copyrights Title</span>
                                            </div>
                                            <!-- swiper-slide end   -->
                                        </div>
                                    </div>
                                </div>
                                <div class="ss-slider-controls2">
                                    <div class="ss-slider-pagination pag-style"></div>
                                </div>
                                <div class="ss-slider-cont ss-slider-cont-prev"><i class="fas fa-caret-left"></i></div>
                                <div class="ss-slider-cont ss-slider-cont-next"><i class="fas fa-caret-right"></i></div>
                            </div>
                        </div>
                        <!-- single-post-media end   -->
                        <!-- single-post-content   -->
                        <div class="single-post-content spc_column fl-wrap">
                            <div class="single-post-content_column">
                                <div class="share-holder ver-share fl-wrap">
                                    <div class="share-title">Share This <br> Article:</div>
                                    <div class="share-container  isShare"></div>
                                </div>
                            </div>
                            <div class="fs-wrap smpar fl-wrap">
                                <div class="fontSize"><span class="fs_title">Font size: </span><input type="text" class="rage-slider" data-step="1" data-min="12" data-max="15" value="12"></div>
                                <div class="show-more-snopt smact"><i class="fal fa-ellipsis-v"></i></div>
                                <div class="show-more-snopt-tooltip">
                                    <a href="#comments" class="custom-scroll-link"> <i class="fas fa-comment-alt"></i> Write a Comment</a>
                                    <a href="#"> <i class="fas fa-exclamation-triangle"></i> Report </a>
                                </div>
                                <a class="print-btn" href="javascript:window.print()" data-microtip-position="bottom"><span>Print</span><i class="fal fa-print"></i></a>
                            </div>
                            <div class="clearfix"></div>
                            <div class="single-post-content_text" id="font_chage">
                                <p class="has-drop-cap"><?= $item->description ?></p>



                            </div>
                        </div>
                        <!-- single-post-content  end   -->

                        <!-- post-author-->

                        <!--post-author end-->

                    </div>
            </div>
        <?php endforeach ?>

        </div>
        <div class="limit-box fl-wrap"></div>
    </div>
</section>



<?= $this->endSection() ?>
<?= $this->section('footer') ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script>
    function sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }
    $(document).ready(() => {
        const forms = {
            __init: () => {
                $('.fetch-form').submit(async function(e) {
                    try {
                        e.preventDefault();
                        $(this).children('.msg-block').html("");

                        const url = $(this).attr('action');;
                        const formdata = new FormData(this);
                        const reload = $(this).data('reload');

                        const options = {
                            method: 'POST',
                            mode: 'cors',
                            cache: 'no-cache',
                            credentials: 'same-origin',
                            body: formdata,
                        }
                        const rawdata = await fetch(url, options);
                        let res = await rawdata.json();

                        if (res.status === "success") {
                            $(this).children('.msg-block').html(forms.html_success(res.msg));

                            if (reload == true) {
                                await sleep(1000);
                                window.location.reload();
                            }


                        } else if (res.status === "bad") {

                            if (typeof res.errors === "string") {
                                $(this).children('.msg-block').html(forms.html_error(res.errors));
                            } else {
                                let errors = Object.values(res.errors);
                                $(this).children('.msg-block').html(forms.html_error(errors.join("<br>")));
                            }

                        }
                    } catch (e) {
                        console.log(e);
                        return Promise.reject(new Error("fetch error"))
                    }

                })
                $(document).on("click", ".remove-parent", function() {
                    $(this).parent().remove();
                })
            },
            html_error: (data) => {
                return `<div class="mt-3 flex items-center rounded bg-lightred p-3 text-white"><div>${data} </div> <button type="button" class="ml-auto hover:opacity-50 rotate-0 hover:rotate-180 transition-all duration-300 remove-parent">
                    <svg class="w-5 h-5" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M24.2929 6.29289L6.29289 24.2929C6.10536 24.4804 6 24.7348 6 25C6 25.2652 6.10536 25.5196 6.29289 25.7071C6.48043 25.8946 6.73478 26 7 26C7.26522 26 7.51957 25.8946 7.70711 25.7071L25.7071 7.70711C25.8946 7.51957 26 7.26522 26 7C26 6.73478 25.8946 6.48043 25.7071 6.29289C25.5196 6.10536 25.2652 6 25 6C24.7348 6 24.4804 6.10536 24.2929 6.29289Z" fill="currentcolor"></path>
                    <path d="M7.70711 6.29289C7.51957 6.10536 7.26522 6 7 6C6.73478 6 6.48043 6.10536 6.29289 6.29289C6.10536 6.48043 6 6.73478 6 7C6 7.26522 6.10536 7.51957 6.29289 7.70711L24.2929 25.7071C24.4804 25.8946 24.7348 26 25 26C25.2652 26 25.5196 25.8946 25.7071 25.7071C25.8946 25.5196 26 25.2652 26 25C26 24.7348 25.8946 24.4804 25.7071 24.2929L7.70711 6.29289Z" fill="currentcolor"></path>
                    </svg>
                    </button></div>`;
            },
            html_success: (data) => {
                return `<div class="rounded bg-lightgreen-100 p-3 mt-3 text-black">${data}</div>`;
            }
        }
        forms.__init();

        const editModal = {

            __init: () => {
                const myModalEl = document.getElementById('edit-modal')
                myModalEl.addEventListener('show.bs.modal', event => {
                    const parent = $(event.relatedTarget).parent();
                    const id = parent.data('id');
                    const name = parent.data('name');
                    const description = parent.data('description');
                    const slug = parent.data('slug');
                    const visiblity = parent.data('visiblity');


                    $("#form-department-id").val(id);

                    $("#form-department-name").val(name);
                    $("#form-department-description").text(description);
                    $("#form-department-slug").val(slug);
                    $("#form-department-visiblity").val(visiblity);
                })
            }
        }
        editModal.__init();
        const deleteModal = {

            __init: () => {
                const myModalEl = document.getElementById('delete-modal')
                myModalEl.addEventListener('show.bs.modal', event => {
                    const parent = $(event.relatedTarget).parent();
                    const id = parent.data('id');
                    $("#delete-id").val(id);

                })
            }
        }
        deleteModal.__init();

    });
</script>

<?= $this->endSection() ?>
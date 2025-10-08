<?= $this->extend('layout/admin/main') ?>
<?= $this->section('head') ?>
<link rel="stylesheet" href="<?= base_url('frontend/assets/css/ck-content.css') ?>">
<style>
    .sticky-top {
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .ck.ck-toolbar {
        background-color: #fff !important;
    }

    .ck.ck-button:not(.ck-disabled):hover,
    a.ck.ck-button:not(.ck-disabled):hover {
        background: #fff !important;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<form action="<?= base_url("api/admin/cms/howitworks/update") ?>" method="post" data-reload="true" autocomplete="off"
    class="grid grid-cols-1 gap-3 fetch-form">
    <input type="hidden" name="id" value="<?= $howitworks->id ?>">
    <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
        <h2 class="text-lg font-semibold">Update How it works </h2>
        <div class="flex items-center gap-2">
            <a href="<?= url_to('howitworks.index') ?>" class="btn px-3 py-2 text-md">Back</a>
            <button type="submit" class="btn px-3 py-2 text-md">Save Changes</button>
        </div>
    </div>
    <div class="msg-block col-span-2">

    </div>
    <div class="flex flex-col gap-7">

        <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                <h2 class="text-sm font-semibold">SEO</h2>
            </div>
            <div class=" grid grid-flow-row gap-4">
                <div
                    class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Slug</label>
                    <input required type="text" value="<?= $howitworks->slug ?>" name="slug" placeholder="... Type"
                        class="form-input">
                </div>
                <div
                    class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Meta Title</label>
                    <input required type="text" value="<?= $howitworks->meta_title ?>" name="meta_title"
                        placeholder="... Type" class="form-input">
                </div>
                <div
                    class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Meta Description</label>
                    <input required type="text" value="<?= $howitworks->meta_description ?>" name="meta_description"
                        placeholder="... Type" class="form-input">
                </div>
            </div>
        </div>
        <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                <h2 class="text-sm font-semibold">How it works Data</h2>
            </div>
            <div class=" grid grid-flow-row gap-4 text-black">
                <div
                    class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Heading One</label>
                    <input required type="text" value="<?= $howitworks->heading1 ?>" name="cms_heading1"
                        placeholder="... Type" class="form-input">
                </div>
                <div class="relative mb-1">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Content One</label>
                    <textarea id="editor" name="cms_content1" rows="2"
                        class="block rounded-lg px-5 pb-4 pt-[38px] w-full text-black dark:text-white bg-white dark:bg-white/5 border border-black/10 dark:border-white/10 appearance-none focus:outline-none focus:ring-0 focus:border-black/10 dark:focus:border-white/10 peer"
                        placeholder=" "><?= $howitworks->content1 ?></textarea>
                </div>
                <div
                    class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Display Image One</label>
                    <input type="file" accept="image/*" require name="hero_image" class="form-input">
                    <div class=" flex justify-center">
                        <img width="500" loading="lazy"
                            src="<?= base_url("/uploads/howitworks/$howitworks->hero_image") ?>" alt="">
                    </div>
                </div>
                <div
                    class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Heading Two</label>
                    <input required type="text" value="<?= $howitworks->heading2 ?>" name="cms_heading2"
                        placeholder="... Type" class="form-input">
                </div>
                <div class="relative mb-1">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Content Two</label>
                    <textarea id="editor" name="cms_content2" rows="2"
                        class="block rounded-lg px-5 pb-4 pt-[38px] w-full text-black dark:text-white bg-white dark:bg-white/5 border border-black/10 dark:border-white/10 appearance-none focus:outline-none focus:ring-0 focus:border-black/10 dark:focus:border-white/10 peer"
                        placeholder=" "><?= $howitworks->content2 ?></textarea>
                </div>
                <div
                    class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Display Image Two</label>
                    <input type="file" accept="image/*" require name="hero_image1" class="form-input">
                    <div class=" flex justify-center">
                        <img width="500" loading="lazy"
                            src="<?= base_url("/uploads/howitworks/$howitworks->hero_image1") ?>" alt="">
                    </div>
                </div>
                <div
                    class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Heading Three</label>
                    <input required type="text" value="<?= $howitworks->heading3 ?>" name="cms_heading3"
                        placeholder="... Type" class="form-input">
                </div>
                <div class="relative mb-1">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Content Three</label>
                    <textarea id="editor" name="cms_content3" rows="2"
                        class="block rounded-lg px-5 pb-4 pt-[38px] w-full text-black dark:text-white bg-white dark:bg-white/5 border border-black/10 dark:border-white/10 appearance-none focus:outline-none focus:ring-0 focus:border-black/10 dark:focus:border-white/10 peer"
                        placeholder=" "><?= $howitworks->content3 ?></textarea>
                </div>
                <div
                    class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Display Image Three</label>
                    <input type="file" accept="image/*" require name="hero_image2" class="form-input">
                    <div class=" flex justify-center">
                        <img width="500" loading="lazy"
                            src="<?= base_url("/uploads/howitworks/$howitworks->hero_image2") ?>" alt="">
                    </div>
                </div>
                <div
                    class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Heading Four</label>
                    <input required type="text" value="<?= $howitworks->heading4 ?>" name="cms_heading4"
                        placeholder="... Type" class="form-input">
                </div>
                <div class="relative mb-1">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Content Four</label>
                    <textarea id="editor" name="cms_content4" rows="2"
                        class="block rounded-lg px-5 pb-4 pt-[38px] w-full text-black dark:text-white bg-white dark:bg-white/5 border border-black/10 dark:border-white/10 appearance-none focus:outline-none focus:ring-0 focus:border-black/10 dark:focus:border-white/10 peer"
                        placeholder=" "><?= $howitworks->content4 ?></textarea>
                </div>
                <div
                    class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Display Image Four</label>
                    <input type="file" accept="image/*" require name="hero_image3" class="form-input">
                    <div class=" flex justify-center">
                        <img width="500" loading="lazy"
                            src="<?= base_url("/uploads/howitworks/$howitworks->hero_image3") ?>" alt="">
                    </div>
                </div>
                <div
                    class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Heading Five</label>
                    <input required type="text" value="<?= $howitworks->heading5 ?>" name="cms_heading5"
                        placeholder="... Type" class="form-input">
                </div>
                <div class="relative mb-1">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Content Five</label>
                    <textarea id="editor" name="cms_content5" rows="2"
                        class="block rounded-lg px-5 pb-4 pt-[38px] w-full text-black dark:text-white bg-white dark:bg-white/5 border border-black/10 dark:border-white/10 appearance-none focus:outline-none focus:ring-0 focus:border-black/10 dark:focus:border-white/10 peer"
                        placeholder=" "><?= $howitworks->content5 ?></textarea>
                </div>
                <div
                    class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Display Image Five</label>
                    <input type="file" accept="image/*" require name="hero_image4" class="form-input">
                    <div class=" flex justify-center">
                        <img width="500" loading="lazy"
                            src="<?= base_url("/uploads/howitworks/$howitworks->hero_image4") ?>" alt="">
                    </div>
                </div>
                <div
                    class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Heading Six</label>
                    <input required type="text" value="<?= $howitworks->heading6 ?>" name="cms_heading6"
                        placeholder="... Type" class="form-input">
                </div>
                <div class="relative mb-1">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Content Six</label>
                    <textarea id="editor" name="cms_content6" rows="2"
                        class="block rounded-lg px-5 pb-4 pt-[38px] w-full text-black dark:text-white bg-white dark:bg-white/5 border border-black/10 dark:border-white/10 appearance-none focus:outline-none focus:ring-0 focus:border-black/10 dark:focus:border-white/10 peer"
                        placeholder=" "><?= $howitworks->content6 ?></textarea>
                </div>
                <div
                    class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Display Image Six</label>
                    <input type="file" accept="image/*" require name="hero_image5" class="form-input">
                    <div class=" flex justify-center">
                        <img width="500" loading="lazy"
                            src="<?= base_url("/uploads/howitworks/$howitworks->hero_image5") ?>" alt="">
                    </div>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Status</label>
                    <?= form_dropdown('visibility', $Options['visibility'], $howitworks->visibility, 'required class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
            </div>
        </div>
    </div>
</form>



<?= $this->endSection() ?>
<?= $this->section('footer') ?>

<script src="<?= base_url('admin/assets/js/ckeditor/build/ckeditor.js') ?>"></script>
<style src="<?= base_url('admin/assets/js/ckeditor/build/style.css') ?>"></style>
<script>
    function sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }
    $(document).ready(() => {
        const forms = {
            __init: () => {
                $('.fetch-form').submit(async function (e) {
                    try {
                        e.preventDefault();
                        $(this).children('.msg-block').html("");

                        const url = $(this).attr('action');;
                        const formdata = new FormData(this);
                        const reload = $(this).data('reload');
                        const success_redirect = $(this).data('success-redirect');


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
                                if (success_redirect) {
                                    window.location = success_redirect;
                                } else {
                                    window.location.reload();
                                }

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
                $(document).on("click", ".remove-parent", function () {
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
    });
</script>
<?= $this->endSection() ?>
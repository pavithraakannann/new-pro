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
        background-color: #000 !important;
    }

    .ck.ck-toolbar.ck-toolbar_grouping {
        display: none !important;
    }

    .empire {
        background-color: #fff !important;
        color: #000 !important;
    }
    .ck.ck-button:not(.ck-disabled):hover, a.ck.ck-button:not(.ck-disabled):hover {
    background: #fff !important;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="grid grid-cols-1 gap-3">
    <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
        <h2 class="text-lg font-semibold">View highlights</h2>
        <div class="flex items-center gap-2">
            <a href="<?= url_to('banners.index') ?>" class="btn px-3 py-2 text-md">Back</a>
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
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Slug</label>
                    <input disabled type="text" value="<?= $banners->slug ?>" name="slug" placeholder="... Type" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Meta Title</label>
                    <input disabled type="text" value="<?= $banners->meta_title ?>" name="meta_title" placeholder="... Type" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Meta Description</label>
                    <input disabled type="text" value="<?= $banners->meta_description ?>" name="meta_description" placeholder="... Type" class="form-input">
                </div>
            </div>
        </div>
        <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                <h2 class="text-sm font-semibold">Banner Data</h2>
            </div>
            <div class=" grid grid-flow-row gap-4 text-black">
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Heading</label>
                    <input disabled type="text" value="<?= $banners->heading ?>" name="cms_heading" placeholder="... Type" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Heading One</label>
                    <input disabled type="text" value="<?= $banners->heading1 ?>" name="cms_heading" placeholder="... Type" class="form-input">
                </div>
                <div class="relative mb-1">
                    <div class="bg-white dark:bg-black text-black dark:text-white rounded-lg  mb-4 sticky-top" id="document-editor__toolbar"></div>
                    <div name="cms_content" rows="2" class="block rounded-lg px-5 pb-4 pt-[38px] w-full text-black dark:text-white bg-white dark:bg-white/5 border border-black/10 dark:border-white/10 appearance-none focus:outline-none focus:ring-0 focus:border-black/10 dark:focus:border-white/10 peer empire" placeholder=" "><?= $banners->content ?></div>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Display Image (Recommended 16:9)</label>
                    <div class="flex justify-center">
                        <img width="500" loading="lazy" src="<?= base_url("/uploads/banners/$banners->hero_image") ?>" alt="">
                    </div>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Secondary Display Image (Recommended 16:9)</label>
                    <div class="flex justify-center">
                        <img width="500" loading="lazy" src="<?= base_url("/uploads/banners/$banners->hero_image1") ?>" alt="">
                    </div>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10 dark:border-white/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Third Display Image (Recommended 16:9)</label>
                    <div class="flex justify-center">
                        <img width="500" loading="lazy" src="<?= base_url("/uploads/banners/$banners->hero_image2") ?>" alt="">
                    </div>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Status</label>
                    <?= form_dropdown('visibility', $Options['visibility'], $banners->visibility, 'required class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
            </div>
        </div>
    </div>
</div>



<?= $this->endSection() ?>
<?= $this->section('footer') ?>

<script src="<?= base_url('admin/assets/js/ckeditor/build/ckeditor.js') ?>"></script>
<style src="<?= base_url('admin/assets/js/ckeditor/build/style.css') ?>"></style>
<script>
    $(document).ready(() => {
        ClassicEditor
            .create(document.querySelector('#editor'), {
                readOnly: true, // Set to true for view-only mode
                toolbar: {
                    items: [
                        'heading',
                        '|', 'bold', 'italic', 'strikethrough', 'subscript', 'superscript', 'code',
                        '|', 'link', 'uploadImage', 'blockQuote', 'codeBlock',
                        '|', 'bulletedList', 'numberedList', 'todoList', 'outdent', 'indent'
                    ],
                    shouldNotGroupWhenFull: false
                }
            })
            .then(editor => {
                window.editor = editor;
                document.querySelector('#document-editor__toolbar').appendChild(editor.ui.view.toolbar.element);
            })
            .catch(handleSampleError);

        function handleSampleError(error) {
            const issueUrl = 'https://github.com/ckeditor/ckeditor5/issues';
            const message = [
                'Oops, something went wrong!',
                `Please, report the following error on ${ issueUrl } with the build id "1ftwbosfobib-32rhnh6therg" and the error stack trace:`
            ].join('\n');
            console.error(message);
            console.error(error);
        }
    });
</script>
<?= $this->endSection() ?>
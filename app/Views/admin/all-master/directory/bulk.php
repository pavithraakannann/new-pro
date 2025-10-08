<?= $this->extend('layout/admin/main') ?>
<?= $this->section('head') ?>
<!-- <link rel="stylesheet" href="<?= base_url('frontend/assets/css/ck-content.css') ?>"> -->
<style>
    .sticky-top {
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .col-span-3 {
        grid-column: span 3/span 3;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if ($errors = validation_list_errors('alert-info-list')) : ?>
    <div class="grid grid-cols-12 md:grid-cols-3 gap-3 mb-3">
        <?= $errors ?>
    </div>

<?php endif; ?>

<form action="<?= base_url("admin/all-master/directory/bulk-upload") ?>" enctype="multipart/form-data" method="post" data-reload="true" class="grid grid-cols-1 gap-3">

    <div class="flex flex-wrap items-start justify-between gap-3 mb-4" style="
    position: sticky;
    top: 0;
    background: #1c1c1c;
    z-index: 1;
">
        <h2 class="text-lg font-semibold">Bulk Upload Directory</h2> 
       
        <div class="flex items-center gap-2">
            <a href="<?= base_url('admin/all-master/directory') ?>" class="btn px-2 py-[5px] text-xs">Back</a>
            <a download title="download CSV template" href="<?= base_url('admin/csv/Directory Bulk Upload template .csv') ?>" class="btn px-2 py-[5px] text-xs">CSV Template</a>
            <button type="submit" class="btn px-2 py-[5px] text-xs">Save</button>
        </div>
    </div>


    <div class="msg-block col-span-2">

    </div>
    <div class="flex flex-col gap-7">
        <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">

            <div class="grid grid-cols-12 ">
                

                <div class="mt-2 flex justify-center rounded-lg  px-6 pt-5 pb-6">
                    <div class="space-y-1 text-center">


                        <label for="file-upload-edit" class="flex text-sm text-gray-600">
                            <div class="relative cursor-pointer rounded-lg bg-black/5 dark:bg-white/5 py-1.5 px-2 text-xs text-black dark:text-white focus-within:outline-none focus-within:ring-0 focus-within:ring-offset-0">
                                <span>Upload a CSV</span>
                                <input id="file-upload-edit" required name="csvfile" type="file" accept=".csv" class="mt-3" />
                            </div>

                        </label>

                    </div>
                </div>
                

            </div>
        </div>


    </div>

</form>



<?= $this->endSection() ?>
<?= $this->section('footer') ?>


<?= $this->endSection() ?>
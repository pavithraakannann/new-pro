<?= $this->extend('layout/admin/main') ?>

<?= $this->section('head') ?>

<?= $this->endSection() ?>

<?= $this->section('content') ?>


<div class="flex flex-wrap items-start justify-between gap-3 mb-4">
    <h2 class="text-lg font-semibold">Search All</h2>
    <div class="flex gap-3">
        <a href="<?= base_url('admin/all-master/directory/dashboard') ?>" class="btn px-2 py-[5px] text-xs">Dashboard</a>
        <a href="<?= base_url('admin/all-master/directory') ?>" class="btn px-2 py-[5px] text-xs">Back</a>
    </div>
</div>
 
<form class="flex w-full gap-3 items-center">
    <div class="w-full flex gap-3  relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/20">

        <input type="text" name="id" placeholder="Enter name, phone-number, email ..." class="select2 form-select !bg-none py-2.5 px-4 w-full text-black dark:text-white border border-black/20 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;">
        <div>
            <button type="submit" class="btn reload-datatable">Search</button>
        </div>
    </div>

</form>

<?php if ($company_id ?? false): ?>
    <div class="text-5xl font-semibold mt-8 text-center">No Result found on this <?= $company_id ?></div>
<?php endif; ?>

<?= $this->endSection() ?>
<?= $this->section('footer') ?>


<?= $this->endSection() ?>
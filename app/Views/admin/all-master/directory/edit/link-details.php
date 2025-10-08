<?= $this->extend('layout/admin/main') ?>
<?= $this->section('head') ?>

<style>
    .sticky-top {
        position: sticky;
        top: 0;
        z-index: 10;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<form action="<?= base_url("admin/all-master/directory/edit/link-details") ?>" method="post" data-reload="true" autocomplete="off" class="grid grid-cols-1 gap-3 fetch-form">

    <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
        <h2 class="text-lg font-semibold">Edit Link Details</h2>
        <div class="flex items-center gap-2">
            <a href="<?= base_url("admin/all-master/directory/view/$directory->id") ?>" class="btn px-2 py-[5px] text-xs">Back</a>
            <button type="submit" class="btn px-2 py-[5px] text-xs">Save Changes</button>
        </div>
    </div>
    <div class="msg-block col-span-2">

    </div>
    <div class="flex flex-col gap-7">

        <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">

            <div class=" grid grid-flow-row gap-4">
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Company Id</label>
                    <?= form_input([
                        'type'  => 'text',
                        'name'  => 'id',
                        'value' => $directory->id,
                        'class' => 'form-input',
                        'readonly' => true
                    ]) ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Email Contact</label>
                    <?= form_input([
                        'type'  => 'text',
                        'name'  => 'emailcontact',
                        'value' => $directory->emailcontact,
                        'class' => 'form-input',
                    ]) ?>
                </div>
                <div class="flex gap-3">
                    <div class="w-full relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                        <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Email Id</label>
                        <?= form_input([
                            'type'  => 'text',
                            'name'  => 'email_id',
                            'value' => $directory->email_id,
                            'class' => 'form-input',
                        ]) ?>
                    </div>
                    <div class="w-full relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                        <?= form_dropdown('email_id_status', $Options['switch'], $directory->email_id_status, ' class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                    </div>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Directory Email Contact:</label>
                    <?= form_input([
                        'type'  => 'text',
                        'name'  => 'alteremail_con',
                        'value' => $directory->alteremail_con,
                        'class' => 'form-input',
                    ]) ?>
                </div>

                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Directory Email Id</label>
                    <?= form_input([
                        'type'  => 'text',
                        'name'  => 'alter_email',
                        'value' => $directory->alter_email,
                        'class' => 'form-input',
                    ]) ?>
                </div>
                <div class="flex gap-3">
                    <div class="w-full relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                        <label class="block text-xs text-black/80 dark:text-white/40 mb-1"> Website url</label>
                        <?= form_input([
                            'type'  => 'text',
                            'name'  => 'website_url',
                            'value' => $directory->website_url,
                            'class' => 'form-input',
                        ]) ?>
                    </div>
                    <div class="w-full relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                        <?= form_dropdown('website_status', $Options['numeric_switch'], $directory->website_status, ' class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                    </div>
                </div>
                <div class="flex gap-3">
                    <div class="w-full relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                        <label class="block text-xs text-black/80 dark:text-white/40 mb-1">skymatrimony Website url</label>
                        <?= form_input([
                            'type'  => 'text',
                            'name'  => 'skymatrimony_web_url',
                            'value' => $directory->skymatrimony_web_url,
                            'class' => 'form-input',
                        ]) ?>
                    </div>
                    <div class="w-full relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                        <?= form_dropdown('skymatrimony_web_status', $Options['numeric_switch'], $directory->skymatrimony_web_status, ' class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                    </div>
                </div>
                <div class="flex gap-3">
                    <div class="w-full relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                        <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Ebook url</label>
                        <?= form_input([
                            'type'  => 'text',
                            'name'  => 'ebook_url',
                            'value' => $directory->ebook_url,
                            'class' => 'form-input',
                        ]) ?>
                    </div>
                    <div class="w-full relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                        <?= form_dropdown('ebook_url_status', $Options['numeric_switch'], $directory->ebook_url_status, ' class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                    </div>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Email More Description</label>


                    <textarea name="email_describ" class="block rounded-lg px-5 pb-4 pt-[38px] w-full text-black dark:text-white bg-white dark:bg-white/5 border border-black/50 dark:border-white/10 appearance-none focus:outline-none focus:ring-0 focus:border-black/50 dark:focus:border-white/10 peer" rows="3"><?= $directory->email_describ ?></textarea>
                </div>


            </div>
        </div>



    </div>





</form>



<?= $this->endSection() ?>
<?= $this->section('footer') ?>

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




    });
</script>
<?= $this->endSection() ?>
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

<form action="<?= base_url("admin/all-master/directory/create") ?>" enctype="multipart/form-data" method="post" data-reload="true" class="grid grid-cols-1 gap-3">

    <div class="flex flex-wrap items-start justify-between gap-3 mb-4" style="
    position: sticky;
    top: 0;
    background: #FFF;
    z-index: 1;
">
        <h2 class="text-lg font-semibold">Create Directory</h2>
        <div class="flex items-center gap-2">
            <a href="<?= base_url('admin/all-master/directory') ?>" class="btn px-2 py-[5px] text-xs">Back</a>
            <button type="submit" class="btn px-2 py-[5px] text-xs">Save</button>
        </div>
    </div>


    <div class="msg-block col-span-2">

    </div>
    <div class="flex flex-col gap-7">
        <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">

            <div class="grid grid-cols-12 md:grid-cols-3 gap-3">
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Company name</label>
                    <input type="text" required minlength="2" placeholder="...Type Company name" value="<?= old('company_name') ?>" name="company_name" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Company ID</label>
                    <input type="text"  minlength="2" placeholder="...Type Company Id" value="<?= old('company_id') ?>" name="company_id" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Contact Person</label>
                    <input type="text"  minlength="2" placeholder="...Type Conatact Person " value="<?= old('contact_person') ?>" name="contact_person" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Contact </label>
                    <input type="text" required minlength="2" placeholder="...Type contact  " value="<?= old('contact') ?>" name="contact" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Alter Contact Name </label>
                    <input type="text"  minlength="2" placeholder="...Type alter contact " value="<?= old('alter_contact') ?>" name="alter_contact" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Alter Contact Number </label>
                    <input type="text"  minlength="2" placeholder="...Type alter contact " value="<?= old('alternumber') ?>" name="alternumber" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Email </label>
                    <input type="text"  minlength="2" placeholder="...Type email " value="<?= old('email') ?>" name="email" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Alter Email </label>
                    <input type="text"  minlength="2" placeholder="...Type email " value="<?= old('alter_email') ?>" name="alter_email" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Address </label>
                    <input type="text"  minlength="2" placeholder="...Type Address " value="<?= old('address') ?>" name="address" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Address - secondary </label>
                    <input type="text"  minlength="2" placeholder="...Type secondary address " value="<?= old('address_secondary') ?>" name="address_secondary" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">City </label>
                    <input type="text"  minlength="2" placeholder="...Type City " value="<?= old('city') ?>" name="city" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">State </label>
                    <input type="text"  minlength="2" placeholder="...Type State " value="<?= old('state') ?>" name="state" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Street </label>
                    <input type="text"  minlength="2" placeholder="...Type Street " value="<?= old('street') ?>" name="street" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Country </label>
                    <input type="text"  minlength="2" placeholder="...Type Country " value="<?= old('country') ?>" name="country" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Postal </label>
                    <input type="text"   minlength="2" placeholder="...Type Country " value="<?= old('postal') ?>" name="postal" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Category</label>
                    <?= form_dropdown('category', $Options['categories'], old('category'), 'id="dir-category"   width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-2.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Sub Category</label>
                    <?= form_dropdown('sub_category', [], old('sub_category'), ' id="sub-dir-category"   width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-2.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Listing Category</label>
                    <?= form_dropdown('listing', $Options['listing'], old('listing'), ' id="sub-dir-category"  width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-2.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Latitude </label>
                    <input type="text"   minlength="2" placeholder="...Type Latitude " value="<?= old('latitude') ?>" name="latitude" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Longitude </label>
                    <input type="text"   minlength="2" placeholder="...Type longitude " value="<?= old('longitude') ?>" name="longitude" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Website Url </label>
                    <input type="text"  minlength="2" placeholder="...Type web url " value="<?= old('web_url') ?>" name="web_url" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">skymatrimony Website Url </label>
                    <input type="text"  minlength="2" placeholder="...Type web url " value="<?= old('skymatrimony_web_url') ?>" name="skymatrimony_web_url" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Ebook url </label>
                    <input type="text"  minlength="2" placeholder="...Type web url " value="<?= old('ebook_url') ?>" name="ebook_url" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Delivery City </label>
                    <input type="text"   minlength="2" placeholder="...Type Delivery " value="<?= old('delivery_city') ?>" name="delivery_city" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Delivery street </label>
                    <input type="text"   minlength="2" placeholder="...Type Delivery street " value="<?= old('delivery_street') ?>" name="delivery_street" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Delivery code </label>
                    <input type="text"   minlength="2" placeholder="...Type Delivery code " value="<?= old('delivery_code') ?>" name="delivery_code" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Delivery State </label>
                    <input type="text"   minlength="2" placeholder="...Type Delivery code " value="<?= old('delivery_state') ?>" name="delivery_state" class="form-input">
                </div>


                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Near By Location</label>
                    <?= form_dropdown('nb_location', $Options['status'], '', '  class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Website Status</label>
                    <?= form_dropdown('web_status', $Options['status'], '', ' class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Thedipar Website Status</label>
                    <?= form_dropdown('thedi_web_status', $Options['status'], '', ' class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Ebook Status</label>
                    <?= form_dropdown('ebook_status', $Options['status'], '', ' class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Contact Number Status</label>
                    <?= form_dropdown('phoneno_status', $Options['switchstatus'], '', ' class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Email id Status</label>
                    <?= form_dropdown('email_id_status', $Options['switchstatus'], '', ' class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>

                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Visibility Status</label>
                    <?= form_dropdown('visibility_status', $Options['visibility'],  '', ' class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>

                <div class="mt-2 flex justify-center rounded-lg bg-lightpurple/50 dark:bg-white/5 px-6 pt-5 pb-6">
                    <div class="space-y-1 text-center">


                        <label for="file-upload-edit" class="flex text-sm text-gray-600">
                            <div class="relative cursor-pointer rounded-lg bg-black/5 dark:bg-white/5 py-1.5 px-2 text-xs text-black dark:text-white focus-within:outline-none focus-within:ring-0 focus-within:ring-offset-0">
                                <span>Upload a Image file</span>
                                <input id="file-upload-edit"  name="imagefile" type="file" accept="image/*" class="mt-3" />
                            </div>

                        </label>

                    </div>
                </div>
                <div class="mt-2 flex justify-center rounded-lg bg-lightpurple/50 dark:bg-white/5 px-6 pt-5 pb-6">
                    <div class="space-y-1 text-center">


                        <label for="file-ebook-edit" class="flex text-sm text-gray-600">
                            <div class="relative cursor-pointer rounded-lg bg-black/5 dark:bg-white/5 py-1.5 px-2 text-xs text-black dark:text-white focus-within:outline-none focus-within:ring-0 focus-within:ring-offset-0">
                                <span>Upload a Ebook Image file</span>
                                <input id="file-ebook-edit"  name="ebookimage" type="file" accept="image/*" class="mt-3" />
                          </div>

                        </label>
                    </div>
                </div>
                <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6 col-span-3">
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                        <h2 class="text-sm font-semibold">CMS</h2>
                    </div>
                    <div class=" grid grid-flow-row gap-4 text-black">


                        <div class="relative mb-1">

                            <div class="bg-white dark:bg-black text-black dark:text-white rounded-lg  mb-4 sticky-top" id="document-editor__toolbar"></div>
                            <textarea id="editor"  name="cms_content" rows="2" class="block rounded-lg px-5 pb-4 pt-[38px] w-full text-black dark:text-white bg-white dark:bg-white/5 border border-black/50 dark:border-white/10 appearance-none focus:outline-none focus:ring-0 focus:border-black/50 dark:focus:border-white/10 peer" placeholder=" "></textarea>

                        </div>
                    </div>
                </div>

            </div>
        </div>


    </div>

</form>



<?= $this->endSection() ?>
<?= $this->section('footer') ?>

<link rel="stylesheet" href="<?= base_url('admin/assets/js/richtexteditor/richtexteditor/rte_theme_default.css') ?>" />
<script type="text/javascript" src="<?= base_url('admin/assets/js/richtexteditor/richtexteditor/rte.js') ?>"></script>
<script type="text/javascript" src='<?= base_url('admin/assets/js/richtexteditor/richtexteditor/plugins/all_plugins.js') ?>'></script>

<script>
    function sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    const subcategory = JSON.parse(`<?= json_encode($Options['sub_categories']) ?>`);
    $(document).ready(() => {
        //var editor1 = new RichTextEditor("#editor");
        const subcatmap = new Map();
        // subcategory.forEach((subcat) => {

        // });


        $("#dir-category").change(function() {
            const cat = $(this).val();
            console.log(cat);
            const catset = subcategory[cat] ?? []
            console.log(catset)
            $("#sub-dir-category").html("");
            if (catset.length > 0) {
                let domoption = "";

                for (data of catset) {
                    domoption += `<option value="${data.id}">${data.name}</option>`;
                }


                $("#sub-dir-category").html(domoption)
            }


        })

        $("#dir-category").trigger('change');
        // subcategory.map
        console.log(subcategory);
    })
</script>
<?= $this->endSection() ?>
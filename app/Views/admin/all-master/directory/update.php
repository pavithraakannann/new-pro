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


<?php if (session()->getFlashdata('success')) : ?>
    <div class="rounded bg-lightgreen-100 p-3 text-black mb-3 ">
        <?= session()->getFlashdata('success') ?>
    </div>

<?php endif; ?>
<form action="<?= base_url("admin/all-master/directory/update") ?>" enctype="multipart/form-data" method="post" data-reload="true" class="grid grid-cols-1 gap-3">

    <div class="flex flex-wrap items-start justify-between gap-3 mb-4" style="
    position: sticky;
    top: 0;
    background: #1c1c1c;
    z-index: 1;
">
        <input type="hidden" name="id" value="<?= $Dataset->id ?>">
        <h2 class="text-lg font-semibold">Update Directory</h2>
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
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Company name</label>
                    <input type="text" required minlength="2" placeholder="...Type Company name" value="<?= $Dataset->company_name ?>" name="company_name" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Company Id</label>
                    <input type="text" required minlength="2" placeholder="...Type Company Id" value="<?= $Dataset->company_id ?>" name="company_id" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Contact Person</label>
                    <input type="text" required minlength="2" placeholder="...Type Conatact Person " value="<?= $Dataset->contact_person ?>" name="contact_person" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Contact </label>
                    <input type="text" required minlength="2" placeholder="...Type contact  " value="<?= $Dataset->phone_no ?>" name="contact" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Alter Contact Number </label>
                    <input type="text" minlength="2" placeholder="...Type alter contact " value="<?= $Dataset->alternumber ?>" name="alternumber" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Alter Contact Name</label>
                    <input type="text" minlength="2" placeholder="...Type alter contact " value="<?= $Dataset->alter_contact ?>" name="alter_contact" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Email </label>
                    <input type="text" required minlength="2" placeholder="...Type email " value="<?= $Dataset->email_id ?>" name="email" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Alter Email </label>
                    <input type="text" minlength="2" placeholder="...Type email " value="<?= $Dataset->alter_email ?>" name="alter_email" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Address </label>
                    <input type="text" required minlength="2" placeholder="...Type Address " value="<?= $Dataset->address ?>" name="address" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Address - secondary </label>
                    <input type="text" minlength="2" placeholder="...Type secondary address " value="<?= $Dataset->address2 ?>" name="address_secondary" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">City </label>
                    <input type="text" required minlength="2" placeholder="...Type City " value="<?= $Dataset->city ?>" name="city" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">State </label>
                    <input type="text" required minlength="2" placeholder="...Type State " value="<?= $Dataset->state ?>" name="state" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Street </label>
                    <input type="text" required minlength="2" placeholder="...Type Street " value="<?= $Dataset->street  ?>" name="street" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Country </label>
                    <input type="text" required minlength="2" placeholder="...Type Country " value="<?= $Dataset->country ?>" name="country" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Postal </label>
                    <input type="text" minlength="2" placeholder="...Type Country " value="<?= $Dataset->postal_code ?>" name="postal" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Category</label>
                    <?= form_dropdown('category', $Options['categories'], $Dataset->cat_id, 'id="dir-category"  required width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Sub Category</label>
                    <?= form_dropdown('sub_category', [], $Dataset->sub_cat_id, 'data-selected="' . $Dataset->sub_cat_id . '" id="sub-dir-category" required  width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Listing Category</label>
                    <?= form_dropdown('listing', $Options['listing'], $Dataset->listing_type_id, ' id="sub-dir-category" required width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Latitude </label>
                    <input type="text" minlength="2" placeholder="...Type Latitude " value="<?= $Dataset->lat ?>" name="latitude" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Longitude </label>
                    <input type="text" minlength="2" placeholder="...Type longitude " value="<?= $Dataset->lon ?>" name="longitude" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Website Url </label>
                    <input type="text" required minlength="2" placeholder="...Type web url " value="<?= $Dataset->website_url ?>" name="web_url" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">skymatrimony Website Url </label>
                    <input type="text" required minlength="2" placeholder="...Type web url " value="<?= $Dataset->skymatrimony_web_url ?>" name="skymatrimony_web_url" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Ebook url </label>
                    <input type="text" required minlength="2" placeholder="...Type web url " value="<?= $Dataset->ebook_url  ?>" name="ebook_url" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Delivery City </label>
                    <input type="text" minlength="2" placeholder="...Type Delivery " value="<?= $Dataset->delivery_city ?>" name="delivery_city" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Delivery street </label>
                    <input type="text" minlength="2" placeholder="...Type Delivery street " value="<?= $Dataset->delivery_street ?>" name="delivery_street" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Delivery code </label>
                    <input type="text" minlength="2" placeholder="...Type Delivery code " value="<?= $Dataset->delivery_pcode ?>" name="delivery_code" class="form-input">
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Delivery State </label>
                    <input type="text" minlength="2" placeholder="...Type Delivery code " value="<?= $Dataset->delivery_state ?>" name="delivery_state" class="form-input">
                </div>


                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Near By Location</label>
                    <?= form_dropdown('nb_location', $Options['status'], $Dataset->nearby_status, ' class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Website Status</label>
                    <?= form_dropdown('web_status', $Options['status'],  $Dataset->website_status, 'required class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Thedipar Website Status</label>
                    <?= form_dropdown('thedi_web_status', $Options['status'], $Dataset->skymatrimony_web_status, 'required class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Ebook Status</label>
                    <?= form_dropdown('ebook_status', $Options['status'],  $Dataset->ebook_url_status, 'required class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Contact Number Status</label>
                    <?= form_dropdown('phoneno_status', $Options['switchstatus'],  $Dataset->phoneno_status, 'required class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Email id Status</label>
                    <?= form_dropdown('email_id_status', $Options['switchstatus'],  $Dataset->email_id_status, 'required class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/10">
                    <label class="block text-xs text-black/40 dark:text-white/40 mb-1">Visibility Status</label>
                    <?= form_dropdown('visibility_status', $Options['visibility'],  $Dataset->status, 'required class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/10 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <div class="mt-2 flex justify-center rounded-lg bg-lightpurple/50 dark:bg-white/5 px-6 pt-5 pb-6">
                    <div class="space-y-1 text-center">

                        <label for="file-upload-edit" class="flex text-sm text-gray-600">

                            <div class="relative cursor-pointer rounded-lg bg-black/5 dark:bg-white/5 py-1.5 px-2 text-xs text-black dark:text-white focus-within:outline-none focus-within:ring-0 focus-within:ring-offset-0">
                                <span>Upload a Image file</span>
                                <input id="file-upload-edit" name="imagefile" type="file" accept="image/*" class="" />
                            </div>

                        </label>

                        <img width="300" src="<?= base_url("uploads/directory-img/$Dataset->img") ?>" alt="image" srcset="">

                    </div>
                </div>
                <div class="mt-2 flex justify-center rounded-lg bg-lightpurple/50 dark:bg-white/5 px-6 pt-5 pb-6">
                    <div class="space-y-1 text-center">

                        <label for="file-ebook-edit" class="flex text-sm text-gray-600">

                            <div class="relative cursor-pointer rounded-lg bg-black/5 dark:bg-white/5 py-1.5 px-2 text-xs text-black dark:text-white focus-within:outline-none focus-within:ring-0 focus-within:ring-offset-0">
                                <span>Upload a Ebook Image file</span>
                                <input id="file-ebook-edit" name="ebookimage" type="file" accept="image/*" class="" />
                            </div>

                        </label>

                        <img width="300" src="<?= base_url("uploads/directory-img/$Dataset->book_img") ?>" alt="image" srcset="">

                    </div>
                </div>
                <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6 col-span-3">
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                        <h2 class="text-sm font-semibold">CMS</h2>
                    </div>
                    <div class=" grid grid-flow-row gap-4 text-black">


                        <div class="relative mb-1">

                            <div class="bg-white dark:bg-black text-black dark:text-white rounded-lg  mb-4 sticky-top" id="document-editor__toolbar"></div>
                            <textarea id="editor" name="cms_content" rows="2" class="block rounded-lg px-5 pb-4 pt-[38px] w-full text-black dark:text-white bg-white dark:bg-white/5 border border-black/10 dark:border-white/10 appearance-none focus:outline-none focus:ring-0 focus:border-black/10 dark:focus:border-white/10 peer" placeholder=" "><?= $Dataset->cms_content ?></textarea>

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
            Selectedid = $("#sub-dir-category").data('selected')
            if (catset.length > 0) {
                let domoption = "";

                for (data of catset) {


                    if (Selectedid == data.id) {
                        domoption += `<option selected value="${data.id}">${data.name}</option>`;
                    } else {
                        domoption += `<option value="${data.id}">${data.name}</option>`;
                    }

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
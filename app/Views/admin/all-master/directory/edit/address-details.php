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

<form action="<?= base_url("admin/all-master/directory/edit/address-details") ?>" method="post" data-reload="true" autocomplete="off" class="grid grid-cols-1 gap-3 fetch-form">

    <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
        <h2 class="text-lg font-semibold">Edit Address Details</h2>
        <div class="flex items-center gap-2">
            <a href="<?= base_url("admin/all-master/directory/view/$directory->id") ?>" class="btn px-2 py-[5px] text-xs">Back</a>
            <button type="submit" class="btn px-2 py-[5px] text-xs">Save Changes</button>
        </div>
    </div>
    <div class="msg-block col-span-2">

    </div>
    <div class="flex flex-col gap-7">

        <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">

            <div class="flex justify-end">
                <button type="button" class="btn text-black dark:text-white border hover:bg-lightgreen-100 dark:hover:bg-lightgreen-100 border-lightgreen-100 bg-transparent hover:text-black  add-product-input" data-id="<?= $directory->id ?>">
                    Add an address
                </button>
            </div>
            <div class="table-responsive">
                <table class="table-hover text-xs text-xs px-4  mb-3">
                    <thead>
                        <tr>
                            <th class="py-2 text-black">Type</th>
                            <th class="py-2 text-black">Address</th>
                            <th class="py-2 text-black">Status</th>
                            <th class="py-2 text-black">Action</th>

                        </tr>
                    </thead>
                    <tbody id="products_wrapper">
                        <?php foreach ($addresses as  $address) : ?>

                            <tr>
                                <td class="whitespace-nowrap py-2">
                                    <!-- <?= form_input([
                                        'type'  => 'text',
                                        'name'  => 'address_type[]',
                                        'value' => $address->type,
                                        'placeholder' => 'Address Type',
                                        'class' => 'form-input mt-2 py-1.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none; ',
                                    ]) ?> -->

                                    <?= form_dropdown('address_type[]', $Options['types'], $address->type, '  required width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-1.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                                </td>
                                <td class="py-2">
                                    <?= form_input([
                                        'type'  => 'text',
                                        'name'  => 'address_text[]',
                                        'value' => $address->address,
                                        'placeholder' => 'Address Type',
                                        'class' => 'form-input mt-2 py-1.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none; ',
                                    ]) ?>
                                </td>
                                <td class="py-2">
                                    <?= form_dropdown('address_status[]', $Options['status'], $address->status, '  required width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-1.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                                </td>
                                <td class="whitespace-nowrap py-2">
                                    <button type="button" class="btn py-1 px-3 text-[11.5px] delete-tr">Delete</button>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

                <input type="hidden" name="id" value="<?= $directory->id ?>">
            </div>

            <!-- <div class=" grid grid-flow-row gap-4">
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
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Street</label>
                    <?= form_input([
                        'type'  => 'text',
                        'name'  => 'street',
                        'value' => $directory->street,
                        'class' => 'form-input',
                    ]) ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">City</label>
                    <?= form_input([
                        'type'  => 'text',
                        'name'  => 'city',
                        'value' => $directory->city,
                        'class' => 'form-input',
                    ]) ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">state</label>
                    <?= form_input([
                        'type'  => 'text',
                        'name'  => 'state',
                        'value' => $directory->state,
                        'class' => 'form-input',
                    ]) ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Postal code</label>
                    <?= form_input([
                        'type'  => 'text',
                        'name'  => 'postal_code',
                        'value' => $directory->postal_code,
                        'class' => 'form-input',
                    ]) ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Country</label>
                    <?= form_input([
                        'type'  => 'text',
                        'name'  => 'country',
                        'value' => $directory->country,
                        'class' => 'form-input',
                    ]) ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Latitude</label>
                    <?= form_input([
                        'type'  => 'text',
                        'name'  => 'lat',
                        'value' => $directory->lat,
                        'class' => 'form-input',
                    ]) ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">Longitude</label>
                    <?= form_input([
                        'type'  => 'text',
                        'name'  => 'lon',
                        'value' => $directory->lon,
                        'class' => 'form-input',
                    ]) ?>
                </div>
                <div class="relative bg-white dark:bg-white/5 py-4 px-5 rounded-lg border border-black/50 dark:border-white/10">
                    <label class="block text-xs text-black/80 dark:text-white/40 mb-1">nearby_status</label>
                    <?= form_dropdown('nearby_status', $Options['nearby_status'], $directory->nearby_status, '  required width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-2.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>


            </div> -->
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



        const invoice = {
            loading: false,
            __init: function() {

                $(document).on('click', '.delete-tr', function(e) {

                    if ($('#products_wrapper>tr').length > 1) {
                        const tr = $(e.currentTarget).closest('tr').remove();
                    }



                })
                $('body').on('click', '.create-invoice-btn', function() {
                    const tr = $(this);




                    $('#products_wrapper').html('');


                    invoice.addProductInput();
                });





                $(document).on('click', '.add-product-input', function(e) {
                    invoice.addProductInput();
                })
            },

            addProductInput: function() {

                console.log("sdfsd");
                const template = `<tr>
                                    <td class="whitespace-nowrap py-2">
                                         <?= form_dropdown('address_type[]', $Options['types'], '', '  required width="100%" data-placeholder="Select an option" class="select2 form-select !bg-none py-1.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                                    </td>
                                    <td class="py-2">
                                        <input name="address_text[]" required type="text"  placeholder="Enter Full addresss ..." class="form-input ch-inv mt-2 py-1.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;">
                                    </td>
                                    <td class="py-2">
                                        <select class="select2 form-select !bg-none py-1.5 px-4 w-full text-black dark:text-white border border-black/50 dark:border-white/10 rounded-lg placeholder:text-black/20 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;" name="address_status[]" > 
                                            <option>Public</option> 
                                            <option>Private</option> 
                                        </select>
                                    </td>
                                    <td class="whitespace-nowrap py-2">
                                        <button type="button" class="btn py-1 px-3 text-[11.5px] delete-tr">Delete</button>
                                    </td>
                                </tr>`;
                $('#products_wrapper').append(template);
            }
        }

        invoice.__init();
    });
</script>
<?= $this->endSection() ?>
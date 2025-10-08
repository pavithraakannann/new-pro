<?= $this->extend('layout/admin/main') ?>
<?= $this->section('head') ?>

<link rel="stylesheet" type="text/css" media="screen" href=" <?= base_url("admin/assets/css/simple-datatables.css") ?>" />
<script src="<?= base_url("admin/assets/js/simple-datatables.js") ?>"></script>
<script src="<?= base_url("admin/assets/js/init-datatables.js") ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="grid grid-cols-1 gap-7">




    <div class="flex flex-wrap items-start justify-between gap-3 mb-4">

        <h2 class="text-lg font-semibold">View Directory</h2>

    </div>

    <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">

        <form action="" method="post" class="grid grid-cols-12 md:grid-cols-3 gap-3" enctype="multipart/form-data">

            <div class="col-lg-6">
                <div class="col-lg-2">
                    <div class="mb-3">
                        <label for="firstnameInput" class="form-label"> <b>Sub Category:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->sub_cat_name) ?></label></br>

                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b> List Sub Category:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->listing_type) ?></label></br>

                </div>
            </div>


            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Company Name:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->company_name) ?></label> </br>

                </div>
            </div>


            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Conatact Person:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->contact_person) ?></label> </br>

                </div>
            </div>



            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Conatct:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->mobile_no) ?></label> </br>

                </div>
            </div>




            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Alter Conatct:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->alter_contact) ?></label> </br>

                </div>
            </div>

            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Email Id:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->email_id) ?></label> </br>

                </div>
            </div>




            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Email Contact:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->emailcontact) ?></label></br>
                </div>
            </div>




            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Alter Email:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->alter_email) ?></label></br>

                </div>
            </div>




            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Website Url:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->website_url) ?></label></br>

                </div>
            </div>


            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>skymatrimony Website Url:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->skymatrimony_web_url) ?></label> </br>

                </div>
            </div>


            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Ebook Url:</b> <br> <label id="sub"><?= esc($this->data['Dataset'][0]->ebook_url) ?></label> </br>
                </div>
            </div>


            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Street:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->street) ?></label> </br>

                </div>
            </div>



            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>City:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->city) ?></label> </br>

                </div>
            </div>


            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>State:</b> <br> <label id="sub"><?= esc($this->data['Dataset'][0]->state) ?></label> </br>

                </div>
            </div>


            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>postal:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->postal_code) ?></label> </br>

                </div>
            </div>


            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Country:</b> <br> <label id="sub"><?= esc($this->data['Dataset'][0]->country) ?></label> </br>

                </div>
            </div>


            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>latiude:</b> <br> <label id="sub"><?= esc($this->data['Dataset'][0]->lat) ?></label> </br>

                </div>
            </div>



            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Long Latiude:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->lon) ?></label> </br>

                </div>
            </div>


            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Near By Location:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->nearby_status) ?></label> </br>

                </div>
            </div>



            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Dlivery street:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->delivery_street) ?></label> </br>

                </div>
            </div>



            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Delivery State:</b> <br> <label id="sub"><?= esc($this->data['Dataset'][0]->delivery_state) ?></label> </br>

                </div>
            </div>


            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Delivery:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->delivery_pcode) ?></label> </br>

                </div>
            </div>


            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <br><b>Delivery Code:</b> <br> <?= esc($this->data['Dataset'][0]->delivery_pcode) ?></label> </br>

                </div>
            </div>


            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Website Status:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->website_status) ?></label> </br>
                </div>
            </div>



            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Thedipar Website Status:</b> <br> <label id="sub"> <?= esc($this->data['Dataset'][0]->skymatrimony_web_status) ?></label> </br>

                </div>
            </div>



            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Ebook Status:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->ebook_url_status) ?></label> </br>

                </div>
            </div>

            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Email Status:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->email_id_status) ?></label> </br>

                </div>
            </div>






            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Mobile Number Display:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->phoneno_status) ?></label> </br>

                </div>
            </div>




            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Twillo:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->tw_status) ?></label> </br>

                </div>
            </div>



            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="firstnameInput" class="form-label"> <b>Saturday:</b> <br><label id="sub"><?= esc($this->data['Dataset'][0]->saturday) ?></label> </br>

                </div>
            </div>
        </form>
    </div>
</div>


</div>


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
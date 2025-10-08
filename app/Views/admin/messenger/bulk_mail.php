<?= $this->extend('layout/admin/main') ?>
<?= $this->section('head') ?>


<link rel="stylesheet" href="<?= base_url('frontend/assets/css/ck-content.css') ?>">
<link rel="stylesheet" type="text/css" media="screen" href=" <?= base_url("admin/assets/css/select2.css") ?>" />
<style>
    .ck-editor__editable {
        min-height: 200px;
    }

    .ck-content p {
        color: white;
        font-size: 14px;
        font-weight: 400;
        line-height: 24px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="grid grid-cols-1 gap-7">




    <div class="flex flex-wrap items-start justify-between gap-3 mb-4">

        <h2 class="text-lg font-semibold">Bulk Mail</h2>

    </div>


    <form action="<?= base_url('admin/messenger/send-bulk-mail') ?>" method="post" class="messenger-form">
        <div class="mb-4 border border-black/20 dark:border-white/10 rounded-lg">
            <div class="py-2.5 px-4 border-b border-black/20 dark:border-white/10 flex flex-wrap items-center gap-y-3 gap-x-12">
                <p class="text-black/50 dark:text-white/20">TO</p>
                <div class="flex flex-wrap gap-2 flex-1">

                    <?= form_dropdown('to_address[]', [],  [], 'multiple id="to-address" required width="100%" data-placeholder="Enter email id\'s by using space or comma" class="select2 form-select !bg-none py-2.5 px-4 w-full text-black dark:text-white rounded-lg placeholder:text-black/50 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                </div>
                <button type="button" class="btn py-1 px-3 text-[11.5px] clear-to">Clear</button>
            </div>
            <div class="p-4 flex gap-4">
                <p class="text-black/50 dark:text-white/20">Subject</p>
                <input type="text" class="form-input flex-1" required autocomplete="off" name="subject">
            </div>
        </div>
        <div class="border border-black/20 dark:border-white/10 rounded-lg">

            <div class="relative">
                <div class="bg-white dark:bg-black text-black dark:text-white rounded-lg sticky-top" id="document-editor__toolbar"></div>
                <textarea name="message" class="form-input w-full" rows="16" id="editor"></textarea>
            </div>


            <div class="py-[18px] px-7 flex flex-wrap items-center justify-end gap-4">

                <div class="flex gap-4">

                    <button class="btn flex items-center gap-2">Send</button>
                </div>
            </div>
        </div>
        <div class="msg-block">

        </div>
    </form>



</div>






<?= $this->endSection() ?>
<?= $this->section('footer') ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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

                            this.reset();
                            $(this).find("input,select,textarea").trigger('change');
                            await sleep(1000)


                            setTimeout(() => {
                                $(this).children('.msg-block').html("");
                            }, 2000)
                            updateStatus?.modal.hide();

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

        $('.select2').select2({
            tags: true,
            tokenSeparators: [',', ' ']
        });

        const Messenger = {
            batch: [],
            mailbody: '',
            mailsubject: '',
            loss: 0,
            __init: function() {
                $('.messenger-form').submit(function(e) {
                    try {
                        Messenger.batch = [];
                        Messenger.mailbody = '';
                        Messenger.mailsubject = '';
                        Messenger.loss = 0;
                        e.preventDefault();
                        $(this).children('.msg-block').html("");

                        const url = $(this).attr('action');
                        const formdata = new FormData(this);
                        Messenger.mailbody = formdata.get('message');
                        Messenger.mailsubject = formdata.get('subject');
                        const mails = formdata.getAll('to_address[]')



                        const chunkSize = 100;
                        for (let i = 0; i < mails.length; i += chunkSize) {
                            Messenger.batch.push(mails.slice(i, i + chunkSize))
                        }
                        console.log(Messenger.batch);


                        Messenger.startbatch(this);
                        return false;



                    } catch (e) {
                        console.log(e);
                        return Promise.reject(new Error("fetch error"))
                    }
                });

                $('.clear-to').click(function() {
                    $('#to-address').select2("destroy")
                    $('#to-address').val('')
                    $('#to-address').select2({
                        tags: true,
                        tokenSeparators: [',', ' ']
                    })
                })

            },
            startbatch: async function(El) {
                console.log("Batch start Messenger")
                const batchlength = Messenger.batch.length
                // per one batch percentage
                const pob = (100 / batchlength)
                let currentPercentage = 0;
                for (let i = 0; i < batchlength; i++) {
                    currentPercentage += pob
                    await this.ping(Messenger.batch[i])
                    $(El).children('.msg-block').html(forms.html_success('On Progress ' + Math.floor(currentPercentage) + '%'));
                }
                await sleep(1000)
                $(El).children('.msg-block').html("");
                $(El).children('.msg-block').html(forms.html_success('Loss : ' + this.loss));
            },
            ping: async function(batchset) {
                try {
                    const url = `<?= base_url('admin/messenger/send-bulk-mail') ?>`;
                    const formdata = new FormData();
                    formdata.set('subject', this.mailsubject)
                    formdata.set('body', this.mailbody)

                    for (let i = 0; i < batchset.length; i++) {
                        formdata.append('to[]', batchset[i]);
                    }

                    const options = {
                        method: 'POST',
                        mode: 'cors',
                        cache: 'no-cache',
                        credentials: 'same-origin',
                        body: formdata,
                    }
                    const rawdata = await fetch(url, options);
                    let res = await rawdata.json();
                    if (res.status == 'success') {
                        this.loss += parseInt(res.loss)
                    }


                } catch (error) {

                }

            }
        }
        Messenger.__init();
    });
</script>

<script src="<?= base_url('admin/assets/js/ckeditor/build/ckeditor.js') ?>"></script>
<style src="<?= base_url('admin/assets/js/ckeditor/build/style.css') ?>"></style>
<script>
    $(document).ready(function() {
        const ckcss = {
            "--ck-color-button-default-hover-background": "#a5b4fc",
            '--ck-color-button-default-active-background': '#a5b4fc',
            "--ck-color-base-foreground": "#fafafa",
            "--ck-color-base-background": "#fff",
            "--ck-color-base-border": "#1c1c1ccc",
            "--ck-color-base-action": "#53a336",
            "--ck-color-base-focus": "#6cb5f9",
            "--ck-color-base-text": "#000",
            "--ck-color-base-active": "#2977ff",
            "--ck-color-base-active-focus": "#0d65ff",
            "--ck-color-base-error": "#db3700",
            "--ck-color-focus-border-coordinates": "218,81.8%,56.9%",
            "--ck-color-focus-border": "#a5b4fc",
            "--ck-color-focus-outer-shadow": "red",
            "--ck-color-focus-disabled-shadow": "rgba(119,186,248,.3)",
            "--ck-color-focus-error-shadow": "rgba(255,64,31,.3)",
            "--ck-color-text": "var(--ck-color-base-text)",
            "--ck-color-shadow-drop": "rgba(0,0,0,.15)",
            "--ck-color-shadow-drop-active": "rgba(0,0,0,.2)",
            "--ck-color-shadow-inner": "rgba(0,0,0,.1)",
            "--ck-color-button-default-background": "transparent",
            "--ck-color-button-default-disabled-background": "transparent",
            "--ck-color-button-on-background": "#f0f7ff",
            "--ck-color-button-on-hover-background": "#a5b4fc",
            "--ck-color-button-on-active-background": "#a5b4fc",
            "--ck-color-button-on-disabled-background": "#f0f2f4",
            "--ck-color-button-on-color": "#000",
            "--ck-color-button-action-background": "var(--ck-color-base-action)",
            "--ck-color-button-action-hover-background": "#4d9d30",
            "--ck-color-button-action-active-background": "#4d9d30",
            "--ck-color-button-action-disabled-background": "#7ec365",
            "--ck-color-button-action-text": "var(--ck-color-base-background)",
            "--ck-color-button-save": "#008a00",
            "--ck-color-button-cancel": "#db3700",
            "--ck-color-switch-button-off-background": "#939393",
            "--ck-color-switch-button-off-hover-background": "#7d7d7d",
            "--ck-color-switch-button-on-background": "var(--ck-color-button-action-background)",
            "--ck-color-switch-button-on-hover-background": "#4d9d30",
            "--ck-color-switch-button-inner-background": "var(--ck-color-base-background)",
            "--ck-color-switch-button-inner-shadow": "rgba(0,0,0,.1)",
            "--ck-color-dropdown-panel-background": "#fff",
            "--ck-color-dropdown-panel-border": "var(--ck-color-base-border)",
            "--ck-color-input-background": "var(--ck-color-base-background)",
            "--ck-color-input-border": "var(--ck-color-base-border)",
            "--ck-color-input-error-border": "var(--ck-color-base-error)",
            "--ck-color-input-text": "var(--ck-color-base-text)",
            "--ck-color-input-disabled-background": "#f2f2f2",
            "--ck-color-input-disabled-border": "var(--ck-color-base-border)",
            "--ck-color-input-disabled-text": "#757575",
            "--ck-color-list-background": "#fafafa",
            "--ck-color-list-button-hover-background": "var(--ck-color-button-default-hover-background)",
            "--ck-color-list-button-on-background": "var(--ck-color-button-on-color)",
            "--ck-color-list-button-on-background-focus": "var(--ck-color-button-on-color)",
            "--ck-color-list-button-on-text": "#fff",
            "--ck-color-panel-background": "var(--ck-color-base-background)",
            "--ck-color-panel-border": "var(--ck-color-base-border)",
            "--ck-color-toolbar-background": "#252525",
            "--ck-color-toolbar-border": "var(--ck-color-base-border)",
            "--ck-color-tooltip-background": "var(--ck-color-base-text)",
            "--ck-color-tooltip-text": "var(--ck-color-base-background)",
            "--ck-color-engine-placeholder-text": "#707070",
            "--ck-color-upload-bar-background": "#6cb5f9",
            "--ck-color-link-default": "#0000f0",
            "--ck-color-link-selected-background": "rgba(31,176,255,.1)",
            "--ck-color-link-fake-selection": "rgba(31,176,255,.3)",
            "--ck-color-highlight-background": "#ff0",
            "--ck-color-light-red": "#fcc",
            "ck-disabled-opacity": ".5",
            "ck-focus-outer-shadow-geometry": "0 0 0 3px",
            "ck-focus-outer-shadow": "var(--ck-focus-outer-shadow-geometry) var(--ck-color-focus-outer-shadow)",
            "ck-focus-disabled-outer-shadow": "var(--ck-focus-outer-shadow-geometry) var(--ck-color-focus-disabled-shadow)",
            "ck-focus-error-outer-shadow": "var(--ck-focus-outer-shadow-geometry) var(--ck-color-focus-error-shadow)",
            "ck-focus-ring": "1px solid var(--ck-color-focus-border)",
            "ck-font-size-base": "13px",
            "ck-line-height-base": "1.84615",
            "ck-font-face": "Helvetica,Arial,Tahoma,Verdana,Sans-Serif",
            "ck-font-size-tiny": "0.7em",
            "ck-font-size-small": "0.75em",
            "ck-font-size-normal": "1em",
            "ck-font-size-big": "1.4em",
            "ck-font-size-large": "1.8em",
            "ck-ui-component-min-height": "2.3em",
            "--ck-color-focus-outer-shadow": "#1c1c1ccc"
        };
        ClassicEditor
            .create(document.querySelector('#editor'), {
                toolbar: {
                    items: [
                        'undo', 'redo',
                        '|', 'heading',
                        '|', 'fontfamily', 'fontsize', 'fontColor', 'fontBackgroundColor',
                        '|', 'bold', 'italic', 'strikethrough', 'subscript', 'superscript', 'code',
                        '|', 'link', 'blockQuote', 'codeBlock',
                        '|', 'bulletedList', 'numberedList', 'todoList', 'outdent', 'indent',
                    ],
                    shouldNotGroupWhenFull: false
                }

            })
            .then(editor => {
                window.editor = editor;

                editor.model.document.on('change:data', () => {
                    $('#editor').html(editor.getData())
                });
                //Set a custom container for the toolbar.
                //console.log(editor.ui.view.toolbar.element);
                document.querySelector('#document-editor__toolbar').appendChild(editor.ui.view.toolbar.element);
                $(":root").css(ckcss);
                $('.ck.ck-toolbar').css('background', "inherit").css('border', 'none').css('--ck-color-base-background', '#282828')
                console.log($('.ck .ck-list').css('background', "#282828"))


                // document.querySelector('.ck.ck-toolbar').classList.add('ck-reset_all');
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
        $('#editor').change(() => {
            window.editor.setData('');
        })

    })
</script>

<?= $this->endSection() ?>
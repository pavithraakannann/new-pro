<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>

<?= $this->endSection() ?>
<?= $this->section('content') ?>


<section>
    <div class="login">
        <div class="container">
            <div class="row">
                <div class="inn">
                    <div class="lhs">
                        <div class="tit">
                            <h2>Now <b>Find <br> your life partner</b> Easy and fast.</h2>
                        </div>
                        <div class="im">
                            <img src="assets/images/gallery/cart-3.jpg" alt="">
                        </div>
                    </div>
                    <div class="rhs">
                        <div>
                            <div class="form-tit">
                                <h1>OTP Verification</h1>
                                <p>Enter the OTP sent to your registered email.</p>
                            </div>
                            <div class="form-otp">
                                <form id="otp-form" method="POST" action="<?= base_url('forms/public/otp') ?>">
                                    <?= csrf_field(); ?>
                                    <div class="form-group otp-container text-center pb-4">
                                        <label class="lb w-100 pb-4">Enter OTP</label>
                                        <input type="text" class="otp-input" id="otp-1" maxlength="1" />
                                        <input type="text" class="otp-input" id="otp-2" maxlength="1" />
                                        <input type="text" class="otp-input" id="otp-3" maxlength="1" />
                                        <input type="text" class="otp-input" id="otp-4" maxlength="1" />
                                        <input type="text" class="otp-input" id="otp-5" maxlength="1" />
                                        <input type="text" class="otp-input" id="otp-6" maxlength="1" />
                                    </div>
                                    <input type="hidden" name="otp" id="otp-value" />
                                    <button type="submit" class="w-100 btn btn-primary py-2">Verify OTP</button>
                                    <div id="response-message" class="text-center mt-3"></div>
                                </form>
                            </div>
                            <div>
                                <p class="text-end pt-3">Didn't receive OTP? <a href="#" class="text-danger">Resend OTP</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="otp-popup">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-body text-center ">
                <div class="rhs">
                    <img src="<?= base_url('frontend/assets/images/icon/success.gif') ?>" alt="fer" class="w-25 mb-2">
                    <h4>Otp verified successfully!!</h4>
                    <button type="button" class="btn btn-primary mt-3">okay</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const otpInputs = document.querySelectorAll('.otp-input');
        const otpForm = document.getElementById('otp-form');
        const otpValue = document.getElementById('otp-value');

        // Auto-move focus between OTP fields
        otpInputs.forEach((input, index) => {
            input.addEventListener('input', function() {
                if (input.value.length === 1 && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus(); // Move focus to the next input
                }
                updateOtpValue(); // Update hidden input
            });

            input.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && index > 0 && input.value === '') {
                    otpInputs[index - 1].focus(); // Move focus to the previous input
                }
            });
        });

        // Concatenate OTP inputs into hidden field
        function updateOtpValue() {
            const otp = Array.from(otpInputs).map(input => input.value).join('');
            otpValue.value = otp;
        }

        // Handle OTP form submission
        otpForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const otp = otpValue.value; // Get concatenated OTP value
            const responseMessage = document.getElementById('response-message');

            // Validate OTP length
            if (otp.length !== 6) {
                responseMessage.textContent = 'Please enter a valid 6-digit OTP.';
                responseMessage.className = 'text-danger';
                return;
            }

            // Prepare form data
            const otpData = new FormData(this);

            // Clear any previous messages
            responseMessage.textContent = '';
            responseMessage.className = '';

            // Send OTP data to the server using fetch
            fetch("<?= base_url('forms/public/otp') ?>", {
                    method: "POST",
                    body: otpData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        responseMessage.textContent = 'OTP verified successfully!';
                        responseMessage.className = 'text-success';

                        // Show popup after successful OTP verification
                        const popup = new bootstrap.Modal(document.getElementById('otp-popup'));
                        popup.show();

                        // Handle "Send Interest" button in popup
                        document.querySelector('#otp-popup .btn-primary').addEventListener('click', () => {
                            window.location.href = data.redirect_url; // Redirect to provided URL
                        });

                    } else {
                        responseMessage.textContent = 'Invalid OTP. Please try again.';
                        responseMessage.className = 'text-danger';
                    }
                })
                .catch(error => {
                    responseMessage.textContent = 'An error occurred. Please try again.';
                    responseMessage.className = 'text-danger';
                    console.error('Error:', error);
                });
        });
    });
</script>

<?= $this->endSection() ?>c
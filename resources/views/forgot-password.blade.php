@vite(['resources/css/app.css', 'resources/js/app.js'])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <title>AlumTrack - Forgot Password</title>
</head>

<body class="bg-indigo-900">
    <div>
        <div class="mx-auto my-[100px] w-fit rounded-2xl border border-white lg:min-w-[450px]">
            <div class="text-center p-10 rounded-t-2xl bg-gradient-to-r from-indigo-600 to-indigo-700 text-white">
                <div class="bg-indigo-500 text-white rounded-2xl p-8 w-14 h-14 inline-flex text-xl justify-center items-center mb-4">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <h1 class="text-2xl font-bold mb-2">AlumTrack</h1>
                <p>Alumni Network & Management Portal</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="p-8 bg-white rounded-b-2xl">
                <div id="forgot-password-form">
                    <div class="mb-5">
                        <h2 class="text-lg font-bold">Forgot Password</h2>
                        <p class="text-slate-500">Enter your email address and request a verification code.</p>
                    </div>
                    <div class="input-group">
                        <label for="email" class="input-label">Email Address</label>
                        <div class="form-row">
                            <input type="email" id="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('form_type') === 'login' ? old('email') : '' }}" required>
                            <div>
                                <button class="btn btn-primary w-fit" type="button" id="send-btn">Send</button>
                            </div>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="code" class="input-label">Verification Code</label>
                        <input type="text" id="code" name="code" class="form-control" placeholder="XXXXXX">
                    </div>

                    <button type="button" class="btn btn-primary" id="verify-btn">Verify</button>

                    <div class="text-center mt-4">
                        <a href="{{ route('auth.form') }}" class="cursor-pointer text-indigo-600 hover:text-indigo-800 transition duration-200 underline">Back to Login</a>
                    </div>
                </div>

                <form action="{{ route('reset_password') }}" method="post" id="reset-password-form" class="hidden">
                    @csrf
                    <input type="hidden" id="token" name="token">
                    <div class="mb-5">
                        <h2 class="text-lg font-bold">Reset Password</h2>
                        <p class="text-slate-500">Enter your new password and confirm password.</p>
                    </div>

                    <div class="input-group">
                        <label for="password" class="input-label">Password</label>
                        <div class="form-row">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Password">
                            <button type="button" id="show-password-btn" class="btn btn-secondary w-fit">
                                <i class="fa-solid fa-eye-slash" id="show-password-btn-icon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="confirm_password" class="input-label">Confirm Password</label>
                        <div class="form-row">
                            <input type="password" id="confirm_password" name="password_confirmation" class="form-control" placeholder="Confirm Password">
                            <button type="button" id="show-confirm-password-btn" class="btn btn-secondary w-fit">
                                <i class="fa-solid fa-eye-slash" id="show-confirm-password-btn-icon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Reset</button>

                    <div class="text-center mt-4">
                        <a href="{{ route('auth.form') }}" class="cursor-pointer text-indigo-600 hover:text-indigo-800 transition duration-200 underline">Back to Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

<script>
    $(document).ready(function () {
        if ("{{ old('token') }}") {
            $('#forgot-password-form').toggleClass('hidden');
            $('#reset-password-form').toggleClass('hidden');
            $('#token').val("{{ old('token') }}");
        }

        function togglePasswordVisibility(passwordFieldId, showPasswordBtnId, showPasswordBtnIconId) {
            var passwordInput = $(passwordFieldId);
            var passwordFieldType = passwordInput.attr('type');

            if (passwordFieldType === 'password') {
                passwordInput.attr('type', 'text');
            } else {
                passwordInput.attr('type', 'password');
            }

            $(showPasswordBtnIconId).toggleClass('fa-eye').toggleClass('fa-eye-slash');
        }

        $('#show-password-btn').click(function () {
            togglePasswordVisibility('#password', '#show-password-btn', '#show-password-btn-icon');
        });

        $('#show-confirm-password-btn').click(function () {
            togglePasswordVisibility('#confirm_password', '#show-confirm-password-btn', '#show-confirm-password-btn-icon');
        });

        let timer;

        $('#send-btn').on('click', function (e) {
            e.preventDefault();

            if ($('#email').val() == '') {
                alert('Please enter email.');
                return;
            }

            $('#send-btn').prop('disabled', true);
            clearInterval(timer);
            let seconds = 60;

            timer = setInterval(function () {
                seconds--;
                $('#send-btn').text('Send (' + seconds + 's)');

                if (seconds <= 0) {
                    clearInterval(timer);
                    $('#send-btn').prop('disabled', false);
                    $('#send-btn').text('Send');
                }
            }, 1000);

            alert('A verification code will be sent to your email.');

            $.ajax({
                method: "POST",
                url: "{{ route('forgot_password') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    email: $('#email').val()
                },
                success: function (data) {
                    if (data.status == 'failed') {
                        alert(data.error);
                        $('#send-btn').prop('disabled', false);
                        $('#send-btn').text('Send');
                        clearInterval(timer);
                    }
                },
                error: function (xhr, textStatus, errorThrown) {
                    console.error(xhr.responseJSON);
                    $('#send-btn').prop('disabled', false);
                    $('#send-btn').text('Send');
                    clearInterval(timer);
                }
            })
        });

        $('#verify-btn').on('click', function () {
            const email = $('#email').val();
            const code = $('#code').val();

            if (email == '') {
                alert('Please enter email.');
                return;
            }

            if (code == '') {
                alert('Please enter verification code.');
                return;
            }

            $.ajax({
                url: "{{ route('verify_code') }}",
                method: "POST",
                data: {
                    email: $('#email').val(),
                    code: $('#code').val(),
                    _token: "{{ csrf_token() }}"
                },
                success: function (data) {
                    if (data.token) {
                        $('#forgot-password-form').toggleClass('hidden');
                        $('#reset-password-form').toggleClass('hidden');
                        $('#token').val(data.token);
                    } else {
                        alert('Incorrect verification code or verification code expired.');
                    }
                },
                error: function (xhr, textStatus, errorThrown) {
                    console.error(xhr.responseJSON);
                }
            });
        });
    })
</script>

</html>
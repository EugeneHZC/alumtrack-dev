@vite(['resources/css/app.css', 'resources/js/app.js'])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <title>AlumTrack - Login</title>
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

            @if (session('success'))
                <div class="alert alert-success">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="p-8 bg-white rounded-b-2xl">
                <div class="flex gap-2 rounded-xl bg-gray-200 p-1 mb-5">
                    <button type="button" class="btn bg-white border-none text-indigo-500 hover:bg-white" id="login-form-btn">Login</button>
                    <button type="button" class="btn border-none text-gray-500 hover:bg-white" id="register-form-btn">Register</button>
                </div>

                <form action="{{ route('login') }}" method="post" id="login-form">
                    @csrf
                    <input type="hidden" value="login" name="form_type">

                    <div class="input-group">
                        <label for="email" class="input-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('form_type') === 'login' ? old('email') : '' }}">
                    </div>

                    <div class="input-group">
                        <label for="password" class="input-label">Password</label>
                        <div class="form-row">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Password">
                            <button type="button" id="show-password-btn" class="btn w-fit btn-secondary">
                                <i class="fa-solid fa-eye-slash" id="show-password-btn-icon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Login</button>

                    <div class="text-center mt-4">
                        <a href="{{ route('auth.forgot_password_form') }}" class="cursor-pointer text-indigo-600 hover:text-indigo-800 transition duration-200 underline">Forgot Password?</a>
                    </div>
                </form>

                <form action="{{ route('register') }}" method="post" id="register-form" class="hidden">
                    @csrf
                    <input type="hidden" value="register" name="form_type">

                    <div class="input-group">
                        <label for="name" class="input-label">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Full Name" value="{{ old('name') }}">
                    </div>

                    <div class="input-group">
                        <label for="email" class="input-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('form_type') === 'register' ? old('email') : '' }}">
                    </div>

                    <div class="input-group">
                        <label for="phone_no" class="input-label">Phone Number</label>
                        <input type="text" id="phone_no" name="phone_no" class="form-control" placeholder="Phone Number" value="{{ old('phone_no') }}   ">
                    </div>

                    <div class="input-group">
                        <label for="ic_no" class="input-label">IC Number</label>
                        <input type="text" id="ic_no" name="ic_no" class="form-control" placeholder="IC Number" value="{{ old('ic_no') }}">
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

                    <div class="text-right mb-4">
                        <a href="{{ route('auth.forgot_password_form') }}" class="cursor-pointer text-indigo-600 hover:text-indigo-800 transition duration-200 underline">Forgot Password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary">Register</button>
                </form>
            </div>
        </div>
    </div>
</body>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
    $(document).ready(function () {
        $('#phone_no').mask('+600000000000');
        $('#ic_no').mask('000000-00-0000');

        function togglePasswordVisibility(formId, passwordFieldId, showPasswordBtnId, showPasswordBtnIconId) {
            var passwordInput = $(formId + ' ' + passwordFieldId);
            var passwordFieldType = passwordInput.attr('type');

            if (passwordFieldType === 'password') {
                passwordInput.attr('type', 'text');
            } else {
                passwordInput.attr('type', 'password');
            }

            $(formId + ' ' + showPasswordBtnIconId).toggleClass('fa-eye').toggleClass('fa-eye-slash');
        }

        $('#login-form #show-password-btn').click(function () {
            togglePasswordVisibility('#login-form', '#password', '#show-password-btn', '#show-password-btn-icon');
        });

        $('#register-form #show-password-btn').click(function () {
            togglePasswordVisibility('#register-form', '#password', '#show-password-btn', '#show-password-btn-icon');
        });

        $('#show-confirm-password-btn').click(function () {
            togglePasswordVisibility('#register-form', '#confirm_password', '#show-confirm-password-btn', '#show-confirm-password-btn-icon');
        });

        $('#login-form-btn').click(function () {
            $('#login-form').removeClass('hidden');
            $('#register-form').addClass('hidden');

            $(this).addClass('bg-white text-indigo-500');
            $('#register-form-btn').removeClass('bg-white text-indigo-500').addClass('text-gray-500');
        });

        $('#register-form-btn').click(function () {
            $('#login-form').addClass('hidden');
            $('#register-form').removeClass('hidden');

            $(this).addClass('bg-white text-indigo-500');
            $('#login-form-btn').removeClass('bg-white text-indigo-500').addClass('text-gray-500');
        });
    })
</script>

</html>
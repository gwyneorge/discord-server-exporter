<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(90deg, #3F51B5 0%, #E6EE9C 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 400px;
            padding: 40px;
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .register-header h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #333;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .forgot-password {
            color: #667eea;
            text-decoration: none;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            margin-top:1em;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .signup-link {
            text-align: center;
            margin-top: 24px;
            color: #666;
            font-size: 14px;
        }

        .signup-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        .error-message {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        @media (max-width: 480px) {
            .register-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="hero min-h-[calc(100vh-16rem)]">
            <div class="register-container">
                <div class="register-header">
                    <h1>Create Account</h1>
                </div>

                <form method="POST" action="/register" autocomplete="off">
                    @csrf

                    {{-- holy get cancer firefox. Dummy field to ignore autocomplete --}}
                    <input name="DummyUsername" type="text" style="position: absolute; left: -9999px;" tabindex="-1">
                    <input name="DummyPassword" type="password" style="position: absolute; left: -9999px;" tabindex="-1">


                    <label class="form-group">
                        <span>Name</span>
                        <input type="text"
                                name="name"
                                placeholder="John Doe"
                                value="{{ old('name') }}"
                                class="input input-bordered @error('name') input-error @enderror"
                                required>
                    </label>
                    @error('name')
                        <div class="label -mt-4 mb-2">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </div>
                    @enderror

                    <label class="form-group">
                        <span>Email</span>
                        <input type="email"
                                name="email"
                                placeholder="[mail@example.com](<mailto:mail@example.com>)"
                                value="{{ old('email') }}"
                                class="input input-bordered @error('email') input-error @enderror"
                                required>
                    </label>
                    @error('email')
                        <div class="label -mt-4 mb-2">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </div>
                    @enderror

                    <!-- Password -->
                    <label class="form-group">
                        <span>Password</span>
                        <input type="password"
                                name="password"
                                placeholder="••••••••"
                                class="input input-bordered @error('password') input-error @enderror"
                                required>
                    </label>
                    @error('password')
                        <div class="label -mt-4 mb-2">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </div>
                    @enderror

                    <label class="form-group">
                        <span>Confirm Password</span>
                        <input name = "DummyUsername" type="text" style="display:none;">
                        <input name = "DummyPassword" type="password" style="display:none;">
                        <input type="password"
                                name="password_confirmation"
                                placeholder="••••••••"
                                class="input input-bordered"
                                required
                                >
                    </label>

                    <div class="form-control mt-8">
                        <button type="submit" class="btn-register">
                            Register
                        </button>
                    </div>
                </form>

                <p class="signup-link">
                    Already have an account?
                    <a href="/login" class="link link-primary">Sign in</a>
                </p>
            </div>
    </div>
</body>
</html>
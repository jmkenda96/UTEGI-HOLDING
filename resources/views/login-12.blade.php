<body style="background-color: #ffffff; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    <div class="card shadow-sm" style="width: 400px; border: 1px solid #e9ecef; border-radius: 8px;">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h2 style="color: #091c3d; font-weight: 700; margin-bottom: 5px;">Admin Login</h2>
                <div style="height: 3px; width: 40px; background-color: #f5951b; margin: 0 auto;"></div>
            </div>

            <form method="POST" action="{{ route('login-submit') }}">
                @csrf

                @if(session('failure'))
                    <div class="alert alert-danger" style="font-size: 0.9rem; border-radius: 6px;">
                        {{ session('failure') }}
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label" style="color: #091c3d; font-weight: 500;">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="name@company.com"
                           style="border-color: #dee2e6; padding: 10px;" required>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between">
                        <label class="form-label" style="color: #091c3d; font-weight: 500;">Password</label>
                        <a href="#" style="color: #f5951b; text-decoration: none; font-size: 0.85rem;">Forgot?</a>
                    </div>
                    <input type="password" name="password" class="form-control" placeholder="••••••••"
                           style="border-color: #dee2e6; padding: 10px;" required>
                </div>

                <button class="btn w-100 py-2"
                        style="background-color: #f5951b; color: white; font-weight: 600; border: none; border-radius: 6px; transition: 0.2s;">
                    Login to Dashboard
                </button>
            </form>
        </div>
    </div>

    <style>
        .btn:hover {
            background-color: #e08512 !important; /* Slightly darker orange */
            cursor: pointer;
        }
        .form-control:focus {
            border-color: #091c3d !important;
            box-shadow: none !important;
        }
    </style>
</body>

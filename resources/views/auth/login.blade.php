<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Nongkitiam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 100%; max-width: 400px; border-radius: 10px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

    <div class="card login-card bg-white">
        <div class="card-header bg-warning text-center py-3">
            <h4 class="mb-0 fw-bold">Admin Login</h4>
        </div>
        <div class="card-body p-4">
            
            @if($errors->any())
                <div class="alert alert-danger p-2 text-center" style="font-size: 0.9rem;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email address</label>
                    <input type="email" class="form-control" name="email" placeholder="admin@nongkitiam.com" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="password123" required>
                </div>
                <button type="submit" class="btn btn-warning w-100 fw-bold">Login</button>
            </form>

            <div class="text-center mt-4" style="font-size: 0.8rem; color: #6c757d;">
                Demo: admin@nongkitiam.com / password123
            </div>
        </div>
    </div>

</body>
</html>
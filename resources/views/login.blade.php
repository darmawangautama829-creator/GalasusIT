<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<style>
    .btn-dark-blue {
    background-color: #003366;
    border-color: #003366;
    color: white;
}

.btn-dark-blue:hover {
    background-color: #002244;
    border-color: #002244;
}

.h2 {
    color: #003366;
}
</style>
<body>
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <img src="{{ asset('/images/GALASUS.jpg') }}" alt="Background" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
        <div class="card shadow p-4" style="width: 400px; background: rgba(255, 255, 255, 0.79);">
            <h2 class="text-center h2 mb-4">Login Admin</h2>
            @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
            @endif
            <form action="{{ route('action.Login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group mb-3">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-dark-blue w-100 py-2">Login</button>
                <div class="text-center mt-3">
                    <p>darmawan@gmail.com</p>
                    <p>darmawan003.</p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
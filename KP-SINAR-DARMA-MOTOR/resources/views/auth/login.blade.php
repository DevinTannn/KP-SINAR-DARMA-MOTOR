
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sinar Darma Motor</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-base-200 flex items-center justify-center p-4">

    <div class="card w-full max-w-md bg-base-100 shadow-xl">
        <div class="card-body">

            <!-- Header -->
            <div class="text-center mb-4">
                <h1 class="text-2xl font-bold tracking-tight">
                    Sinar Darma Motor
                </h1>

                <p class="text-sm text-base-content/70 mt-1">
                    Sistem Pencatatan Barang Masuk & Keluar
                </p>
            </div>

            <!-- Pesan Error -->
            @if ($errors->any())
                <div role="alert" class="alert alert-error text-sm mb-4">
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Pesan Berhasil -->
            @if (session('status'))
                <div role="alert" class="alert alert-success text-sm mb-4">
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- Form Login -->
            <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Username -->
                <div class="form-control">
                    <label class="label" for="username">
                        <span class="label-text font-medium">Username</span>
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Masukkan username"
                        class="input input-bordered w-full @error('username') input-error @enderror"
                        required
                        autofocus
                    />
                </div>

                <!-- Password -->
                <div class="form-control">
                    <label class="label" for="password">
                        <span class="label-text font-medium">Password</span>
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        class="input input-bordered w-full @error('password') input-error @enderror"
                        required
                    />
                </div>

                <!-- Tombol Login -->
                <div class="form-control mt-6">
                    <button type="submit" class="btn btn-primary w-full">
                        Masuk
                    </button>
                </div>

            </form>

            <!-- Footer -->
            <div class="divider text-xs text-base-content/50 my-4">
                KM 5 Palembang
            </div>

        </div>
    </div>

</body>
</html>
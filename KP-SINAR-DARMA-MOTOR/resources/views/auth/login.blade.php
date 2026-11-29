<x-authlayout>
    <div class="card bg-base-100 w-96 shadow-sm">
        <div class="card-body outline">
            <h2 class="card-title justify-center">Login</h2>

            <form class="space-y-5">
                <label class="floating-label">
                    <span>Name</span>
                    <input type="text" placeholder="Nama"
                        class="input input-md w-full" />
                </label>

                <label class="floating-label">
                    <span>Password</span>
                    <input type="password" placeholder="••••••••"
                        class="input input-md w-full" />
                </label>

                <button type="submit" class="btn btn-primary w-full">
                    Masuk
                </button>
            </form>
        </div>
    </div>
</x-authlayout>
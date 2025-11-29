<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Antigravity Gym</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center relative overflow-hidden">
    
    <!-- Background Elements -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10">
        <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute top-[20%] left-[-10%] w-96 h-96 bg-sky-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
    </div>

    <div class="glass p-8 rounded-2xl shadow-2xl w-full max-w-md mx-4">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white mb-2 tracking-tight">Join Us<span class="text-sky-400">.</span></h1>
            <p class="text-slate-400">Start your transformation today.</p>
        </div>

        <form id="registerForm" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Full Name</label>
                <input type="text" id="name" required 
                    class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition-colors placeholder-slate-500"
                    placeholder="John Doe">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Email Address</label>
                <input type="email" id="email" required 
                    class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition-colors placeholder-slate-500"
                    placeholder="you@example.com">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Password</label>
                <input type="password" id="password" required 
                    class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition-colors placeholder-slate-500"
                    placeholder="Create a strong password">
            </div>

            <button type="submit" class="w-full btn-primary text-white font-semibold py-3 rounded-xl shadow-lg flex justify-center items-center gap-2">
                <span id="btnText">Create Account</span>
                <div id="loader" class="loader hidden"></div>
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-slate-400">
            Already a member? <a href="index.php" class="text-sky-400 hover:text-sky-300 font-medium transition-colors">Sign In</a>
        </div>
    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = e.target.querySelector('button');
            const btnText = document.getElementById('btnText');
            const loader = document.getElementById('loader');
            
            btn.disabled = true;
            btnText.classList.add('hidden');
            loader.classList.remove('hidden');

            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            try {
                const res = await fetch('api/auth.php', {
                    method: 'POST',
                    body: JSON.stringify({ action: 'register', name, email, password })
                });
                const data = await res.json();

                if (data.message === "User registered successfully") {
                    alert('Registration successful! Please login.');
                    window.location.href = 'index.php';
                } else {
                    alert(data.message);
                    btn.disabled = false;
                    btnText.classList.remove('hidden');
                    loader.classList.add('hidden');
                }
            } catch (err) {
                console.error(err);
                alert('An error occurred');
                btn.disabled = false;
                btnText.classList.remove('hidden');
                loader.classList.add('hidden');
            }
        });
    </script>
</body>
</html>

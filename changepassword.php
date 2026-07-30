<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CANDOUR EV - Forgot Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body{
            font-family:'Inter',sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-slate-100 overflow-x-hidden">
<!-- Background -->
<div class="fixed inset-0 -z-10 overflow-hidden">
    <div class="absolute -top-32 -right-32 w-80 h-80 rounded-full bg-red-200 blur-3xl opacity-40"></div>
    <div class="absolute -bottom-32 -left-32 w-80 h-80 rounded-full bg-rose-200 blur-3xl opacity-40"></div>
</div>

<!-- Main -->
<div class="min-h-screen flex items-center justify-center px-4 py-6">
    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden">
        <div class="grid lg:grid-cols-[42%_58%]">
            <!-- LEFT PANEL -->
            <div class="hidden lg:flex relative bg-gradient-to-br from-red-500 via-red-600 to-red-700 overflow-hidden">

                <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-white/10"></div>

                <div class="absolute -bottom-20 -left-20 w-56 h-56 rounded-full bg-white/10"></div>

                <div class="relative z-10 flex flex-col justify-center items-center text-center px-10 py-12 text-white">

                    <img src="img/blogo.png" class="w-28 mb-6">

                    <h1 class="text-4xl font-extrabold mb-5">

                        Forgot Password?

                    </h1>

                    <p class="text-red-50 leading-7 max-w-sm">

                        Don't worry.

                        Verify your registered account and we'll help you create a brand new password for your

                        <span class="font-bold">

                            CANDOUR EV

                        </span>

                        account securely.

                    </p>

                </div>

            </div>
            <!-- RIGHT PANEL -->
            <div class="flex items-center justify-center p-6 sm:p-8 lg:p-10">
                <div class="w-full max-w-md">
                    <!-- Mobile Logo -->
                    <div class="flex justify-center">
                        <img src="img/blogo.png" class="w-24 lg:w-28 mb-5">
                    </div>
                    <h2 class="text-3xl font-extrabold text-center text-slate-800">
                        Forgot Password
                    </h2>
                    <p class="text-center text-slate-500 mt-2 mb-8">
                        Verify your identity to receive an OTP.
                    </p>
                    <form class="space-y-5">
                        <!-- USER ID -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                User ID
                            </label>
                            <input type="text"  placeholder="Enter User ID"  class="w-full h-12 rounded-xl border border-slate-300 bg-slate-50 px-4
                                    focus:outline-none focus:ring-4 focus:ring-red-100 focus:border-red-500 transition">

                        </div>
                        <button
                                type="submit"
                                class="w-full h-12 rounded-xl bg-red-500 hover:bg-red-600 transition text-white font-semibold shadow-lg shadow-red-200">

                            Send OTP

                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
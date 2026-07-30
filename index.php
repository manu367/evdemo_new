<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CANDOUR EV - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        #toast-container .toast {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            color: #fff;
            padding: 15px 18px;
            border-radius: 14px;
            box-shadow: 0 15px 35px rgba(0,0,0,.2);
            transform: translateX(120%);
            opacity: 0;
            transition: all .4s ease;
            overflow: hidden;
            position: relative;
        }

        #toast-container .toast.show {
            transform: translateX(0);
            opacity: 1;
        }

        #toast-container .toast.hide {
            transform: translateX(120%);
            opacity: 0;
        }

        .toast-success {
            background: #16a34a;
        }

        .toast-error {
            background: #dc2626;
        }

        .toast-warning {
            background: #f59e0b;
        }

        .toast-info {
            background: #2563eb;
        }

        .toast-icon {
            font-size: 24px;
            line-height: 1;
        }

        .toast-content {
            flex: 1;
        }

        .toast-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .toast-message {
            font-size: 14px;
            line-height: 1.5;
        }

        .toast-close {
            cursor: pointer;
            font-size: 20px;
            font-weight: bold;
            opacity: .8;
            user-select: none;
        }

        .toast-close:hover {
            opacity: 1;
        }

        .toast-progress {
            position: absolute;
            left: 0;
            bottom: 0;
            height: 4px;
            width: 100%;
            background: rgba(255,255,255,.35);
            transform-origin: left;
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
<div class="min-h-screen flex items-center justify-center px-4 py-5">

    <!-- Card -->
    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden">

        <div class="grid lg:grid-cols-[42%_58%]">

            <!-- LEFT PANEL -->
            <div
                    class="hidden lg:flex relative bg-gradient-to-br from-red-500 via-red-600 to-red-700 overflow-hidden">

                <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-white/10"></div>

                <div class="absolute -bottom-20 -left-20 w-56 h-56 rounded-full bg-white/10"></div>

                <div
                        class="relative z-10 flex flex-col justify-center items-center text-center text-white px-10 py-12">

                    <img src="img/blogo.png" class="w-28 mb-6" alt="Logo">

                    <h1 class="text-4xl font-extrabold mb-4">
                        Welcome Back!
                    </h1>

                    <p class="text-base leading-7 max-w-sm text-red-50">

                        Sign in to access your
                        <span class="font-bold">
                                CANDOUR EV
                            </span>
                        dashboard.

                        Manage Products,
                        Inventory,
                        Dealers,
                        Reports and
                        Operations from one modern platform.

                    </p>

                </div>

            </div>

            <!-- RIGHT PANEL -->
            <div class="flex items-center justify-center p-6 sm:p-8 lg:p-10">

                <div class="w-full max-w-md">

                    <!-- Mobile Logo -->

                    <div class="flex justify-center">

                        <img src="img/blogo.png" class="w-24 lg:w-28 mb-5" alt="Logo">

                    </div>

                    <h2 class="text-3xl font-extrabold text-center text-slate-800">

                        Login Account

                    </h2>

                    <p class="text-center text-slate-500 mt-2 mb-7">

                        Enter your credentials to continue

                    </p>


                    <!-- FORM -->

                    <form action="verify.php" method="POST" class="space-y-5">

                        <!-- USER -->

                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">

                                User ID

                            </label>

                            <input type="text" name="userid" required placeholder="Enter User ID" class="w-full h-12 rounded-xl border border-slate-300 bg-slate-50 px-4
                                    focus:outline-none
                                    focus:ring-4
                                    focus:ring-red-100
                                    focus:border-red-500
                                    transition">

                        </div>



                        <!-- PASSWORD -->

                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">

                                Password

                            </label>

                            <div class="relative">

                                <input id="password" type="password" name="pwd" required
                                       placeholder="Enter Password" class="w-full h-12 rounded-xl border border-slate-300 bg-slate-50 px-4 pr-14
                                        focus:outline-none
                                        focus:ring-4
                                        focus:ring-red-100
                                        focus:border-red-500
                                        transition">

                                <!-- Toggle -->

                                <button type="button" onclick="togglePassword()"
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 hover:text-red-600 font-semibold">

                                        <span id="toggleText">

                                            Show

                                        </span>

                                </button>

                            </div>

                        </div>



                        <!-- Remember -->

                        <div class="flex items-center justify-between">

                            <label class="flex items-center gap-2 text-sm text-slate-600">

                                <input type="checkbox" class="rounded border-slate-300">

                                Remember Me

                            </label>

                            <a href="./changepassword.php" class="text-sm text-red-600 hover:underline">

                                Forgot Password?

                            </a>

                        </div>



                        <!-- BUTTON -->

                        <button type="submit"
                                class="w-full h-12 rounded-xl bg-red-500 hover:bg-red-600 transition text-white font-semibold shadow-lg shadow-red-200">

                            Login

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

    function togglePassword() {

        const password = document.getElementById("password");

        const text = document.getElementById("toggleText");

        if (password.type === "password") {

            password.type = "text";

            text.innerHTML = "Hide";

        } else {

            password.type = "password";

            text.innerHTML = "Show";

        }

    }

</script>

<!-- Toast Container -->
<div id="toast-container"
     class="fixed top-5 right-5 z-[9999] space-y-3 w-96 max-w-[90%]">
</div>



</body>
<script>
    function showToast(message, type = "info", duration = 10) {

        const container = document.getElementById("toast-container");

        const config = {
            success: {
                title: "Success",
                icon: "✔",
                class: "toast-success"
            },
            error: {
                title: "Error",
                icon: "✖",
                class: "toast-error"
            },
            warning: {
                title: "Warning",
                icon: "⚠",
                class: "toast-warning"
            },
            info: {
                title: "Information",
                icon: "ℹ",
                class: "toast-info"
            }
        };

        const t = config[type] || config.info;

        const toast = document.createElement("div");

        toast.className = `toast ${t.class}`;

        toast.innerHTML = `
        <div class="toast-icon">${t.icon}</div>

        <div class="toast-content">
            <div class="toast-title">${t.title}</div>
            <div class="toast-message">${message}</div>
        </div>

        <div class="toast-close">&times;</div>

        <div class="toast-progress"></div>
    `;

        container.appendChild(toast);

        requestAnimationFrame(() => {
            toast.classList.add("show");
        });
        // Progress Animation
        const progress = toast.querySelector(".toast-progress");
        progress.animate(
            [
                { transform: "scaleX(1)" },
                { transform: "scaleX(0)" }
            ],
            {
                duration: duration * 1000,
                easing: "linear",
                fill: "forwards"
            }
        );

        function removeToast() {
            toast.classList.remove("show");
            toast.classList.add("hide");
            setTimeout(() => {
                toast.remove();
            }, 400);
        }
        const timer = setTimeout(removeToast, duration * 1000);
        toast.querySelector(".toast-close").onclick = () => {
            clearTimeout(timer);
            removeToast();
        };
    }
    <?php

    if(isset($_REQUEST['msg'])){
        $errorcode = $_REQUEST['msg'];
        if($errorcode==="1"){
            echo "showToast('User Name Or Password Wrong! Please Try Again','error',10)";
        }
        else if($errorcode=="2") {
            echo "showToast('Session Expired! Please Login Again!','warning',10)";
        } else if($errorcode=="3") {
            echo "showToast('You have Successfuly Logged Out','success',10)";
        } else if($errorcode=="4") {
            echo "showToast('Access denied . You are not authorized to access this directory.','info',10)";
        }else if($errorcode=="6") {
            echo "showToast('OTP is Expired. Please Send OTP Again!','info',10)";
        } else if($errorcode=="7") {
            echo "showToast('OTP is mismatched. Please enter valid OTP','error',10)";
        }
        else if($errorcode=="8") {
            echo "showToast('OTP is already used. Please Send OTP Again!','info',10)";
        }
        else if($errorcode=="9") {
            echo "showToast('OTP is Expired. Please Send OTP Again!','info',10)";
        }
        else if($errorcode=="10") {
            echo "showToast('You have Successfuly Logged Out','success',10)";
        }
        else{
            echo "showToast('Somethings is wrong , Please Try Again Later','error',10)";
        }
    }

    ?>
</script>
</html>
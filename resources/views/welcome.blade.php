<!DOCTYPE html>
<html>
<head>
    <title>Exam Portal</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="bg-white p-10 rounded shadow text-center">

        <h1 class="text-4xl font-bold mb-6">
            Exam Portal
        </h1>

        <p class="mb-6 text-gray-600">
            Online Examination System
        </p>

        <div class="flex gap-4 justify-center">

            <a href="{{ route('login') }}"
               class="bg-blue-500 text-white px-6 py-2 rounded">
                Login
            </a>

            <a href="{{ route('register') }}"
               class="bg-green-500 text-white px-6 py-2 rounded">
                Register
            </a>

        </div>

    </div>

</body>
</html>
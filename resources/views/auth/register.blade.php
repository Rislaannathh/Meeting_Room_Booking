<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex justify-center items-center h-screen bg-gray-100">

    <div class="w-full max-w-md bg-white shadow-lg rounded-2xl p-6">
        <h2 class="text-2xl font-bold text-center text-gray-700 mb-6">Create an Account</h2>

        <form action="{{ route('checkregister') }}" method="POST" class="space-y-4">
            @csrf

            <input type="text" name="name" placeholder="Name"
                class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('name')
            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror

            <input type="text" name="phone" placeholder="Phone"
                class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('phone')
            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror

            <input type="email" name="email" placeholder="Email"
                class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('email')
            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror

            <textarea name="address" placeholder="Address" cols="5" rows="5"
                class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            @error('address')
            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror

            <input type="password" name="password" placeholder="Password"
                class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('password')
            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror

            <input type="password" name="password_confirmation" placeholder="Confirm Password"
                class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('password_confirmation')
            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror


            <button type="submit"
                class="w-full bg-blue-600 text-white p-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-200">
                Register
            </button>
        </form>

        <p class="text-sm text-gray-600 text-center mt-4">
            Already have an account?
            <a href="{{ route('login') }}" class="text-blue-500 hover:underline">Login</a>
        </p>
    </div>

</body>

</html>
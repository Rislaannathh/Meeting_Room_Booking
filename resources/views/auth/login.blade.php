<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex justify-center items-center h-screen bg-gray-100">

    <div class="w-full max-w-md bg-white shadow-lg rounded-2xl p-6">
        <h2 class="text-2xl font-bold text-center text-gray-700 mb-6">Welcome Back!</h2>
        
        <form action="{{ route('checklogin') }}" method="POST" class="space-y-4">
            @csrf
            
            <input type="email" name="email" placeholder="Email" 
                class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" >
                @error('email')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            <input type="password" name="password" placeholder="Password" 
                class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" >
                @error('password')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            <button type="submit" 
                class="w-full bg-blue-600 text-white p-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-200">
                Login
            </button>
        </form>

        <p class="text-sm text-gray-600 text-center mt-4">
            Don't have an account? 
            <a href="{{ route('register') }}" class="text-blue-500 hover:underline">Sign up</a>
        </p>
    </div>

</body>
</html>

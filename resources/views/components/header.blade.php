<head>@vite(['resources/css/app.css', 'resources/js/app.js'])</head>


<nav class="bg-gradient-to-r from-indigo-600 to-purple-600 p-4 text-white shadow-lg">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <div class="text-xl font-bold tracking-wide animate-pulse">JobPortal</div>
        <div class="flex gap-6">
            <a href="{{ route('job-app.create') }}" class="px-4 py-2 rounded hover:bg-white hover:text-indigo-700 transition-all duration-300">Submit Application</a>
            <a href="{{ route('job-app.index') }}" class="px-4 py-2 rounded hover:bg-white hover:text-indigo-700 transition-all duration-300">View Applications</a>
        </div>
    </div>
</nav>
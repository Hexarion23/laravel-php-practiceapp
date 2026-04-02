<x-header />

<head>@vite(['resources/css/app.css', 'resources/js/app.js'])</head>

<div class="max-w-6xl mx-auto p-6 mt-8 bg-white shadow-xl rounded-xl border border-gray-200">
    <h1 class="text-3xl font-bold mb-6 text-gray-800 text-center">Job Applications</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 animate-pulse">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 divide-y divide-gray-200">
            <thead class="bg-indigo-600 text-white uppercase text-sm tracking-wide">
                <tr>
                    <th class="px-4 py-3 text-left">Name</th>
                    <th class="px-4 py-3 text-left">Email</th>
                    <th class="px-4 py-3 text-left">Position</th>
                    <th class="px-4 py-3 text-left">Experience</th>
                    <th class="px-4 py-3 text-left">Employment</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Skills</th>
                    <th class="px-4 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($applications as $app)
                <tr class="hover:bg-gray-50 transition-colors duration-200 cursor-pointer">
                    <td class="px-4 py-3 font-medium">{{ $app->full_name }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $app->email }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $app->position_applied }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $app->experience_years }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $app->employment_type }}</td>
                    <td class="px-4 py-3 text-gray-600 hidden md:table-cell">{{ $app->skills }}</td>
                    <td class="px-4 py-3 flex gap-2 flex-wrap">
                        <a href="{{ route('job-app.edit', $app->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded shadow transition-transform transform hover:scale-105">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('job-app.destroy', $app->id) }}" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded shadow transition-transform transform hover:scale-105">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
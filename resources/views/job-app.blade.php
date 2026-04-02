<x-header />
<head>@vite(['resources/css/app.css', 'resources/js/app.js'])</head>

<div class="max-w-3xl mx-auto p-6 mt-8 bg-white shadow-xl rounded-xl border border-gray-200">
    <h1 class="text-3xl font-bold mb-6 text-gray-800 text-center">{{ isset($application) ? 'Edit' : 'New' }} Job Application</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 animate-pulse">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ isset($application) ? route('job-app.update', $application->id) : route('job-app.store') }}" class="space-y-6">
        @csrf
        @if(isset($application))
            @method('PUT')
        @endif

        <!-- Floating Input Fields -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            @php
                $inputs = [
                    ['label' => 'Full Name', 'name' => 'full_name', 'type' => 'text', 'required' => true],
                    ['label' => 'Email', 'name' => 'email', 'type' => 'email', 'required' => true],
                    ['label' => 'Phone', 'name' => 'phone', 'type' => 'text'],
                    ['label' => 'Skills', 'name' => 'skills', 'type' => 'text'],
                    ['label' => 'Resume Link', 'name' => 'resume_link', 'type' => 'text'],
                ];
            @endphp

            @foreach($inputs as $input)
                <div class="relative">
                    <input
                        type="{{ $input['type'] }}"
                        name="{{ $input['name'] }}"
                        value="{{ old($input['name'], $application->{$input['name']} ?? '') }}"
                        placeholder=" "
                        @if(isset($input['required']) && $input['required']) required @endif
                        class="peer block w-full rounded-lg border border-gray-300 px-3 pt-5 pb-2 text-gray-900 placeholder-transparent focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition-all"
                    >
                    <label class="absolute left-3 top-2 text-gray-500 text-sm transition-all peer-placeholder-shown:top-5 peer-placeholder-shown:text-gray-400 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-gray-700 peer-focus:text-sm">
                        {{ $input['label'] }}
                    </label>
                </div>
            @endforeach

            <!-- Position Applied -->
            <div class="relative">
                <label class="block text-gray-700 mb-1 font-semibold">Position Applied</label>
                <select name="position_applied" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none transition-all" required>
                    @php $positions = ['Developer', 'Designer', 'Manager']; @endphp
                    @foreach($positions as $position)
                        <option value="{{ $position }}" {{ (old('position_applied', $application->position_applied ?? '') == $position) ? 'selected' : '' }}>
                            {{ $position }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Experience Years -->
            <div class="relative">
                <label class="block text-gray-700 mb-1 font-semibold">Experience (Years)</label>
                <select name="experience_years" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none transition-all">
                    @php $expOptions = ['0–1','1–3','3–5','5+']; @endphp
                    @foreach($expOptions as $exp)
                        <option value="{{ $exp }}" {{ (old('experience_years', $application->experience_years ?? '') == $exp) ? 'selected' : '' }}>{{ $exp }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Employment Type -->
            <div class="md:col-span-2">
                <label class="block text-gray-700 mb-1 font-semibold">Employment Type</label>
                <div class="flex flex-wrap gap-4">
                    @php $types = ['Full-time','Part-time']; @endphp
                    @foreach($types as $type)
                        <label class="inline-flex items-center gap-2">
                            <input type="radio" name="employment_type" value="{{ $type }}" {{ (old('employment_type', $application->employment_type ?? '') == $type) ? 'checked' : '' }} class="accent-indigo-500">
                            {{ $type }}
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Gender -->
            <div class="md:col-span-2">
                <label class="block text-gray-700 mb-1 font-semibold">Gender</label>
                <div class="flex flex-wrap gap-4">
                    @php $genders = ['Male','Female','Other']; @endphp
                    @foreach($genders as $gender)
                        <label class="inline-flex items-center gap-2">
                            <input type="radio" name="gender" value="{{ $gender }}" {{ (old('gender', $application->gender ?? '') == $gender) ? 'checked' : '' }} class="accent-indigo-500">
                            {{ $gender }}
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Cover Letter -->
            <div class="md:col-span-2 relative">
                <textarea name="cover_letter" placeholder=" " rows="6" class="peer block w-full rounded-lg border border-gray-300 px-3 pt-5 pb-2 text-gray-900 placeholder-transparent focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition-all">{{ old('cover_letter', $application->cover_letter ?? '') }}</textarea>
                <label class="absolute left-3 top-2 text-gray-500 text-sm transition-all peer-placeholder-shown:top-5 peer-placeholder-shown:text-gray-400 peer-placeholder-shown:text-base peer-focus:top-2 peer-focus:text-gray-700 peer-focus:text-sm">
                    Cover Letter
                </label>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="text-center">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 transition-colors duration-300 text-white font-semibold px-6 py-3 rounded shadow-lg transform hover:-translate-y-1 hover:scale-105">
                {{ isset($application) ? 'Update Application' : 'Submit Application' }}
            </button>
        </div>
    </form>
</div>
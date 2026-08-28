<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen py-10">

<div class="max-w-4xl mx-auto bg-white shadow-lg rounded-xl p-8">

    <h1 class="text-3xl font-bold text-gray-800 mb-2">
        Student Registration
    </h1>

    <p class="text-gray-500 mb-8">
        Please fill in the student's information.
    </p>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <strong>Please fix the following errors:</strong>

            <ul class="list-disc ml-5 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Student ID -->
            <div>
                <label class="block font-medium mb-2">Student ID</label>
                <input
                    type="text"
                    name="student_id"
                    value="{{ old('student_id') }}"
                    class="w-full border rounded-lg px-4 py-2"
                    required
                >
            </div>

            <!-- First Name -->
            <div>
                <label class="block font-medium mb-2">First Name</label>
                <input
                    type="text"
                    name="first_name"
                    value="{{ old('first_name') }}"
                    class="w-full border rounded-lg px-4 py-2"
                    required
                >
            </div>

            <!-- Middle Name -->
            <div>
                <label class="block font-medium mb-2">Middle Name</label>
                <input
                    type="text"
                    name="middle_name"
                    value="{{ old('middle_name') }}"
                    class="w-full border rounded-lg px-4 py-2"
                >
            </div>

            <!-- Last Name -->
            <div>
                <label class="block font-medium mb-2">Last Name</label>
                <input
                    type="text"
                    name="last_name"
                    value="{{ old('last_name') }}"
                    class="w-full border rounded-lg px-4 py-2"
                    required
                >
            </div>

            <!-- Email -->
            <div>
                <label class="block font-medium mb-2">Email Address</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="w-full border rounded-lg px-4 py-2"
                    required
                >
            </div>

            <!-- Mobile Number -->
            <div>
                <label class="block font-medium mb-2">Mobile Number</label>
                <input
                    type="text"
                    name="mobile_number"
                    value="{{ old('mobile_number') }}"
                    class="w-full border rounded-lg px-4 py-2"
                    required
                >
            </div>

            <!-- Date of Birth -->
            <div>
                <label class="block font-medium mb-2">Date of Birth</label>
                <input
                    type="date"
                    name="date_of_birth"
                    value="{{ old('date_of_birth') }}"
                    class="w-full border rounded-lg px-4 py-2"
                    required
                >
            </div>

            <!-- Gender -->
            <div>
                <label class="block font-medium mb-2">Gender</label>
                <select
                    name="gender"
                    class="w-full border rounded-lg px-4 py-2"
                    required
                >
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>

            <!-- Program -->
            <div>
                <label class="block font-medium mb-2">Program</label>

                <select
                    name="program"
                    class="w-full border rounded-lg px-4 py-2"
                    required
                >
                    <option value="">Select Program</option>

                    <option value="BSIT" {{ old('program') == 'BSIT' ? 'selected' : '' }}>
                        BSIT - Bachelor of Science in Information Technology
                    </option>

                    <option value="BSCS" {{ old('program') == 'BSCS' ? 'selected' : '' }}>
                        BSCS - Bachelor of Science in Computer Science
                    </option>
                </select>

                @error('program')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Year Level -->
            <div>
                <label class="block font-medium mb-2">Year Level</label>
                <select
                    name="year_level"
                    class="w-full border rounded-lg px-4 py-2"
                    required
                >
                    <option value="">Select Year Level</option>
                    <option value="1st Year">1st Year</option>
                    <option value="2nd Year">2nd Year</option>
                    <option value="3rd Year">3rd Year</option>
                    <option value="4th Year">4th Year</option>
                </select>
            </div>

            <!-- Address -->
            <div class="md:col-span-2">
                <label class="block font-medium mb-2">Address</label>
                <textarea
                    name="address"
                    rows="3"
                    class="w-full border rounded-lg px-4 py-2"
                    required
                >{{ old('address') }}</textarea>
            </div>

            <!-- Profile Picture -->
            <div class="md:col-span-2">
                <label class="block font-medium mb-2">Profile Picture</label>
                <input
                    type="file"
                    name="profile_picture"
                    accept=".jpg,.jpeg,.png"
                    class="w-full border rounded-lg px-4 py-2"
                    required
                >
                <p class="text-sm text-gray-500 mt-1">
                    JPG, JPEG, or PNG. Maximum size: 2 MB.
                </p>
            </div>

        </div>

        <button
            type="submit"
            class="mt-8 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700"
        >
            Register Student
        </button>

    </form>

</div>

</body>
</html>

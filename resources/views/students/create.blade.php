@extends('layouts.app')

@section('title', 'Register Student')

@section('content')

<div class="max-w-4xl mx-auto">

    <!-- Header -->
    <div class="mb-8">
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
            Student Management
        </p>

        <h1 class="mt-1 text-3xl font-bold tracking-tight">
            Register Student
        </h1>

        <p class="mt-2 text-gray-600 dark:text-gray-400">
            Enter the student's information below.
        </p>
    </div>


    <!-- Validation Errors -->
    @if ($errors->any())

        <div class="mb-6 rounded-xl border border-red-200
                    bg-red-50 p-5
                    dark:border-red-900
                    dark:bg-red-950">

            <h3 class="font-semibold text-red-800 dark:text-red-300">
                Please fix the following errors:
            </h3>

            <ul class="mt-2 list-disc list-inside
                       text-sm text-red-700
                       dark:text-red-400">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    <!-- Form Card -->
    <div class="rounded-2xl border border-gray-200
                bg-white shadow-sm
                dark:border-gray-800
                dark:bg-gray-900">

        <form action="{{ route('students.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="p-6 md:p-8">

            @csrf


            <!-- Personal Information -->
            <div class="mb-8">

                <h2 class="text-lg font-semibold">
                    Personal Information
                </h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Basic information about the student.
                </p>

            </div>


            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Student ID -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Student ID
                    </label>

                    <input
                        type="text"
                        name="student_id"
                        value="{{ old('student_id') }}"
                        required
                        class="w-full rounded-xl border border-gray-300
                               bg-white px-4 py-3
                               focus:border-gray-900
                               focus:ring-2 focus:ring-gray-200
                               outline-none
                               dark:border-gray-700
                               dark:bg-gray-800
                               dark:focus:border-white
                               dark:focus:ring-gray-700">

                    @error('student_id')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                <!-- First Name -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        First Name
                    </label>

                    <input
                        type="text"
                        name="first_name"
                        value="{{ old('first_name') }}"
                        required
                        class="w-full rounded-xl border border-gray-300
                               bg-white px-4 py-3
                               outline-none
                               focus:border-gray-900
                               focus:ring-2 focus:ring-gray-200
                               dark:border-gray-700
                               dark:bg-gray-800
                               dark:focus:border-white
                               dark:focus:ring-gray-700">

                    @error('first_name')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                <!-- Middle Name -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Middle Name
                        <span class="text-gray-400">(Optional)</span>
                    </label>

                    <input
                        type="text"
                        name="middle_name"
                        value="{{ old('middle_name') }}"
                        class="w-full rounded-xl border border-gray-300
                               bg-white px-4 py-3
                               outline-none
                               focus:border-gray-900
                               focus:ring-2 focus:ring-gray-200
                               dark:border-gray-700
                               dark:bg-gray-800
                               dark:focus:border-white
                               dark:focus:ring-gray-700">

                    @error('middle_name')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                <!-- Last Name -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Last Name
                    </label>

                    <input
                        type="text"
                        name="last_name"
                        value="{{ old('last_name') }}"
                        required
                        class="w-full rounded-xl border border-gray-300
                               bg-white px-4 py-3
                               outline-none
                               focus:border-gray-900
                               focus:ring-2 focus:ring-gray-200
                               dark:border-gray-700
                               dark:bg-gray-800
                               dark:focus:border-white
                               dark:focus:ring-gray-700">

                    @error('last_name')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full rounded-xl border border-gray-300
                               bg-white px-4 py-3
                               outline-none
                               focus:border-gray-900
                               focus:ring-2 focus:ring-gray-200
                               dark:border-gray-700
                               dark:bg-gray-800
                               dark:focus:border-white
                               dark:focus:ring-gray-700">

                    @error('email')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                <!-- Mobile -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Mobile Number
                    </label>

                    <input
                        type="text"
                        name="mobile_number"
                        value="{{ old('mobile_number') }}"
                        required
                        class="w-full rounded-xl border border-gray-300
                               bg-white px-4 py-3
                               outline-none
                               focus:border-gray-900
                               focus:ring-2 focus:ring-gray-200
                               dark:border-gray-700
                               dark:bg-gray-800
                               dark:focus:border-white
                               dark:focus:ring-gray-700">

                    @error('mobile_number')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
       <!-- Date of Birth -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Date of Birth
                    </label>

                    <div class="relative">
                        <input
                            datepicker
                            datepicker-format="yyyy-mm-dd"
                            type="text"
                            name="date_of_birth"
                            value="{{ old('date_of_birth') }}"
                            placeholder="Select date"
                            required
                            class="w-full rounded-xl border border-gray-300
                                bg-white px-4 py-3
                                text-gray-900
                                focus:border-gray-900
                                focus:ring-2 focus:ring-gray-200
                                dark:border-gray-700
                                dark:bg-gray-800
                                dark:text-white
                                dark:focus:border-white
                                dark:focus:ring-gray-700"
                        >

                        <div class="absolute inset-y-0 right-4
                                    flex items-center
                                    pointer-events-none">
                            📅
                        </div>
                    </div>

                    @error('date_of_birth')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Gender -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Gender
                    </label>

                    <select
                        name="gender"
                        required
                        class="w-full rounded-xl border border-gray-300
                               bg-white px-4 py-3
                               outline-none
                               focus:border-gray-900
                               focus:ring-2 focus:ring-gray-200
                               dark:border-gray-700
                               dark:bg-gray-800
                               dark:focus:border-white
                               dark:focus:ring-gray-700">

                        <option value="">Select Gender</option>

                        <option value="Male"
                            {{ old('gender') == 'Male' ? 'selected' : '' }}>
                            Male
                        </option>

                        <option value="Female"
                            {{ old('gender') == 'Female' ? 'selected' : '' }}>
                            Female
                        </option>

                    </select>

                    @error('gender')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                <!-- Program -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Program
                    </label>

                    <select
                        name="program"
                        required
                        class="w-full rounded-xl border border-gray-300
                               bg-white px-4 py-3
                               outline-none
                               focus:border-gray-900
                               focus:ring-2 focus:ring-gray-200
                               dark:border-gray-700
                               dark:bg-gray-800
                               dark:focus:border-white
                               dark:focus:ring-gray-700">

                        <option value="">Select Program</option>

                        <option value="BSIT"
                            {{ old('program') == 'BSIT' ? 'selected' : '' }}>
                            BSIT - Bachelor of Science in Information Technology
                        </option>

                        <option value="BSCS"
                            {{ old('program') == 'BSCS' ? 'selected' : '' }}>
                            BSCS - Bachelor of Science in Computer Science
                        </option>

                    </select>

                    @error('program')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                <!-- Year Level -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Year Level
                    </label>

                    <select
                        name="year_level"
                        required
                        class="w-full rounded-xl border border-gray-300
                               bg-white px-4 py-3
                               outline-none
                               focus:border-gray-900
                               focus:ring-2 focus:ring-gray-200
                               dark:border-gray-700
                               dark:bg-gray-800
                               dark:focus:border-white
                               dark:focus:ring-gray-700">

                        <option value="">Select Year Level</option>

                        @foreach(['1st Year', '2nd Year', '3rd Year', '4th Year'] as $year)
                            <option value="{{ $year }}"
                                {{ old('year_level') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach

                    </select>

                    @error('year_level')
                        <p class="mt-1 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>


            <!-- Address -->
            <div class="mt-6">

                <label class="block text-sm font-medium mb-2">
                    Address
                </label>

                <textarea
                    name="address"
                    rows="3"
                    required
                    class="w-full rounded-xl border border-gray-300
                           bg-white px-4 py-3
                           outline-none resize-none
                           focus:border-gray-900
                           focus:ring-2 focus:ring-gray-200
                           dark:border-gray-700
                           dark:bg-gray-800
                           dark:focus:border-white
                           dark:focus:ring-gray-700">{{ old('address') }}</textarea>

                @error('address')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            <!-- Profile Picture -->
            <div class="mt-8 pt-8 border-t border-gray-200
                        dark:border-gray-800">

                <h2 class="text-lg font-semibold">
                    Profile Picture
                </h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    JPG, JPEG, or PNG. Maximum size: 2 MB.
                </p>

                <input
                    type="file"
                    name="profile_picture"
                    accept=".jpg,.jpeg,.png"
                    required
                    class="mt-4 block w-full text-sm
                           text-gray-600
                           file:mr-4 file:rounded-lg
                           file:border-0
                           file:bg-gray-900
                           file:px-4 file:py-2
                           file:text-white
                           file:font-medium
                           hover:file:bg-gray-700
                           dark:text-gray-400
                           dark:file:bg-white
                           dark:file:text-gray-900">

                @error('profile_picture')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            <!-- Buttons -->
            <div class="mt-8 pt-6
                        border-t border-gray-200
                        dark:border-gray-800
                        flex flex-col sm:flex-row
                        gap-3 sm:justify-end">

                <a href="{{ route('students.index') }}"
                   class="px-6 py-3 rounded-xl
                          border border-gray-300
                          text-center font-medium
                          hover:bg-gray-100
                          dark:border-gray-700
                          dark:hover:bg-gray-800
                          transition">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="px-6 py-3 rounded-xl
                           bg-gray-900 text-white
                           font-medium
                           hover:bg-gray-700
                           dark:bg-white dark:text-gray-900
                           dark:hover:bg-gray-200
                           transition">
                    Register Student
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
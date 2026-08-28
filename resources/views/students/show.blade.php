@extends('layouts.app')

@section('title', 'Student Profile')

@section('content')

<div class="max-w-4xl mx-auto">

    <!-- Main Card -->
    <div class="rounded-2xl
                border border-gray-200 dark:border-gray-800
                bg-white dark:bg-gray-900
                shadow-sm overflow-hidden">

        <!-- Header -->
        <div class="px-6 py-8 text-center
                    border-b border-gray-200 dark:border-gray-800">

            <h1 class="text-3xl font-bold">
                Student Profile
            </h1>

            <p class="mt-2 text-gray-500 dark:text-gray-400">
                Registered student information
            </p>

        </div>


        <!-- Profile -->
        <div class="px-6 py-8 text-center">

            @if($student->profile_picture)

                <img
                    src="{{ asset('storage/' . $student->profile_picture) }}"
                    alt="Profile Picture"
                    class="w-36 h-36 mx-auto object-cover
                           rounded-full
                           border-4 border-gray-200
                           dark:border-gray-700
                           shadow-md">

            @else

                <div class="w-36 h-36 mx-auto
                            rounded-full
                            bg-gray-100 dark:bg-gray-800
                            flex items-center justify-center
                            text-gray-400">
                    No Photo
                </div>

            @endif

            <h2 class="mt-5 text-2xl font-bold">

                {{ $student->first_name }}
                {{ $student->middle_name }}
                {{ $student->last_name }}

            </h2>

        </div>


        <!-- Details -->
        <div class="px-6 pb-8">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                @php
                    $details = [
                        'Student ID' => $student->student_id,
                        'Email Address' => $student->email,
                        'Mobile Number' => $student->mobile_number,
                        'Date of Birth' => $student->date_of_birth,
                        'Gender' => $student->gender,
                        'Program' => $student->program,
                        'Year Level' => $student->year_level,
                        'Address' => $student->address,
                    ];
                @endphp

                @foreach($details as $label => $value)

                    <div class="rounded-xl
                                bg-gray-50 dark:bg-gray-800
                                border border-gray-100
                                dark:border-gray-700
                                p-4">

                        <p class="text-xs font-medium uppercase
                                  tracking-wide
                                  text-gray-500 dark:text-gray-400">
                            {{ $label }}
                        </p>

                        <p class="mt-1 font-semibold
                                  break-words">
                            {{ $value }}
                        </p>

                    </div>

                @endforeach

            </div>

        </div>


        <!-- Buttons -->
        <div class="px-6 py-6
                    border-t border-gray-200 dark:border-gray-800
                    flex flex-col sm:flex-row gap-3">

            <a
                href="{{ route('students.index') }}"
                class="flex-1 text-center rounded-xl
                       px-5 py-3
                       bg-gray-100 text-gray-900
                       hover:bg-gray-200
                       dark:bg-gray-800 dark:text-white
                       dark:hover:bg-gray-700
                       font-medium transition">
                ← Back to Student List
            </a>

            <a
                href="{{ route('students.create') }}"
                class="flex-1 text-center rounded-xl
                       px-5 py-3
                       bg-gray-900 text-white
                       hover:bg-gray-700
                       dark:bg-white dark:text-gray-900
                       dark:hover:bg-gray-200
                       font-medium transition">
                + Register Another Student
            </a>

        </div>

    </div>

</div>

@endsection
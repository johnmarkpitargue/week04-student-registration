@extends('layouts.app')

@section('title', 'Student List')

@section('content')

<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center
                sm:justify-between gap-4">

        <div>
            <h1 class="text-3xl font-bold tracking-tight">
                Registered Students
            </h1>

            <p class="mt-1 text-gray-500 dark:text-gray-400">
                View all students registered in the system.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center
                  rounded-xl px-5 py-3
                  bg-gray-900 text-white
                  hover:bg-gray-700
                  dark:bg-white dark:text-gray-900
                  dark:hover:bg-gray-200
                  font-medium transition-all duration-200
                  hover:-translate-y-0.5 shadow-sm">

            + Register Student

        </a>

    </div>

    <!-- Student Table -->
    <div class="rounded-2xl
                border border-gray-200 dark:border-gray-800
                bg-white dark:bg-gray-900
                shadow-sm overflow-hidden">

        @if($students->count() > 0)

            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-gray-50 dark:bg-gray-800/70">

                        <tr>

                            <th class="px-6 py-4 text-left
                                       font-semibold
                                       text-gray-600 dark:text-gray-300">
                                Student ID
                            </th>

                            <th class="px-6 py-4 text-left
                                       font-semibold
                                       text-gray-600 dark:text-gray-300">
                                Name
                            </th>

                            <th class="px-6 py-4 text-left
                                       font-semibold
                                       text-gray-600 dark:text-gray-300">
                                Email
                            </th>

                            <th class="px-6 py-4 text-left
                                       font-semibold
                                       text-gray-600 dark:text-gray-300">
                                Program
                            </th>

                            <th class="px-6 py-4 text-left
                                       font-semibold
                                       text-gray-600 dark:text-gray-300">
                                Year
                            </th>

                            <th class="px-6 py-4 text-right
                                       font-semibold
                                       text-gray-600 dark:text-gray-300">
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y
                                  divide-gray-100
                                  dark:divide-gray-800">

                        @foreach($students as $student)

                            <tr class="transition-colors
                                       hover:bg-gray-50
                                       dark:hover:bg-gray-800/50">

                                <td class="px-6 py-4
                                           font-medium">
                                    {{ $student->student_id }}
                                </td>

                                <td class="px-6 py-4">

                                    <div class="font-medium">
                                        {{ $student->first_name }}
                                        {{ $student->middle_name }}
                                        {{ $student->last_name }}
                                    </div>

                                </td>

                                <td class="px-6 py-4
                                           text-gray-500
                                           dark:text-gray-400">

                                    {{ $student->email }}

                                </td>

                                <td class="px-6 py-4">

                                    <span class="inline-flex
                                                 rounded-full
                                                 bg-gray-100
                                                 dark:bg-gray-800
                                                 px-3 py-1
                                                 text-xs font-medium">

                                        {{ $student->program }}

                                    </span>

                                </td>

                                <td class="px-6 py-4">
                                    {{ $student->year_level }}
                                </td>

                                <td class="px-6 py-4 text-right">

                                    <a href="{{ route('students.show', $student->id) }}"
                                       class="inline-flex
                                              items-center
                                              rounded-lg
                                              px-4 py-2
                                              bg-gray-900 text-white
                                              hover:bg-gray-700
                                              dark:bg-white
                                              dark:text-gray-900
                                              dark:hover:bg-gray-200
                                              transition">

                                        View

                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <!-- Empty State -->

            <div class="px-6 py-16 text-center">

                <div class="text-5xl mb-4">
                    🎓
                </div>

                <h3 class="text-lg font-semibold">
                    No students registered yet
                </h3>

                <p class="mt-2 text-gray-500 dark:text-gray-400">
                    Register your first student to get started.
                </p>

                <a href="{{ route('students.create') }}"
                   class="inline-flex mt-6
                          rounded-xl px-5 py-3
                          bg-gray-900 text-white
                          hover:bg-gray-700
                          dark:bg-white dark:text-gray-900
                          transition">

                    Register Student

                </a>

            </div>

        @endif

    </div>

</div>

@endsection
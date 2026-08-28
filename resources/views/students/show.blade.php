<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Profile</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
        }

        .container {
            width: 95%;
            max-width: 900px;
            margin: 40px auto;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .title {
            text-align: center;
            margin-bottom: 30px;
        }

        .title h1 {
            margin: 0;
            font-size: 30px;
        }

        .title p {
            color: #6b7280;
        }

        .profile {
            text-align: center;
            margin-bottom: 30px;
        }

        .profile img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid #e5e7eb;
        }

        .profile-name {
            font-size: 24px;
            font-weight: bold;
            margin-top: 15px;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .detail {
            background: #f9fafb;
            padding: 15px;
            border-radius: 8px;
        }

        .detail.full {
            grid-column: span 2;
        }

        .label {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 5px;
        }

        .value {
            font-weight: bold;
            word-break: break-word;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            text-decoration: none;
            color: white;
            padding: 12px 18px;
            border-radius: 7px;
            font-weight: bold;
        }

        .btn-list {
            background: #4b5563;
        }

        .btn-register {
            background: #2563eb;
        }

        .btn-list:hover {
            background: #374151;
        }

        .btn-register:hover {
            background: #1d4ed8;
        }

        @media (max-width: 650px) {
            .details {
                grid-template-columns: 1fr;
            }

            .detail.full {
                grid-column: span 1;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <div class="title">
            <h1>Student Profile</h1>
            <p>Registered student information</p>
        </div>

        <div class="profile">

            @if($student->profile_picture)

                <img
                    src="{{ asset('storage/' . $student->profile_picture) }}"
                    alt="Profile Picture"
                >

            @else

                <div>
                    No Profile Picture
                </div>

            @endif

            <div class="profile-name">
                {{ $student->first_name }}
                {{ $student->middle_name }}
                {{ $student->last_name }}
            </div>

        </div>

        <div class="details">

            <div class="detail">
                <div class="label">Student ID</div>
                <div class="value">
                    {{ $student->student_id }}
                </div>
            </div>

            <div class="detail">
                <div class="label">Email Address</div>
                <div class="value">
                    {{ $student->email }}
                </div>
            </div>

            <div class="detail">
                <div class="label">Mobile Number</div>
                <div class="value">
                    {{ $student->mobile_number }}
                </div>
            </div>

            <div class="detail">
                <div class="label">Date of Birth</div>
                <div class="value">
                    {{ $student->date_of_birth }}
                </div>
            </div>

            <div class="detail">
                <div class="label">Gender</div>
                <div class="value">
                    {{ $student->gender }}
                </div>
            </div>

            <div class="detail">
                <div class="label">Program</div>
                <div class="value">
                    {{ $student->program }}
                </div>
            </div>

            <div class="detail">
                <div class="label">Year Level</div>
                <div class="value">
                    {{ $student->year_level }}
                </div>
            </div>

            <div class="detail full">
                <div class="label">Address</div>
                <div class="value">
                    {{ $student->address }}
                </div>
            </div>

        </div>

        <div class="buttons">

            <a
                href="{{ route('students.index') }}"
                class="btn btn-list"
            >
                ← Back to Student List
            </a>

            <a
                href="{{ route('students.create') }}"
                class="btn btn-register"
            >
                + Register Another Student
            </a>

        </div>

    </div>

</div>

</body>
</html>
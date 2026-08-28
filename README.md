# Student Registration System

## Introduction

The Student Registration System is a Laravel-based web application developed for the Week 4 laboratory activity in ITST 302 – Client-Server Technologies.

The system allows students to register their personal and academic information through an online registration form. It validates submitted information, stores student records in a MySQL database, uploads and displays a student profile picture, and provides a student profile page and student list.

This project demonstrates how Laravel handles client requests, server-side validation, database operations, file uploads, and user notifications through flash messages.

---

## Objectives

The objectives of this project are to:

- Develop a registration form using Laravel Blade templates.
- Process form submissions using Laravel controllers.
- Implement server-side validation.
- Prevent invalid student information from being submitted.
- Store student records in a MySQL database.
- Upload and securely store student profile pictures.
- Display success and validation error messages.
- Display registered student information.
- Understand the Laravel request lifecycle.
- Apply Git version control and project documentation practices.

---

## Features

The Student Registration System includes:

- Student registration form
- Student ID validation
- Name and personal information fields
- Email validation
- Mobile number validation
- BSIT and BSCS program selection
- Year level selection
- Address input
- Profile picture upload
- Server-side validation
- Flash success messages
- Student profile page
- Student list
- Student profile viewing
- MySQL database integration

---

## Laravel Request Lifecycle

When a student submits the registration form, the request follows several stages in the Laravel application.

### Request Flow

![Laravel Request Lifecycle](documentation/laravel-request-lifecycle.png)

## Validation Rules

The Student Registration System uses Laravel server-side validation to make sure that submitted student information is complete, valid, and safe before it is stored in the MySQL database. The validation rules also help prevent duplicate records and invalid file uploads.

## Required Fields

Required validation ensures that important information is provided before the registration is processed. Fields such as Student ID, name, email, program, year level, and address should not be empty because they are necessary for creating a complete student record.

## Unique Constraints

The Student ID and email address must be unique. This prevents two students from being registered using the same Student ID or email address. It helps maintain accurate and reliable student records.

## Email Validation

The email field uses email validation to make sure the submitted value follows a valid email format.

## Numeric Validation

Numeric validation is applied to the Student ID and mobile number. This prevents users from entering letters where numerical information is expected.

## Image Validation

The profile picture is validated to ensure that the uploaded file is an image. The system accepts:

.jpg
.jpeg
.png

This helps prevent unsupported files from being uploaded and provides safer file handling. Laravel's activity specifically requires the profile picture to use image validation and store the uploaded file through Laravel Storage.

## File Size Restriction

The profile picture has a maximum file size of 2 MB,
The max:2048 rule limits the upload to 2 MB. This helps prevent unnecessarily large files from consuming storage space and can improve application performance.

## Database Design

![The Entity Relationship Design](documentation/database-erd.png)

## Flowchart 

![Flowchart of Registration System](documentation/registration-flowchart.png)

## Screenshot
![Registration Form](screenshot/Registration_Form.png)

![Validation Errors](screenshot/Validation_Error.png)
![Validation Errors](screenshot/Validation_Errors.png)

![Successful Registration](screenshot/Successful_Registration.png)

![Flash Message](screenshot/Flash_Message.png)

![Uploaded Profile Picture](screenshot/Uploaded_Profile.png)

![Database Table](screenshot/Database_Table.png)

![Student Profile Page](screenshot/Student_Profile.png)

![VS Code Project Structure](screenshot/VSCode_ProjectStructure.png)

![Github Repository](screenshot/Github_Repository.png)


## Problems Encountered

Problem 1: Student ID Validation

One problem we encountered was that the Student ID initially accepted letters and other characters. This was not suitable because the system requires the Student ID to contain numbers only and to be unique.

Problem 2: Email and Mobile Number Validation

We also encountered validation problems with the email and mobile number fields. Invalid email addresses could cause errors, while mobile numbers needed to accept numbers only. At first, the validation messages were not properly customized, which made the errors less clear to the user.

Problem 3: Dark Mode and Page Layout

Another problem occurred when we added dark mode. The registration page worked with dark mode, but the Student List and Student Profile pages used their own HTML and CSS instead of the shared layout. Because of this, some text became difficult to see and the pages did not consistently follow the selected theme.

Problem 4: Date of Birth Input

We also experienced an issue with the Date of Birth field. The calendar initially did not allow the year and month to be selected properly, making it difficult to enter a student's birth date accurately.

## Solutions
Solution 1: Student ID Validation

I updated the Laravel validation rules to require a numeric and unique Student ID, I also added custom error messages so users receive clear information when the Student ID is invalid or already registered.

Solution 2: Email and Mobile Validation

I used Laravel's built-in validation rules:

'email' => 'required|email|unique:students,email',
'mobile_number' => 'required|numeric',

Custom messages were also added to explain the errors clearly to users.

Solution 3: Shared Layout and Dark Mode
We created a shared:

resources/views/layouts/app.blade.php

The Student List, Student Profile, and Registration pages were then connected to this layout. This allowed the navigation, styling, and dark mode functionality to remain consistent throughout the system.

Solution 4: Date of Birth Calendar

We adjusted the Date of Birth input and calendar implementation so that users can properly select the month, day, and year instead of manually entering the date.

## Reflection

Developing the Student Registration System taught me that validation is an important part of building a reliable web application. At first, it seemed that creating a registration form was mainly about designing the fields and saving the information to the database. However, while developing the system, I learned that accepting information from users without proper validation can cause errors, duplicate records, and unreliable data. Validation makes sure that the information entered follows the rules required by the system.

One of the most important lessons I learned was how to properly handle user input. Users may enter incorrect, incomplete, or unexpected information. For example, the Student ID should contain numbers and must be unique, while the email address should follow a valid email format. The mobile number should also contain numbers only. These rules help maintain clean and organized records in the database. Laravel's validation features made it easier to define these requirements and provide understandable error messages to users.

I also learned the difference between client-side and server-side validation. Client-side validation can provide quick feedback to users before the form is submitted, which improves the user experience. However, it should not be the only protection used by an application because users can bypass browser-based validation. Server-side validation is more important because the data is checked by the application before it is saved to the database. This provides an additional layer of protection and helps prevent invalid data from entering the system.

File security was another important lesson from this project. The registration system allows users to upload profile pictures, so the application must restrict the types and sizes of files that can be uploaded. Allowing unrestricted files could create security risks. Using image validation and file size restrictions helps reduce these risks and prevents users from uploading inappropriate or potentially harmful files.

Finally, I learned that student registration systems are similar to systems used in real-world organizations. Schools, companies, hospitals, and other organizations collect and manage information through registration and record-management systems. These systems need accurate data, proper validation, secure file handling, and an easy-to-use interface. Features such as student lists, profiles, validation, and database storage demonstrate how basic web development concepts can be applied to practical enterprise software.

## References

Laravel. (n.d.). Laravel documentation. Laravel Documentation

MDN Web Docs. (n.d.). MDN Web Docs. MDN Web Docs

MySQL. (n.d.). MySQL 8.0 reference manual. MySQL Documentation

PHP Documentation Group. (n.d.). PHP manual. PHP Documentation

Tailwind Labs. (n.d.). Tailwind CSS documentation. Tailwind CSS Documentation
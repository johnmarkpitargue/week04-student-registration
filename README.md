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


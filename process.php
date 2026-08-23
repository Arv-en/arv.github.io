<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid access. Please submit the form first.");
}

/* ==============================
   GET FORM DATA
================================= */

$full_name = htmlspecialchars(trim($_POST['full_name'] ?? ''));
$username = htmlspecialchars(trim($_POST['username'] ?? ''));
$email = htmlspecialchars(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';
$age = htmlspecialchars(trim($_POST['age'] ?? ''));
$birthdate = htmlspecialchars(trim($_POST['birthdate'] ?? ''));
$gender = htmlspecialchars(trim($_POST['gender'] ?? ''));
$contact = htmlspecialchars(trim($_POST['contact'] ?? ''));
$address = htmlspecialchars(trim($_POST['address'] ?? ''));
$city = htmlspecialchars(trim($_POST['city'] ?? ''));
$province = htmlspecialchars(trim($_POST['province'] ?? ''));
$zip = htmlspecialchars(trim($_POST['zip'] ?? ''));
$status = htmlspecialchars(trim($_POST['status'] ?? ''));
$education = htmlspecialchars(trim($_POST['education'] ?? ''));
$course = htmlspecialchars(trim($_POST['course'] ?? ''));
$school = htmlspecialchars(trim($_POST['school'] ?? ''));
$year_level = htmlspecialchars(trim($_POST['year_level'] ?? ''));
$language = htmlspecialchars(trim($_POST['language'] ?? ''));
$intro = htmlspecialchars(trim($_POST['intro'] ?? ''));


/* ==============================
   GET HOBBIES
================================= */

$hobbies = "None selected";

if (isset($_POST['hobbies']) && is_array($_POST['hobbies'])) {

    $clean_hobbies = [];

    foreach ($_POST['hobbies'] as $hobby) {
        $clean_hobbies[] = htmlspecialchars(trim($hobby));
    }

    if (!empty($clean_hobbies)) {
        $hobbies = implode(", ", $clean_hobbies);
    }
}


/* ==============================
   VALIDATION
================================= */

$required_fields = [
    $full_name,
    $username,
    $email,
    $password,
    $age,
    $birthdate,
    $gender,
    $contact,
    $address,
    $city,
    $province,
    $zip,
    $status,
    $education,
    $course,
    $school,
    $year_level,
    $language,
    $intro
];

foreach ($required_fields as $field) {

    if (empty($field)) {
        die("Error: Please complete all required fields.");
    }
}


/* ==============================
   EMAIL VALIDATION
================================= */

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Error: Invalid email address.");
}


/* ==============================
   PASSWORD VALIDATION
================================= */

if (strlen($password) < 8) {
    die("Error: Password must contain at least 8 characters.");
}


/* ==============================
   CONTACT VALIDATION
================================= */

if (!preg_match("/^[0-9]{11}$/", $contact)) {
    die("Error: Contact number must contain exactly 11 digits.");
}


/* ==============================
   AGE VALIDATION
================================= */

if (!is_numeric($age) || $age < 1 || $age > 100) {
    die("Error: Invalid age.");
}


/* ==============================
   PASSWORD DISPLAY
================================= */

$hidden_password = str_repeat("*", strlen($password));

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Student Information Submitted</title>

    <link rel="stylesheet" href="style.css">

    <style>

        /* ==============================
           RESULT PAGE
        ================================= */

        .result-page {
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 30px 15px;

            background:
                linear-gradient(
                    135deg,
                    #e3f2fd,
                    #f5f9ff
                );
        }


        .result-card {

            width: 100%;
            max-width: 950px;

            background: white;

            border-radius: 20px;

            padding: 35px;

            box-shadow:
                0 15px 40px rgba(21, 101, 192, 0.12);

            border: 1px solid
                rgba(21, 101, 192, 0.08);
        }


        /* ==============================
           SUCCESS HEADER
        ================================= */

        .success-header {

            text-align: center;

            padding-bottom: 25px;

            border-bottom: 1px solid #e5eaf0;

            margin-bottom: 25px;
        }


        .success-icon {

            width: 65px;
            height: 65px;

            margin: 0 auto 15px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #e8f5e9;

            color: #2e7d32;

            font-size: 32px;

            font-weight: bold;
        }


        .success-header h1 {

            color: #1565c0;

            font-size: 25px;

            margin-bottom: 7px;
        }


        .success-header p {

            color: #78909c;

            font-size: 13px;
        }


        /* ==============================
           INFORMATION GRID
        ================================= */

        .info-grid {

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 14px;
        }


        .info-box {

            padding: 15px 17px;

            background: #f8fafc;

            border: 1px solid #e3e9ee;

            border-radius: 11px;

            transition: 0.2s ease;
        }


        .info-box:hover {

            background: #f1f8ff;

            border-color: #90caf9;
        }


        .info-box.full {

            grid-column: 1 / -1;
        }


        .info-label {

            display: block;

            font-size: 11px;

            color: #90a4ae;

            font-weight: 700;

            text-transform: uppercase;

            letter-spacing: 0.4px;

            margin-bottom: 5px;
        }


        .info-value {

            display: block;

            color: #263238;

            font-size: 14px;

            font-weight: 600;

            word-break: break-word;

            line-height: 1.5;
        }


        /* ==============================
           SECTION TITLE
        ================================= */

        .result-section {

            margin-bottom: 18px;
        }


        .result-section-title {

            display: flex;

            align-items: center;

            gap: 10px;

            color: #1565c0;

            font-size: 16px;

            margin-bottom: 12px;
        }


        .result-section-title span {

            width: 30px;
            height: 30px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 8px;

            background: #e3f2fd;

            color: #1565c0;

            font-size: 12px;

            font-weight: bold;
        }


        /* ==============================
           BUTTONS
        ================================= */

        .result-buttons {

            display: flex;

            gap: 12px;

            margin-top: 25px;

            padding-top: 20px;

            border-top: 1px solid #e5eaf0;
        }


        .result-btn {

            flex: 1;

            display: flex;

            align-items: center;

            justify-content: center;

            height: 45px;

            border-radius: 10px;

            text-decoration: none;

            font-size: 13px;

            font-weight: 700;

            transition: 0.2s ease;
        }


        .back-btn {

            background: #eceff1;

            color: #546e7a;
        }


        .back-btn:hover {

            background: #cfd8dc;
        }


        .new-btn {

            background:
                linear-gradient(
                    135deg,
                    #1565c0,
                    #1976d2
                );

            color: white;

            box-shadow:
                0 6px 15px
                rgba(21, 101, 192, 0.22);
        }


        .new-btn:hover {

            transform: translateY(-1px);

            box-shadow:
                0 8px 20px
                rgba(21, 101, 192, 0.30);
        }


        /* ==============================
           FOOTER
        ================================= */

        .result-footer {

            text-align: center;

            color: #90a4ae;

            font-size: 10px;

            margin-top: 18px;
        }


        /* ==============================
           MOBILE
        ================================= */

        @media (max-width: 700px) {

            .result-page {
                padding: 15px;
            }

            .result-card {
                padding: 22px 18px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .info-box.full {
                grid-column: auto;
            }

            .result-buttons {
                flex-direction: column;
            }

            .success-header h1 {
                font-size: 21px;
            }
        }

    </style>

</head>


<body>


<div class="result-page">

    <div class="result-card">


        <!-- SUCCESS HEADER -->

        <div class="success-header">

            <div class="success-icon">
                ✓
            </div>

            <h1>
                Information Submitted Successfully!
            </h1>

            <p>
                Your student information has been received.
            </p>

        </div>


        <!-- PERSONAL INFORMATION -->

        <div class="result-section">

            <div class="result-section-title">
                <span>01</span>
                Personal Information
            </div>


            <div class="info-grid">

                <div class="info-box">

                    <span class="info-label">
                        Full Name
                    </span>

                    <span class="info-value">
                        <?= $full_name ?>
                    </span>

                </div>


                <div class="info-box">

                    <span class="info-label">
                        Username
                    </span>

                    <span class="info-value">
                        <?= $username ?>
                    </span>

                </div>


                <div class="info-box">

                    <span class="info-label">
                        Email Address
                    </span>

                    <span class="info-value">
                        <?= $email ?>
                    </span>

                </div>


                <div class="info-box">

                    <span class="info-label">
                        Password
                    </span>

                    <span class="info-value">
                        <?= $hidden_password ?>
                    </span>

                </div>


                <div class="info-box">

                    <span class="info-label">
                        Age
                    </span>

                    <span class="info-value">
                        <?= $age ?>
                    </span>

                </div>


                <div class="info-box">

                    <span class="info-label">
                        Birthdate
                    </span>

                    <span class="info-value">
                        <?= $birthdate ?>
                    </span>

                </div>


                <div class="info-box">

                    <span class="info-label">
                        Gender
                    </span>

                    <span class="info-value">
                        <?= $gender ?>
                    </span>

                </div>


                <div class="info-box">

                    <span class="info-label">
                        Contact Number
                    </span>

                    <span class="info-value">
                        <?= $contact ?>
                    </span>

                </div>

            </div>

        </div>


        <!-- ADDRESS -->

        <div class="result-section">

            <div class="result-section-title">
                <span>02</span>
                Address Information
            </div>


            <div class="info-grid">

                <div class="info-box full">

                    <span class="info-label">
                        Address
                    </span>

                    <span class="info-value">
                        <?= $address ?>
                    </span>

                </div>


                <div class="info-box">

                    <span class="info-label">
                        City / Municipality
                    </span>

                    <span class="info-value">
                        <?= $city ?>
                    </span>

                </div>


                <div class="info-box">

                    <span class="info-label">
                        Province
                    </span>

                    <span class="info-value">
                        <?= $province ?>
                    </span>

                </div>


                <div class="info-box">

                    <span class="info-label">
                        Postal / ZIP Code
                    </span>

                    <span class="info-value">
                        <?= $zip ?>
                    </span>

                </div>


                <div class="info-box">

                    <span class="info-label">
                        Civil Status
                    </span>

                    <span class="info-value">
                        <?= $status ?>
                    </span>

                </div>

            </div>

        </div>


        <!-- EDUCATION -->

        <div class="result-section">

            <div class="result-section-title">
                <span>03</span>
                Educational Information
            </div>


            <div class="info-grid">

                <div class="info-box">

                    <span class="info-label">
                        Educational Attainment
                    </span>

                    <span class="info-value">
                        <?= $education ?>
                    </span>

                </div>


                <div class="info-box">

                    <span class="info-label">
                        Course / Program
                    </span>

                    <span class="info-value">
                        <?= $course ?>
                    </span>

                </div>


                <div class="info-box">

                    <span class="info-label">
                        School / University
                    </span>

                    <span class="info-value">
                        <?= $school ?>
                    </span>

                </div>


                <div class="info-box">

                    <span class="info-label">
                        Year Level
                    </span>

                    <span class="info-value">
                        <?= $year_level ?>
                    </span>

                </div>


                <div class="info-box full">

                    <span class="info-label">
                        Preferred Programming Language
                    </span>

                    <span class="info-value">
                        <?= $language ?>
                    </span>

                </div>

            </div>

        </div>


        <!-- INTERESTS -->

        <div class="result-section">

            <div class="result-section-title">
                <span>04</span>
                Interests & Introduction
            </div>


            <div class="info-grid">

                <div class="info-box full">

                    <span class="info-label">
                        Hobbies / Interests
                    </span>

                    <span class="info-value">
                        <?= $hobbies ?>
                    </span>

                </div>


                <div class="info-box full">

                    <span class="info-label">
                        Short Personal Introduction
                    </span>

                    <span class="info-value">
                        <?= nl2br($intro) ?>
                    </span>

                </div>

            </div>

        </div>


        <!-- BUTTONS -->

        <div class="result-buttons">

            <a
                href="index.html"
                class="result-btn back-btn"
            >
                ← Back to Form
            </a>


            <a
                href="index.html"
                class="result-btn new-btn"
            >
                + Submit Another Student
            </a>

        </div>


        <div class="result-footer">
            Student Information System • Submission Complete
        </div>


    </div>

</div>


</body>

</html>
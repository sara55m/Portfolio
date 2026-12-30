@extends('layouts.app')

@section('content')

<section id="trainings" class="section-padding">

    <div class="container">

        <!-- TITLE -->

        <div class="text-center mb-5">

            <h2 class="section-title">
                Trainings
            </h2>

            <p class="section-subtitle">
                Courses, internships, and professional training experiences.
            </p>

        </div>

        <!-- TRAININGS -->

        <div class="row g-4">

            <!-- Training Card -->

            <!--Huma Volve-->
            <div class="col-lg-6">

                <div class="training-card">

                    <div class="training-icon">

                        <i class="bi bi-laptop"></i>

                    </div>

                    <div class="training-content">

                        <h3>
                            Huma Volve Intrnship
                        </h3>

                        <h5>Backend Training Program (Virtual, Part-Time)</h5>

                        <span class="training-date">
                            11/2025-12/2025
                        </span>

                        <ul class="training-points">
                            <li>Built a patient-doctor appointment REST API in Laravel: appointment module (book, reschedule, cancel), patient and doctor bookings, and a Stripe-integrated checkout, tested with Postman.</li>
                            <li>Developed the car and car-rental module, with Stripe checkout, for a trip booking platform (Laravel, Blade).</li>
                            <li>Collaborated with a virtual backend team through regular meetings on Gather, following real project workflows.</li>
                        </ul>
            
                        <div class="training-tags">
                            <span>Laravel</span>
                            <span>REST API</span>
                            <span>Stripe</span>
                            <span>Postman</span>
                            <span>Blade</span>
                            <span>Remote Teamwork</span>
                        </div>

                        <a href="https://drive.google.com/file/d/1zJoi6x1qFX6ltrE13TV6rW1oSbiQVVYq/view?usp=sharing"
                            target="_blank" class="certificate-btn">
                                <i class="bi bi-award-fill"></i>
                                View Certificate
                        </a>

                    </div>

                </div>

            </div>

             <!--DEPI-->
            <div class="col-lg-6">

                <div class="training-card">

                    <div class="training-icon">

                        <i class="bi bi-laptop"></i>

                    </div>

                    <div class="training-content">

                        <h3>Digital Egypt Pioneers Initiative (DEPI)</h3>

                        <h5>Backend Laravel Training</h5>

                        <span class="training-date">04/2024 – 12/2024</span>

                        <ul class="training-points">
                            <li>Completed intensive backend training in Laravel, PHP, MySQL, REST APIs, authentication, and database design, plus English, soft skills, and freelancing sessions.</li>
                            <li>Built <strong>Jobee</strong>, a job portal capstone project (Laravel, MySQL, Bootstrap) with job search, applications, resume uploads, and an admin dashboard.</li>
                        </ul>

                        <div class="training-tags">
                            <span>Laravel</span>
                            <span>PHP</span>
                            <span>MySQL</span>
                            <span>REST APIs</span>
                            <span>Blade</span>
                            <span>Javascript</span>
                            <span>HTML</span>
                            <span>CSS</span>
                        </div>

                        <a href="https://drive.google.com/file/d/148-NE8uchzYo-TbcpOXP8Q01QaYuaKDo/view?usp=sharing"
                        target="_blank" class="certificate-btn">
                            <i class="bi bi-award-fill"></i>
                            View Certificate
                        </a>

                    </div>

                </div>

            </div>

            <!-- Training Card -->

            <!-- ITI -->
            <div class="col-lg-6">
                <div class="training-card h-100">

                    <div class="training-icon">
                        <i class="bi bi-briefcase"></i>
                    </div>

                    <div class="training-content">

                        <h3>Summer Training, Information Technology Institute (ITI)</h3>

                        <h5>Web Development using PHP</h5>

                        <span class="training-date">06/2022 – 08/2022</span>

                        <ul class="training-points">
                            <li>Practiced backend development with PHP and MySQL, including database work, debugging, and teamwork on practical software engineering workflows.</li>
                        </ul>

                        <div class="training-tags">
                            <span>PHP</span>
                            <span>MySQL</span>
                            <span>Laravel</span>
                            <span>Teamwork</span>
                            <span>Blade</span>
                        </div>

                        <a href="https://drive.google.com/file/d/1BrX496mss2gtzoQcDKy-zTLGhuc40IQ5/view?usp=drive_link"
                        target="_blank" class="certificate-btn">
                            <i class="bi bi-award-fill"></i>
                            View Certificate
                        </a>

                    </div>
                </div>
            </div>

            <!-- CCIC -->
            <div class="col-lg-6">
                <div class="training-card h-100">

                    <div class="training-icon">
                        <i class="bi bi-briefcase"></i>
                    </div>

                    <div class="training-content">

                        <h3>Summer Training, CCIC</h3>

                        <h5>Backend Development (PHP / MySQL / Laravel)</h5>

                        <span class="training-date">06/2021 – 08/2021</span>

                        <ul class="training-points">
                            <li>Learned PHP, MySQL, and Laravel through live lectures and weekly hands-on tasks at the Consulting of Computers and Information Center (CCIC).</li>
                        </ul>

                        <div class="training-tags">
                            <span>PHP</span>
                            <span>MySQL</span>
                            <span>Laravel</span>
                            <span>Blade</span>
                        </div>

                        <a href="https://drive.google.com/file/d/1SyQw_XItWEsspBbA7TOp6F3sNeJlsxk3/view?usp=drive_link"
                        target="_blank" class="certificate-btn">
                            <i class="bi bi-award-fill"></i>
                            View Certificate
                        </a>

                    </div>
                </div>
            </div>

        </div>

    </div>

</section>

@endsection

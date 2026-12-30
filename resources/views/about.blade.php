@extends('layouts.app')

@section('content')

<section class="about-section">

    <div class="container">

        <div class="row align-items-center">

            <!-- LEFT CONTENT -->
            <div class="col-lg-7">

                <p class="section-subtitle">
                    ABOUT ME
                </p>

                <h1 class="about-title">
                    Junior Backend Developer building reliable Laravel apps
                </h1>

                <div class="about-text">
                    <p>Junior Backend Developer from Egypt with over a year of experience building RESTful APIs and web applications using PHP, Laravel, and MySQL, including ERP and booking platforms used in production.</p>
                
                    <p>I've built booking systems, job portals, and admin dashboards with Filament, following clean architecture and solid database design. My Booking Platform includes Stripe payments with partial payments and refunds, and Groq-powered AI features.</p>
                
                    <p>I'm organized, I plan my work carefully, and I adapt quickly to change. I use AI tools like Claude for code reviews and debugging, then test everything myself. I enjoy working in teams where people help each other and I learn something new every day.</p>
                </div>

                <div class="about-info">

                    <div class="info-item">
                        <span>Name:</span>
                        Sara Mohamed
                    </div>

                    <div class="info-item">
                        <span>Email:</span>
                        sara.mohamed7611250@gmail.com
                    </div>

                    <div class="info-item">
                        <span>Location:</span>
                        Egypt , Damietta , New Damietta
                    </div>

                    <div class="info-item">

                        <span>Education:</span>

                        <p class="mb-1">
                            Faculty of Computers and Information — Mansoura University
                        </p>

                        <p class="info-date">
                            2019 - 2023
                        </p>

                        <a
                            href="https://drive.google.com/file/d/1mxAiMCUO0Y_FtQWboeaWjQAyVWG2BChG/view?usp=drive_link"
                            target="_blank"
                            class="certificate-link"
                        >
                            View Certificate
                        </a>

                    </div>

                    <div class="info-item">
                        <span>Specialization:</span>
                        Laravel Backend Development
                    </div>

                </div>

            </div>

            <!-- RIGHT IMAGE -->
            <div class="col-lg-5 text-center">

                <div class="about-image-wrapper">

                    <div class="about-image-border"></div>

                    <img
                        src="{{ asset('images/personal3.jpg') }}"
                        alt="Sara Mohamed"
                        class="about-image"
                    >

                </div>

            </div>

        </div>

    </div>

</section>

@endsection

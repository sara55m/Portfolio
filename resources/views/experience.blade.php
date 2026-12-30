@extends('layouts.app')

@section('content')

<section id="experience" class="section-padding">

    <div class="container">

        <h2 class="section-title text-center">
            Experience
        </h2>

        <div class="timeline">

            <!-- Subcode -->

            <div class="timeline-item">

                <div class="timeline-dot"></div>

                <div class="experience-card">

                    <div class="d-flex justify-content-between flex-wrap mb-3">

                        <h4>
                            Backend Developer at Subcode
                        </h4>

                        <span class="experience-date">
                            11/2025 - 01/2026
                        </span>

                    </div>

                    <ul>

                        <li>
                            Built a menu module and QR code generator (shareable via WhatsApp, with public menu and QR routes) for a multi-tenant restaurant system using Laravel, Blade, and MySQL.
                        </li>
                    
                        <li>
                            Added Arabic and Turkish multilingual support and map search with JavaScript, and fixed redirection bugs with Form Request validation and clear error messages.
                        </li>
                    
                        <li>
                            Developed personalized travel packages with inline hotel creation and database notifications in a Laravel/Filament tourism platform.
                        </li>
                    
                        <li>
                            Added full multi-language support to the tourism platform Filament dashboard and built the About Us and Why Us Filament resources along with their API endpoints, with all endpoints tested using Postman.
                        </li>
                    
                    </ul>

                </div>

            </div>

            <!-- Qeyam -->

            <div class="timeline-item">

                <div class="timeline-dot"></div>

                <div class="experience-card">

                    <div class="d-flex justify-content-between flex-wrap mb-3">

                        <h4>
                            Backend Developer at Qeyam
                        </h4>

                        <span class="experience-date">
                            04/2025 - 10/2025
                        </span>

                    </div>

                    <ul>

                        <li>
                            Developed and maintained backend services for a modular ERP system using Laravel and MySQL, designing and testing RESTful APIs with Postman.
                        </li>
                    
                        <li>
                            Refactored 15+ controllers (most of the system) by moving logic into service classes and adding Form Request validation, significantly improving API response times and code maintainability.
                        </li>
                    
                        <li>
                            Built the HR module: employee shifts, shift assignments, attendance tracking, and late/absence penalty rules, with dedicated controllers and services.
                        </li>
                    
                        <li>
                            Added a Loyalty Points module (earning and redemption rules) to support customer retention.
                        </li>
                    
                        <li>
                            Implemented a Discount Codes system with code validation, expiry, and usage limits to support promotions.
                        </li>
                    
                        <li>
                            Coordinated tasks and progress with the team using Trello and Slack in a hybrid work setup.
                        </li>
                    
                    </ul>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection

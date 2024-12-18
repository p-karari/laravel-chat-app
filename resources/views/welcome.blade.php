<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shikisha Story Chat App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-image: url('bg.svg');
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
        }
        .img-zoom-box {
            height: 300px;
            overflow: hidden;
        }
        .img-zoom-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.15);

        }
        /* New style for the instruction box */
        .test-instructions {
            padding: 1rem;
            margin-top: 1.5rem;
            border-left: 5px solid var(--bs-primary); /* Use Bootstrap primary color */
            background-color: #f8f9fa; /* Light background color */
            font-size: 0.95rem;
        }
    </style>
</head>
<body class="antialiased">
<div
    class="relative flex items-top justify-center min-h-screen bg-gray-100 dark:bg-gray-900 sm:items-center py-4 sm:pt-0">

    <div class="container col-xxl-8 px-4 py-5">
        <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
            <div class="col-10 col-sm-8 col-lg-6 img-zoom-box">
                <img src="https://i.ibb.co/0rqKzzn/Screenshot-2022-09-20-022354.png"
                     class="d-block mx-lg-auto img-fluid"
                     alt="Bootstrap Themes" width="700" height="500"
                     loading="lazy"
                     style="object-fit: cover; height: 100%;">
            </div>
            <div class="col-lg-6">
                <h1 class="display-5 fw-bold lh-1 mb-3">
                    Shikisha Story <span class="text-primary">Chat App</span>
                </h1>
                <p class="lead">
                    Shikisha Story Chat App is a simple chat application that allows you to chat with your friends and family in
                    real time.
                </p>
                <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                    @if(Route::has('login'))
                        @auth
                            <a href="{{ url('/home') }}" class="btn btn-primary btn-lg px-4 me-md-2">Home</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4 me-md-2">Log in</a>
                            @if(Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="btn btn-outline-secondary btn-lg px-4">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
                
                <div class="test-instructions border rounded mt-4">
                    <p class="mb-0">
                        👨‍💻 <b>Recruiter Testing Instructions:</b> To test the full chat functionality, please click the 
                        <b><span class="text-primary">Register</span></b> button and create two separate accounts using different browsers or an incognito window. This will allow you to simulate a conversation.
                    </p>
                </div>
                
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
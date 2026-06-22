<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAHI | Software Developer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top custom-nav">
    <div class="container">
        <a class="navbar-brand" href="#">MAHI</a>

        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contacts</a></li>
            </ul>
        </div>
    </div>
</nav>

<section id="home" class="hero">
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6">
                <p class="small-title">Hello<span>.</span></p>
                <h2>I’m MAHI</h2>
                <h1>Software Developer</h1>

                <div class="mt-4">
                    <a href="#contact" class="btn main-btn">Got a project?</a>
                    <a href="{{ asset('assets/mahicv.pdf') }}" target="_blank" download class="btn outline-btn">My Resume</a>
                </div>
            </div>

            <div class="col-lg-6 text-center mt-5 mt-lg-0">
                <div class="profile-circle">
                    <img src="{{ asset('assets/mahi_img.jpeg') }}" alt="MAHI">
                </div>
            </div>
        </div>
    </div>
</section>

<div class="skills-bar">
    <span>HTML</span>
    <span>CSS</span>
    <span>Bootstrap</span>
    <span>JavaScript</span>
    <span>MySQL</span>
    <span>PHP</span>
    <span>Laravel</span>
    <span>REST API</span>
</div>

<section id="about" class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5">
                <div class="service-item"><i class="bi bi-code-slash"></i> Website Development</div>
                <div class="service-item"><i class="bi bi-phone"></i> Responsive Design</div>
                <div class="service-item"><i class="bi bi-database"></i> REST API Development</div>
            </div>

            <div class="col-lg-7">
                <h2 class="section-title">About me</h2>
                <p class="about-text">
                    I am MAHI, a Software Developer. I build modern, responsive and user-friendly websites using HTML, CSS, Bootstrap, JavaScript, PHP, Laravel, MySQL and REST API.
                </p>

                <div class="row mt-4">
                    <div class="col-4 stat"><h3>3<span>+</span></h3><p>Projects</p></div>
                    <div class="col-4 stat"><h3>8<span>+</span></h3><p>Skills</p></div>
                    <div class="col-4 stat"><h3>100<span>%</span></h3><p>Responsive</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="projects" class="section-padding">
    <div class="container">
        <h2 class="section-title text-center">Projects</h2>

        <div class="row g-4 mt-4">
            <div class="col-lg-4">
                <div class="project-card">
                    <h4>E-commerce Application</h4>
                    <p>Online product selling application with product list, cart and user-friendly design.</p>
                    <div class="tags"><span>Laravel</span><span>PHP</span><span>MySQL</span></div>
                    <a href="https://github.com/YourMahi" target="_blank" class="btn main-btn btn-sm">View Github</a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="project-card">
                    <h4>CRM Project</h4>
                    <p>Customer relationship management system for managing clients and business data.</p>
                    <div class="tags"><span>PHP</span><span>Laravel</span><span>REST API</span></div>
                    <a href="https://github.com/YourMahi" target="_blank" class="btn main-btn btn-sm">View Github</a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="project-card">
                    <h4>Fashion Shop Website</h4>
                    <p>Modern responsive fashion shop website for showcasing products and categories.</p>
                    <div class="tags"><span>HTML</span><span>CSS</span><span>Bootstrap</span></div>
                    <a href="https://github.com/YourMahi" target="_blank" class="btn main-btn btn-sm">View Github</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="section-padding contact-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <p class="line-title">Contacts</p>
                <h2 class="big-text">Have a project?<br>Let’s talk!</h2>

                <p><i class="bi bi-telephone"></i> 01729919860</p>
                <p><i class="bi bi-envelope"></i> aualfans112@gmail.com</p>
            </div>

            <div class="col-lg-7">
                <form action="mailto:aualfans112@gmail.com" method="post" enctype="text/plain">
                    <input type="text" name="name" placeholder="Name" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <textarea name="message" placeholder="Message" required></textarea>
                    <button class="btn main-btn" type="submit">Submit</button>
                </form>
            </div>
        </div>
    </div>
</section>

<footer>
    <h5>MAHI</h5>
    <p>Designed with love. All rights reserved for MAHI.</p>
    <div>
        <a href="mailto:aualfans112@gmail.com"><i class="bi bi-envelope-fill"></i></a>
        <a href="https://github.com/YourMahi" target="_blank"><i class="bi bi-github"></i></a>
        <a href="https://www.linkedin.com/in/aual-mahi-321756295/" target="_blank"><i class="bi bi-linkedin"></i></a>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
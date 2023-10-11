<?php

session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Konstantin Jovikj</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./assets/css/custom.css" />
    <link rel="stylesheet" href="./assets/css/cards.css" />
    <link rel="stylesheet" href="./assets/css/title.css" />
    <link rel="stylesheet" href="./assets/css/menu.css">
</head>

<body class="text-light">

    <?php
    if (isset($_SESSION['message'])) {
    ?>
        <div class="container alert-panel" style="z-index: 9000;">
            <div class="row">
                <div class="col">
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <h4><?php echo($_SESSION['message']) ?></h4>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                </div>
            </div>
        </div>
    <?php unset($_SESSION['message']);
    } ?>

    <nav class="navbar navbar-expand-md position-relative z-100">
        <div class="container-fluid">
            <a class="navbar-brand fst-italic fw-bold fs-2 ps-5" href="index.html"><span class="text-light">Konstantin</span>
                <span class="text-light-blue">Jovikj</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav justify-content-center" style="width: 100%">
                    <a class="nav-link active mx-4 text-light" aria-current="page" id="homeLink" href="#home">Home</a>
                    <a class="nav-link mx-4 text-light" id="resumeLink" href="#resume">Resume</a>
                    <a class="nav-link mx-4 text-light" id="contactLink" href="#contact">Contact</a>
                </div>
            </div>
        </div>
    </nav>


    <div class="container-fluid vh-100 bg-custom position-absolute top-0 start-0" id="#home">
        <div class="row h-100 align-items-center">
            <div class="col-12 col-md-7 d-flex flex-column justify-content-center pt-160" id="title">
                <div class="display-3 fw-bold">Konstantin Jovikj</div>
                <div>
                    <h3 class="fw-light fst-italic text-light-blue">
                        Full-Stack Web Developer &
                    </h3>

                    <h3 class="fw-light fst-italic text-light-blue">
                        Graphic Designer
                    </h3>
                </div>
            </div>
            <div class="col-12 col-md-5 d-flex justify-content-center" id="right_container">
                <div class="bg-custom" id="image-frame">
                    <div id="img-background">
                        <div id="avatar-container">
                            <img src="./assets/img/avatar-1.png" class="" alt="" id="avatar" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid cv" id="resume">
        <div class="row title_background">
            <h2 class="p-4 text-center lightning_text">RESUME</h2>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="mb-3 mt-4 text-dark">
                        <div class="card-body bg-opacity-50 bg-light p-4 rounded border border-primary shadow mx-3 mx-sm-2">
                            <h5 class="card-title mb-4 fw-bold border-bottom pb-3 border-primary">
                                Full-Stack Web Development
                            </h5>
                            <p class="card-text text-dark">
                                I am an enthusiastic and dedicated full
                                stack web developer with a passion for
                                creating and designing innovative web
                                applications.
                            </p>
                            <p class="card-text">
                                I have gained a comprehensive understanding
                                of the latest technologies and frameworks
                                utilized in the web development industry.
                            </p>

                            <p class="card-text">
                                As a quick learner, I take pleasure in
                                staying current with the latest advancements
                                in the field. I am actively seeking a
                                full-time position as a web developer, where
                                I can contribute my skills and continue to
                                grow professionally.
                            </p>
                            <p class="card-text mb-4">
                                I work with following web technologies:
                            </p>
                            <!-- <a href="#" class="btn btn-primary">Button</a> -->
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">HTML</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">CSS</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">jQuery</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">JavaScript</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">LARAVEL</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">LiveWire</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">PHP</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">MySQL</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">SQLite</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">Git</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">Bootstrap</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">Tailwind</span>
                        </div>
                    </div>

                    <!-- BRAINSTER LIBRARY -->

                    <div class="cards">
                        <div class="card mb-3 card-hover radius mx-3 mx-sm-2 border-0">
                            <div class="inner overflow-hidden radius-top">
                                <img src="./assets/img/project-2.jpg" class="card-img-top" alt="coding" />
                            </div>
                            <div class="card-body">
                                <div class="bg-warning py-1 px-2 rounded">
                                    PHP, HTML, CSS, MySQL, Bootstrap, jQuery
                                </div>
                                <h4 class="mt-3">Brainster Library</h4>
                                <p class="">
                                    Library menagement system with Admin
                                    Panel
                                </p>
                                <a class="btn btn-dark float-right px-4 py-1" href="http://konstantin-jovikj.great-site.net/" target="_blank">Visit Page</a>
                            </div>
                        </div>
                    </div>

                    <!-- HACKATHON -->

                    <div class="cards coding-cards">
                        <div class="card mb-3 card-hover radius mx-3 mx-sm-2 border-0">
                            <div class="inner overflow-hidden radius-top">
                                <img src="./assets/img/Hackathon-Thumbnail.jpg" class="card-img-top" alt="coding" />
                            </div>
                            <div class="card-body">
                                <div class="bg-warning py-1 px-2 rounded">
                                    Laravel, NextJS, MySQL, API
                                </div>
                                <h4 class="mt-3">
                                    Hackathon winning solution
                                </h4>
                                <p class="">
                                    Hackathon winning team solution.My
                                    contribution was in Backend
                                    part.Complete and functional event
                                    menagement system with authomatic group
                                    creation logic
                                </p>
                                <a class="btn btn-dark float-right px-4 py-1" href="https://teamcraft.brainster.co/" target="_blank">Visit Page</a>
                            </div>
                        </div>
                    </div>

                    <!-- BRAINSTER LABS -->

                    <div class="cards coding-cards">
                        <div class="card mb-3 card-hover radius mx-3 mx-sm-2 border-0">
                            <div class="inner overflow-hidden radius-top">
                                <img src="./assets/img/labs_thumbnail.jpg" class="card-img-top" alt="coding" />
                            </div>
                            <div class="card-body">
                                <div class="bg-warning py-1 px-2 rounded">
                                    PHP, HTML, CSS, MySQL, Bootstrap,
                                    JavaScript
                                </div>
                                <h4 class="mt-3">Brainster Labs</h4>
                                <p class="">
                                    FIrst Project on the Brainster
                                    Full-Stack Academy.Registering customers
                                    that want to find an employees among
                                    Brainster Students
                                </p>
                                <a class="btn btn-dark float-right px-4 py-1" href="https://konstantinproject1.000webhostapp.com/index.php" target="_blank">Visit Page</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 pb-4">
                    <div class="mb-3 mt-4 text-dark">
                        <div class="card-body bg-opacity-50 bg-light p-4 rounded border border-primary shadow mx-3 mx-sm-2">
                            <h5 class="card-title mb-4 fw-bold border-bottom pb-3 border-primary">
                                Graphic Design
                            </h5>
                            <p class="card-text text-dark">
                                I am a senior graphic designer with a deep
                                passion for 3D modeling and rendering, and I
                                bring two decades of professional experience
                                to the table.
                            </p>
                            <p class="card-text">
                                Throughout my career, I have honed my skills
                                in graphic design, specializing in the
                                captivating world of 3D modeling and
                                rendering. My extensive expertise allows me
                                to craft visually stunning and immersive
                                experiences.
                            </p>

                            <p class="card-text">
                                I'm constantly driven to stay updated with
                                the latest trends and advancements in
                                graphic design and 3D modeling.
                            </p>
                            <p class="card-text mb-4">
                                My skill set encompasses a wide array of
                                graphic design and 3D modeling tools,
                                enabling me to bring imaginative concepts to
                                life with precision and flair.
                            </p>
                            <!-- <a href="#" class="btn btn-primary">Button</a> -->
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">Illustrator</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">Photoshop</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">3DsMax</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">Maya</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">SolidWorks</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">AutoCad</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">Corona Renderer</span>
                            <span class="badge rounded-pill text-bg-dark py-2 px-3 bg-opacity-100 mb-3">KeyShot</span>
                        </div>
                    </div>

                    <div class="cards coding-cards">
                        <div class="card mb-3 card-hover radius mx-3 mx-sm-2 border-0">
                            <div class="inner overflow-hidden radius-top">
                                <img src="./assets/img/behance_thumbnail.jpg" class="card-img-top" alt="coding" />
                            </div>
                            <div class="card-body">
                                <div class="bg-warning py-1 px-2 rounded">
                                    Illustrator, Photoshop, 3DsMax, Maya,
                                    SolidWorks, AutoCad, Corona Renderer,
                                    KeyShot
                                </div>
                                <h4 class="mt-3">
                                    Online Behance Portfolio
                                </h4>
                                <p class="">
                                    Online Behance Portfolio with some of my
                                    works
                                </p>
                                <a class="btn btn-dark float-right px-4 py-1" href="https://www.behance.net/jovikj" target="_blank">Visit Page</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row title_background" id="contact">
            <div class="col-12">
                <h3 class="py-4 lightning_text">Contact</h3>
            </div>
            <div class="col-12 col-lg-6 ps-3 ps-md-5">
                <div class="border-custom  rounded p-5 mb-5 h-369 d-flex flex-column align-items-center justify-content-center">
                    <p>
                        <i class="fa-solid fa-map-location-dot fa-lg me-3" style="color: #00ccff"></i><span>Mara Ugrinovska 8 - 1230 - Gostivar,
                            Macedonia</span>
                    </p>
                    <p>
                        <i class="fa-solid fa-mobile-screen-button fa-shake fa-lg me-3" style="color: #00ccff"></i><span>+389 72 719 924</span>
                    </p>
                    <p><i class="fa-solid fa-at fa-spin fa-lg me-3" style="color: #00ccff;"></i><span>jovichmk@gmail.com</span></p>
                </div>
            </div>
            <!-- FORM -->
            <div class="col-12 col-lg-6 ">
                <div class="border-custom  rounded p-5 mb-5">
                    <div class="mb-3">
                        <form action="./backend/semdEmail.php" method="POST">
                            <input type="hidden" name="honeypot">
                            <label for="email" class="form-label">Your Email: </label>
                            <input type="email" class="form-control form-control-sm" id="email" placeholder="name@example.com" name="email">
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control form-control-sm" id="message" rows="3" name="message"></textarea>
                    </div>
                    <div class="mt-4 mb-2 ">
                        <button class="btn btn-outline-light btn-block">Submit</button>
                    </div>
                    </form>
                </div>
            </div>
            <div class="row">
                <div class="col-12 ps-5 d-flex pt-lg-5 pt-2 mb-5 justify-content-center">
                    <a class="me-4 text-decoration-none social-icon" href="https://www.linkedin.com/in/konstantin-jovikj/" target="_blank">
                        <div class="border-icon p-4 d-flex justify-content-center align-items-center">
                            <i class="fab fa-linkedin fa-2xl" style="color: #00ccff;"></i>
                        </div>
                        <div class="tooltip">LinkedIn</div>
                    </a>

                    <a class="me-4 text-decoration-none social-icon" href="https://www.behance.net/jovikj" target="_blank">
                        <div class="border-icon p-4 d-flex justify-content-center align-items-center">
                            <i class="fa-brands fa-square-behance fa-2xl" style="color: #00ccff;"></i>
                        </div>
                        <div class="tooltip">Behance</div>
                    </a>

                    <a class="me-4 text-decoration-none social-icon" href="https://github.com/konstantin-jovikj" target="_blank">
                        <div class="border-icon p-4 d-flex justify-content-center align-items-center">
                            <i class="fa-brands fa-square-github fa-2xl" style="color: #00ccff;"></i>
                        </div>
                        <div class="tooltip">GitHub</div>
                    </a>

                    <a class="me-4 text-decoration-none social-icon" href="https://gitlab.com/konstantin-jovikj" target="_blank">
                        <div class="border-icon p-4 d-flex justify-content-center align-items-center">
                            <i class="fa-brands fa-square-gitlab fa-2xl" style="color: #00ccff;"></i>
                        </div>
                        <div class="tooltip">GitLab</div>

                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="./assets/js/js.js"></script>
</body>

</html>
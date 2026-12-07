<?php

require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn the basics of building websites using HTML and CSS.",
        "image" => "https://tse2.mm.bing.net/th/id/OIP.iCox_XdylgscEr8jWWTkegHaEU?r=0&rs=1&pid=ImgDetMain&o=7&rm=3",
        "alt" => "Web development course",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Programming",
        "description" => "Develop programming skills and understand coding fundamentals.",
        "image" => "https://wallpaperaccess.com/full/314785.jpg",
        "alt" => "Programming course",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "Computer Technology",
        "description" => "Explore technology and learn about computer systems.",
        "image" => "https://static.vecteezy.com/system/resources/thumbnails/022/651/083/small_2x/digital-data-and-network-connection-on-laptop-screen-generative-ai-photo.jpg",
        "alt" => "Computer technology",
        "category" => [
            "Level" => "Advanced",
            "Length" => "8 weeks"
        ]
    ]

];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="styles.css">
    <title>Web Development Learning Resource</title>
</head>

<body>

      <header>
        <h1>Amisha Shrestha - Web Development Learning Resource</h1>

        <nav>
            <ul id="nav-list">
                <?php $navItems = ["HOME", "COURSES", "WORK", "RESOURCES", "MEDIA", "ABOUT"];

                foreach($navItems as $navItem):
                ?>

                <li><a href="#<?= strtolower($navItem)?>"><?=$navItem?></a></li>
                
                <?php endforeach ;?>
            </ul>
        </nav>
    </header>

    <div class="layout">

        <main>

            <section class="hero" id="home">

                <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085"
                     alt="Computer setup for web development">

                <div class="hero-content">

                    <p>FULL STACK / KATHMANDU</p>

                    <h1>Learning Web Development</h1>

                    <p>
                        Practising HTML, CSS, Flexbox and Grid
                        in my Week 1 workshop.
                    </p>

                    <a href="#work">VIEW MY WORK</a>

                </div>

            </section>


            <!-- FEATURED COURSES -->
            <section id="courses">

                <h2>FEATURED COURSES</h2>

                <div class="course-cards">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course-card">

                            <img src="<?= $course['image'] ?>"
                                alt="<?= $course['alt'] ?>">

                            <h3><?= $course['title'] ?></h3>

                            <p><?= $course['description'] ?></p>

                            <a href="#work">Explore Course</a>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

            <!-- BEGINNER COURSES -->
            <section>
                <h2>BEGINNER COURSES</h2>

                <div class="course-cards">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">
                            <img src="<?= $course['image'] ?>" alt="<?= $course['alt'] ?>">

                            <h3><?= $course['title'] ?></h3>

                            <p><?= $course['description'] ?></p>

                            <p>Duration: <?= formatDuration((int) $course['category']['Length']) ?></p>
                        </article>

                    <?php endforeach; ?>

                </div>
            </section>

            <!-- COURSE AT A GLANCE -->
            <section>
                <h2>COURSE AT A GLANCE</h2>

                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>

                <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
            </section>


            <!-- SELECTED WORK -->
            <section id="work">

                <h2>SELECTED WORK</h2>

                <p>
                    Explore the topics I am learning in my Full Stack
                    Web Development workshop.
                </p>

                <div class="cards">

                    <article>
                        <img src="https://tse2.mm.bing.net/th/id/OIP.l-eopI4sM9e781tooDPheAHaEK?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                             alt="HTML web development">

                        <h3>HTML</h3>

                        <p>
                            Learning webpage structure and semantic elements.
                        </p>
                    </article>

                    <article>
                        <img src="https://as2.ftcdn.net/jpg/08/76/49/95/1000_F_876499535_N76ifizZPWaIpJQrWdNf4TYAMT97hnvC.jpg"
                             alt="CSS styling">

                        <h3>CSS</h3>

                        <p>
                            Practising colours, spacing and styling.
                        </p>
                    </article>

                    <article>
                        <img src="https://cdn.prod.website-files.com/64949e4863d96e26a1da8386/65e284bf72b09b58174f7430_Flexbox%20layouts%20in%20Webflow%201.jpg"
                             alt="Flexbox layout">

                        <h3>Flexbox</h3>

                        <p>Arranging and aligning website content.</p>
                    </article>

                    <article>
                        <img src="https://www.pixelstalk.net/wp-content/uploads/images6/Free-download-Aesthetic-Grid-Wallpaper-HD.png"
                             alt="CSS Grid layout">

                        <h3>CSS Grid</h3>

                        <p>
                            Creating layouts using rows and columns.
                        </p>
                    </article>

                </div>

            </section>

            <section id="resources">

                <h2>LEARNING RESOURCES</h2>

                <div class="resource-cards">

                    <article class="resource-card">
                        <h3>W3Schools</h3>

                        <p>
                            Learn HTML, CSS and other web development
                            technologies through examples.
                        </p>

                        <a href="https://www.w3schools.com/"
                           target="_blank">
                            Visit Website
                        </a>
                    </article>

                    <article class="resource-card">
                        <h3>MDN Web Docs</h3>

                        <p>
                            Explore documentation and guides for HTML,
                            CSS and JavaScript.
                        </p>

                        <a href="https://developer.mozilla.org/"
                           target="_blank">
                            Visit Website
                        </a>
                    </article>

                    <article class="resource-card">
                        <h3>HTML Tutorial</h3>

                        <p>
                            Learn how to structure webpages using
                            HTML elements and tags.
                        </p>

                        <a href="https://www.w3schools.com/html/"
                           target="_blank">
                            Learn HTML
                        </a>
                    </article>

                    <article class="resource-card">
                        <h3>CSS Tutorial</h3>

                        <p>
                            Learn how to style webpages using CSS,
                            colours, spacing and layouts.
                        </p>

                        <a href="https://www.w3schools.com/css/"
                           target="_blank">
                            Learn CSS
                        </a>
                    </article>

                    <article class="resource-card">
                        <h3>Flexbox Guide</h3>

                        <p>
                            Learn how to arrange and align elements
                            using CSS Flexbox.
                        </p>

                        <a href="https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_flexible_box_layout"
                           target="_blank">
                            Learn Flexbox
                        </a>
                    </article>

                    <article class="resource-card">
                        <h3>CSS Grid Guide</h3>

                        <p>
                            Learn how to create webpage layouts
                            using rows and columns.
                        </p>

                        <a href="https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_grid_layout"
                           target="_blank">
                            Learn CSS Grid
                        </a>
                    </article>

                </div>

            </section>

            <!-- MEDIA SECTION -->
            <section id="media">

                <h2>MEDIA</h2>

                <figure>
                    <img src="https://th.bing.com/th/id/R.568cafe4694570d504ae40dbb530effa?rik=D%2fydD4vyQQH17w&pid=ImgRaw&r=0"
                         alt="Web development learning">

                    <figcaption>Learning web development</figcaption>
                </figure>

                <div class="media-container">

                    <div class="video-lesson">
                        <h3>Video Lesson</h3>

                        <video controls>
                            <source src="vid.mp4" type="video/mp4">
                        </video>
                    </div>

                    <div class="audio-lesson">
                        <h3>Audio Lesson</h3>

                        <audio controls>
                            <source src="aud.mp3" type="audio/mpeg">
                        </audio>
                    </div>

                </div>

            </section>

        </main>

        <aside id="about">
            <h2>ABOUT</h2>

            <img src="https://img.magnific.com/premium-photo/elearning-concept-4k-wallpaper-hd-wallpaper_1262886-3583.jpg?w=740"
                 alt="Student learning web development">

            <p>I am a computing student at Herald College Kathmandu
                learning Full Stack Web Development.</p>

            <h3>MODULE</h3>

            <p>
                5CS045 Full Stack Web Development
            </p>

            <h3>TOOLS</h3>

            <p>
                Sublime Text and Web Browser
            </p>

            <h3>STUDY TIPS</h3>

            <ol>
                <li>By practicing coding regularly.</li>
                <li>By write code yourself.</li>
                <li>By testing your webpages.</li>
            </ol>

            <h3>USEFUL LINKS</h3>

            <ul>
                <li>
                    <a href="https://www.w3schools.com/"
                       target="_blank">
                        W3Schools
                    </a>
                </li>

                <li>
                    <a href="https://developer.mozilla.org/en-US/"
                       target="_blank">
                        MDN Web Docs
                    </a>
                </li>
            </ul>

        </aside>

    </div>

    <footer>
        <h3>Web Development Learning Resource</h3>
        <p>Learning HTML, CSS, Flexbox and Grid.</p>

        <p>Created for the Week 1 Full Stack Web Development Workshop.</p>

        <p>2026 Web Development Learning Resource</p>
    </footer>

</body>
</html>
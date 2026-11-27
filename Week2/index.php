<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Interstellar Learning - a student learning resource platform for astronomy and space science.">
  <title>Interstellar Learning | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

  <?php

    $modules = [
  [
    "title"       => "The Solar System",
    "description" => "Meet the Sun and its eight planets. Learn the difference between rocky planets, gas giants, and ice giants, and see how gravity keeps everything in orbit.",
    "level"       => "Beginner",
    "lessons"     => 5,
    "time"        => "2 hours",
    "image"       => "images/solar-system-orbits.svg",
    "alt"         => "Diagram of eight planets of different sizes orbiting a bright yellow Sun on oval paths"
  ],
  [
    "title"       => "Stars & Galaxies",
    "description" => "Follow a star from a collapsing gas cloud to its final stage, and learn how astronomers measure huge distances.",
    "level"       => "Intermediate",
    "lessons"     => 6,
    "time"        => "3 hours",
    "image"       => "images/star-life-cycle.svg",
    "alt"         => "Five glowing circles in a row showing a star as a nebula, protostar, main sequence star, red giant, and white dwarf"
  ],
  [
    "title"       => "Space Exploration",
    "description" => "Explore the history of spaceflight, how rockets reach orbit, and what missions are studying today.",
    "level"       => "Beginner",
    "lessons"     => 4,
    "time"        => "2 hours",
    "image"       => "images/rocket-launch.svg",
    "alt"         => "A white and red rocket with a bright flame rising above the ground into a starry night sky"
  ],
  [
    "title"       => "Stargazing Skills",
    "description" => "Learn to read a sky map, find constellations, and plan a night of observing with or without a telescope.",
    "level"       => "Beginner",
    "lessons"     => 3,
    "time"        => "1.5 hours",
    "image"       => "images/stargazing-telescope.svg",
    "alt"         => "A telescope on a grassy hill pointing up at a night sky with a bright star"
  ]
];




  ?>

  <!-- ===== HEADER / BRANDING ===== -->
  <header class="site-header" id="top">
    <div class="brand">
      <h1>Interstellar Learning</h1>
      <p class="tagline">Student Learning Resource Platform &bull; Explore the universe, one lesson at a time</p>
    </div>

    <!-- ===== NAVIGATION (Flexbox) ===== -->
    <nav class="main-nav" aria-label="Main navigation">
      <ul>
        <li><a href="#welcome">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#video-lesson">Video Lesson</a></li>
        <li><a href="#audio-lesson">Audio</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#study-tips">Study Tips</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <div class="layout">

    <!-- ===== MAIN CONTENT ===== -->
    <main>

      <!-- Welcome -->
      <section id="welcome" class="panel hero" aria-labelledby="welcome-heading">
        <figure class="hero-figure">
          <img src="images/hero-ringed-planet.svg" alt="A ringed orange planet and a small grey moon glowing above a dark horizon in a starry sky">
          <figcaption>Welcome aboard: every journey through the cosmos begins with a single question.</figcaption>
        </figure>
        <h2 id="welcome-heading">Welcome, Student Explorer</h2>
        <p>
          Interstellar Learning gives students one place to find clear lessons, videos, audio
          guides, and study resources about astronomy and space exploration. Browse the course
          modules, watch the featured video, listen to the audio lesson, and use the study
          resources to check your understanding.
        </p>
        <p>
          New to the topic? Start with <a href="#courses">Module 1: The Solar System</a>, then
          work through the modules in order.
        </p>
      </section>

      <!-- Courses (Grid card section) -->
      <section id="courses" class="panel" aria-labelledby="courses-heading">
        <h2 id="courses-heading">Course Modules</h2>
        <p>Four modules take you from the planets next door to the tools astronomers use today.</p>

        <div class="card-grid">
          <?php foreach ($modules as $module): ?>
            <article class="card">
              <figure>
                <img src="<?= htmlspecialchars($module["image"]) ?>" alt="<?= htmlspecialchars($module["alt"]) ?>">
              </figure>
              <div class="card-body">
                <h3><?= htmlspecialchars($module["title"]) ?></h3>
                <p class="meta"><?= htmlspecialchars($module["level"]) ?> &bull; <?= (int) $module["lessons"] ?> lessons &bull; <?= htmlspecialchars($module["time"]) ?></p>
                <p><?= htmlspecialchars($module["description"]) ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Video -->
      <section id="video-lesson" class="panel" aria-labelledby="video-heading">
        <h2 id="video-heading">Featured Video Lesson</h2>
        <article>
          <h3>A Tour of the Solar System</h3>
          <p class="meta">Video &bull; 8 seconds &bull; Module 1</p>
          <figure class="media-figure">
            <video controls preload="metadata" poster="images/video-poster.png" width="640" height="360">
              <source src="media/solar-system-tour.mp4" type="video/mp4">
              <source src="media/solar-system-tour.webm" type="video/webm">
              Your browser does not support the video element.
            </video>
            <figcaption>Planets orbiting the Sun at different speeds. Notice how the inner planets complete their orbits faster than the outer ones.</figcaption>
          </figure>
          <p><strong>Watch for:</strong> which planet moves fastest, and which moves slowest.</p>
        </article>
      </section>

      <!-- Audio -->
      <section id="audio-lesson" class="panel" aria-labelledby="audio-heading">
        <h2 id="audio-heading">Audio Study Companion</h2>
        <article>
          <h3>Ambient Space Soundscape</h3>
          <p class="meta">Audio &bull; 24 seconds</p>
          <figure class="media-figure">
            <audio controls preload="none">
              <source src="media/space-ambience.mp3" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
            <figcaption>A calm background track to help you focus while you read or take notes.</figcaption>
          </figure>
          <p>Play it quietly while you work through the module notes.</p>
        </article>
      </section>

      <!-- Resources -->
      <section id="resources" class="panel" aria-labelledby="resources-heading">
        <h2 id="resources-heading">Study Resources</h2>
        <p>Trusted places to keep learning outside the course.</p>

        <div class="resource-row">
          <article class="resource">
            <h3>NASA Science</h3>
            <p>Mission news, images, and explainers for every part of the solar system.</p>
            <a href="https://science.nasa.gov/" target="_blank" rel="noopener">Visit NASA Science</a>
          </article>
          <article class="resource">
            <h3>European Space Agency</h3>
            <p>Articles and education material about European space missions.</p>
            <a href="https://www.esa.int/" target="_blank" rel="noopener">Visit ESA</a>
          </article>
          <article class="resource">
            <h3>Stellarium Web</h3>
            <p>A free online planetarium for practicing the night sky from your browser.</p>
            <a href="https://stellarium-web.org/" target="_blank" rel="noopener">Open Stellarium</a>
          </article>
        </div>

        <h3>Key Terms to Review</h3>
        <ol>
          <li><strong>Orbit:</strong> the path an object takes around another because of gravity.</li>
          <li><strong>Light-year:</strong> the distance light travels in one year, about 9.46 trillion km.</li>
          <li><strong>Constellation:</strong> a named pattern of stars.</li>
          <li><strong>Exoplanet:</strong> a planet that orbits a star other than the Sun.</li>
        </ol>
      </section>

      <!-- Study tips -->
      <section id="study-tips" class="panel" aria-labelledby="tips-heading">
        <h2 id="tips-heading">Study Tips</h2>
        <article>
          <h3>Five Habits for Lasting Learning</h3>
          <ul>
            <li>Study a little every day instead of cramming.</li>
            <li>Explain each idea in your own words from memory.</li>
            <li>Review a topic again after a day, a week, and a month.</li>
            <li>Sketch diagrams, such as the order of the planets.</li>
            <li>Test yourself with the key terms before moving on.</li>
          </ul>
        </article>
      </section>

      <!-- Contact -->
      <section id="contact" class="panel" aria-labelledby="contact-heading">
        <h2 id="contact-heading">Request a Lesson</h2>
        <p>Is there a space topic you would like us to cover? Tell us.</p>
        <form action="#" method="post" class="contact-form">
          <p>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required>
          </p>
          <p>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
          </p>
          <p class="span-2">
            <label for="message">Topic idea</label>
            <textarea id="message" name="message" rows="4" required></textarea>
          </p>
          <p class="span-2"><button type="submit">Send request</button></p>
        </form>
      </section>

    </main>

    <!-- ===== SIDEBAR ===== -->
    <aside aria-label="Secondary information">

      <section class="side-box" aria-labelledby="announce-heading">
        <h2 id="announce-heading">Announcements</h2>
        <ul>
          <li><strong>Module 2 notes</strong> are now available.</li>
          <li><strong>Study group</strong> for Module 1 meets on Friday afternoon.</li>
          <li><strong>New video</strong> on how rockets reach orbit is coming soon.</li>
        </ul>
      </section>

      <section class="side-box" aria-labelledby="progress-heading">
        <h2 id="progress-heading">Your Progress</h2>
        <p><label for="p1">Module 1</label><progress id="p1" value="80" max="100">80%</progress></p>
        <p><label for="p2">Module 2</label><progress id="p2" value="40" max="100">40%</progress></p>
        <p><label for="p3">Module 3</label><progress id="p3" value="15" max="100">15%</progress></p>
      </section>

      <section class="side-box" aria-labelledby="facts-heading">
        <h2 id="facts-heading">Did You Know?</h2>
        <ul>
          <li>A day on Venus is longer than its year.</li>
          <li>Sunlight takes a little over 8 minutes to reach Earth.</li>
          <li>Saturn is less dense than water.</li>
        </ul>
      </section>

      <section class="side-box" aria-labelledby="quick-heading">
        <h2 id="quick-heading">Quick Links</h2>
        <ul>
          <li><a href="#courses">Course modules</a></li>
          <li><a href="#video-lesson">Featured video</a></li>
          <li><a href="#resources">Study resources</a></li>
          <li><a href="#top">Back to top</a></li>
        </ul>
      </section>

    </aside>
  </div>

  <!-- ===== FOOTER (Grid) ===== -->
  <footer class="site-footer">
    <section class="footer-about" aria-labelledby="footer-about-heading">
      <h2 id="footer-about-heading">Interstellar Learning</h2>
      <p>A student learning resource platform for astronomy and space science.</p>
    </section>
    <nav class="footer-nav" aria-label="Footer navigation">
      <h2>Explore</h2>
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#video-lesson">Video</a></li>
        <li><a href="#audio-lesson">Audio</a></li>
        <li><a href="#resources">Resources</a></li>
      </ul>
    </nav>
    <section class="footer-contact" aria-labelledby="footer-contact-heading">
      <h2 id="footer-contact-heading">Contact</h2>
      <address>
        <a href="mailto:hello@interstellar-learning.example">hello@interstellar-learning.example</a>
      </address>
    </section>
    <p class="copyright"><small>&copy; 2026 Interstellar Learning. All rights reserved.</small></p>
  </footer>

</body>
</html>

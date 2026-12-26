<?php
/**
 * Title: Home: Five zones.One floor.No coasting.
 * Slug: surgehall/home-hero
 * Categories: surgehall
 */
?>
<!-- wp:html -->
<section class="hero dark">
      <figure class="hero__photo">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero-ropes.jpg' ) ); ?>" alt="An athlete whipping heavy battle ropes in a concrete parking deck, shot in black and white">
      </figure>
      <span class="reg reg--tr" aria-hidden="true">+</span>
      <span class="reg reg--bl" aria-hidden="true">+</span>
      <div class="wrap">
        <div class="hero-grid">
          <div>
            <p class="kicker">Denver, RiNo. Est. 2017</p>
            <h1><span class="line">Five zones.</span><span class="line">One floor.</span><span class="line"><span class="slant">No coasting.</span></span></h1>
            <svg class="pulse" viewBox="0 0 640 64" preserveAspectRatio="none" aria-hidden="true"><path class="pulse__base" d="M0 40h120l10-14 10 14h40l12-36 14 58 12-34 8 12h90l10-14 10 14h40l12-36 14 58 12-34 8 12h212"/><path class="pulse__beat" d="M0 40h120l10-14 10 14h40l12-36 14 58 12-34 8 12h90l10-14 10 14h40l12-36 14 58 12-34 8 12h212" pathLength="1000"/></svg>
            <p class="lead">Surgehall is a heart-rate coded training club. Every class is built on five effort zones, every member wears a strap, and every coach can see exactly when you have more left in the tank.</p>
            <div class="btn-row">
              <a class="btn" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book a free class <span class="arr" aria-hidden="true">&rarr;</span></a>
              <a class="btn btn--ghost" href="#schedule">See the schedule</a>
            </div>
          </div>
          <aside class="next" aria-label="Next class">
            <div class="ring"><span>45<small>MIN</small></span></div>
            <div>
              <p class="kicker">Next up, Friday 5:30 PM</p>
              <h2>Ignite 45</h2>
              <p>With Coach Dani Reyes. Treadmill and floor intervals that live in zones 4 and 5.</p>
              <div class="meta"><span class="meter" data-peak="5" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span><span>4 of 24 spots left</span></div>
              <a class="btn btn--sm" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Grab a spot</a>
            </div>
          </aside>
        </div>
        <div class="hero-stats">
          <div><strong>28</strong><span>Classes every week</span></div>
          <div><strong>1,300+</strong><span>Members on the floor</span></div>
          <div><strong>4.9</strong><span>Average class rating</span></div>
        </div>
      </div>
    </section>
<!-- /wp:html -->

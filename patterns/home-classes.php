<?php
/**
 * Title: Home: Pick a class. Pick a zone.
 * Slug: surgehall/home-classes
 * Categories: surgehall
 */
?>
<!-- wp:html -->
<section class="section dark" id="classes" aria-labelledby="classes-title">
      <div class="wrap">
        <div class="section-head">
          <p class="kicker">Five formats</p>
          <h2 id="classes-title">Pick a class. <span class="slant">Pick a zone.</span></h2>
          <p class="lead muted">Each format has a peak zone, shown on the meter. Mix them however you like: most members land on three Ignite or Iron sessions and one Flow a week.</p>
        </div>
        <div class="classes">
          <article class="class-card z5">
            <figure class="class-card__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/class-ignite.jpg' ) ); ?>" alt="An athlete mid pull-up on a steel rig, shot from behind in black and white" loading="lazy"></figure>
            <div class="class-card__body">
              <h3>Ignite</h3>
              <div class="meta"><span>45 min</span><span>HIIT</span><span class="meter" data-peak="5" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span><span class="sr-only">Peaks in zone 5 of 5</span></div>
              <p>Treadmill sprints, sled pushes, and bodyweight rounds in timed blocks. The loudest room in the building, on purpose.</p>
            </div>
          </article>
          <article class="class-card z3">
            <figure class="class-card__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/class-iron.jpg' ) ); ?>" alt="An athlete gripping a loaded barbell before a deadlift on a rubber gym floor" loading="lazy"></figure>
            <div class="class-card__body">
              <h3>Iron</h3>
              <div class="meta"><span>50 min</span><span>Strength</span><span class="meter" data-peak="3" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span><span class="sr-only">Peaks in zone 3 of 5</span></div>
              <p>Coached barbell and dumbbell strength in three-week blocks. Every set is logged, so the weight goes up when you do.</p>
            </div>
          </article>
          <article class="class-card z4">
            <figure class="class-card__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/class-ride.jpg' ) ); ?>" alt="Exercise bikes, benches and dumbbell racks across a bright studio floor" loading="lazy"></figure>
            <div class="class-card__body">
              <h3>Ride</h3>
              <div class="meta"><span>45 min</span><span>Cycle</span><span class="meter" data-peak="4" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span><span class="sr-only">Peaks in zone 4 of 5</span></div>
              <p>Climbs and sprints to a loud playlist, with your zone on the screen and the room riding as one pack.</p>
            </div>
          </article>
          <article class="class-card z4">
            <div class="art-row" aria-hidden="true"><span>500M SPLIT</span><strong>1:52</strong></div>
            <div class="class-card__body">
              <h3>Row</h3>
              <div class="meta"><span>30 min</span><span>Erg</span><span class="meter" data-peak="4" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span><span class="sr-only">Peaks in zone 4 of 5</span></div>
              <p>Short, sharp rowing intervals. Brutal on the lungs, kind to the joints, and the fastest half hour on the schedule.</p>
            </div>
          </article>
          <article class="class-card z2">
            <figure class="class-card__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/class-flow.jpg' ) ); ?>" alt="A class holding a kneeling leg lift on mats in a sunlit brick studio" loading="lazy"></figure>
            <div class="class-card__body">
              <h3>Flow</h3>
              <div class="meta"><span>40 min</span><span>Mobility</span><span class="meter" data-peak="2" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span><span class="sr-only">Peaks in zone 2 of 5</span></div>
              <p>Mobility, core, and breath work to undo the week. It counts as training, not a day off.</p>
            </div>
          </article>
        </div>
      </div>
    </section>
<!-- /wp:html -->

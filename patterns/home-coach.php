<?php
/**
 * Title: Home: Coaching that reads the data.
 * Slug: surgehall/home-coach
 * Categories: surgehall
 */
?>
<!-- wp:html -->
<section class="band-heat" aria-labelledby="coach-title">
      <div class="wrap split">
        <div>
          <p class="kicker">Personal coaching</p>
          <h2 id="coach-title">Coaching that reads the data.</h2>
          <p class="lead">Athlete members get a coach who reviews your heart-rate history, sets your zones from a real test, and writes the next twelve weeks around it.</p>
          <ul class="ticks">
            <li>A 30-minute assessment and body composition scan to start</li>
            <li>Zones set from your own threshold test, not an age formula</li>
            <li>Two 1:1 sessions a month, plus weekly check-ins</li>
            <li>A fresh program every twelve weeks</li>
          </ul>
          <a class="btn btn--ink" href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">See the Athlete plan <span class="arr" aria-hidden="true">&rarr;</span></a>
        </div>
        <figure class="chart">
          <figcaption><span>Ignite 45, member 0412</span><span>Avg 158 bpm, 11 min in Z5</span></figcaption>
          <svg viewBox="0 0 560 260" role="img" aria-labelledby="chart-t chart-d">
            <title id="chart-t">Heart rate across one Ignite class</title>
            <desc id="chart-d">The line warms up through zones 1 and 2, then spikes into zone 5 six times during intervals before cooling back down to zone 1 by minute 45.</desc>
            <rect class="z5" x="40" y="20" width="510" height="40"/><rect class="z4" x="40" y="60" width="510" height="40"/><rect class="z3" x="40" y="100" width="510" height="40"/><rect class="z2" x="40" y="140" width="510" height="40"/><rect class="z1" x="40" y="180" width="510" height="40"/>
            <text x="6" y="44">Z5</text><text x="6" y="84">Z4</text><text x="6" y="124">Z3</text><text x="6" y="164">Z2</text><text x="6" y="204">Z1</text>
            <text x="40" y="246">0</text><text x="200" y="246">15</text><text x="370" y="246">30</text><text x="520" y="246">45 min</text>
            <polyline points="40,210 80,196 110,172 140,150 160,92 175,46 190,110 205,52 220,116 235,40 250,106 280,122 300,70 315,36 330,100 345,30 360,96 390,112 410,62 425,28 440,92 470,140 500,176 550,206"/>
            <circle cx="425" cy="28" r="6"/>
          </svg>
        </figure>
      </div>
    </section>
<!-- /wp:html -->

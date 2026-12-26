<?php
/**
 * Title: Header
 * Slug: surgehall/header
 * Categories: surgehall
 * Block Types: core/template-part/header
 * Inserter: no
 */
?>
<!-- wp:html -->
<a class="skip-link" href="#main">Skip to content</a>

  <header class="site-header">
    <div class="wrap header-inner">
      <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Surgehall Athletic Club home">
        <svg viewBox="0 0 52 34" aria-hidden="true"><path class="logo-plate" d="M9 0h43l-9 34H0z"/><path class="logo-beat" d="M5 19h11l4-9 5 16 5-12 3 5h12"/></svg>
        <span>Surgehall</span>
      </a>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Open menu"><span></span></button>
      <nav class="site-nav" id="site-nav" aria-label="Main">
        <ul>
          <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"{theme:current:/}>Home</a></li>
          <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#schedule">Schedule</a></li>
          <li><a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>"{theme:current:/pricing/}>Pricing</a></li>
          <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"{theme:current:/about/}>About</a></li>
          <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"{theme:current:/blog/}>Blog</a></li>
          <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"{theme:current:/contact/}>Contact</a></li>
        </ul>
      </nav>
      <div class="header-actions">
        <a class="btn btn--sm" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Free class</a>
      </div>
    </div>
  </header>
<!-- /wp:html -->

<?php
/**
 * Title: A Zone Report post: Surgehall Athletic Club: blog-post-post
 * Slug: surgehall/blog-post-post
 * Categories: surgehall
 */
?>
<!-- wp:group {"tagName":"article","className":"post"} -->
<article class="wp-block-group post"><!-- wp:html -->
<header class="page-hero post-head dark">
        <span class="reg reg--tr" aria-hidden="true">+</span>
        <div class="wrap">
          <p class="kicker">The Zone Report</p>
          <h1>{theme:post:title}</h1>
          <p class="post-meta"><span>From the Surgehall coaches</span><span>{theme:post:date}</span></p>
        </div>
      </header>
<!-- /wp:html -->

<!-- wp:group {"className":"zonebar"} -->
<div class="wp-block-group zonebar"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"wrap post-wrap"} -->
<div class="wp-block-group wrap post-wrap"><!-- wp:html -->
<figure class="post-lead">
          <img src="{theme:post:cover}" alt="{theme:post:alt}" width="800" height="500">
        </figure>
<!-- /wp:html -->

<!-- wp:post-content {"className":"post-body"} /-->

<!-- wp:html -->
<a class="post-back" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><span class="arr" aria-hidden="true">&larr;</span> Back to The Zone Report</a>
<!-- /wp:html --></div>
<!-- /wp:group --></article>
<!-- /wp:group -->

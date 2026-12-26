<?php
/**
 * Title: The Zone Report: training notes from Surgehall Athletic Club: blog-section
 * Slug: surgehall/blog-section
 * Categories: surgehall
 */
?>
<!-- wp:group {"tagName":"section","className":"section","ariaLabel":"Latest posts"} -->
<section class="wp-block-group section" aria-label="Latest posts"><!-- wp:query {"queryId":1,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"wrap"} -->
<div class="wp-block-query wrap"><!-- wp:post-template {"className":"posts"} -->
<!-- wp:html -->
<article class="post-card">
              <a class="post-card__media" href="{theme:post:url}" tabindex="-1"><img src="{theme:post:cover}" alt="{theme:post:alt}" width="800" height="500" loading="lazy"></a>
              <div class="post-card__body">
                <div class="meta"><span>Zone Report</span><span>{theme:post:date}</span></div>
                <h2><a href="{theme:post:url}">{theme:post:title}</a></h2>
                <p>{theme:post:description}</p>
                <p class="post-card__by">From the Surgehall coaches</p>
              </div>
            </article>
<!-- /wp:html -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"className":"pagination"} -->
<!-- wp:query-pagination-previous {"label":"\u0026larr; Newer","className":"pagination__step"} /-->

<!-- wp:query-pagination-next {"label":"Older \u0026rarr;","className":"pagination__step"} /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->

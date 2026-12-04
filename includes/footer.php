<?php
/**
 * =============================================================================
 * footer.php - shared footer for all pages of the Wiktionary clone
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 25 November 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 * =============================================================================
 */

/* "Mobile view" flips the reader to the mobile skin of the page they are on, so
   its address is built from that page's own title: a page sets $livePageTitle
   before including this file, and the FAQ title is the fallback for a page that
   does not name one. */
$livePageTitle = $livePageTitle ?? 'Help:FAQ';
$mobileViewHref = 'https://en.wiktionary.org/w/index.php?title='
    . rawurlencode(str_replace(' ', '_', $livePageTitle))
    . '&mobileaction=toggle_view_mobile';

/* -----------------------------------------------------------------------------
 * Legal links - the nine entries of the reference site's footer-places, in the
 * same order and with the same wording, each pointing at the real Wikimedia
 * page it stands for.
 * -------------------------------------------------------------------------- */
$footerLegalLinks = [
    ['label' => 'Privacy policy',
     'href'  => 'https://foundation.wikimedia.org/wiki/Policy:Privacy_policy'],
    ['label' => 'About Wiktionary',
     'href'  => 'https://en.wiktionary.org/wiki/Wiktionary:About'],
    ['label' => 'Disclaimers',
     'href'  => 'https://en.wiktionary.org/wiki/Wiktionary:General_disclaimer'],
    ['label' => 'Legal & safety contacts',
     'href'  => 'https://foundation.wikimedia.org/wiki/'
              . 'Legal:Wikimedia_Foundation_Legal_and_Safety_Contact_Information'],
    ['label' => 'Code of Conduct',
     'href'  => 'https://foundation.wikimedia.org/wiki/Policy:Universal_Code_of_Conduct'],
    ['label' => 'Developers',
     'href'  => 'https://developer.wikimedia.org'],
    ['label' => 'Statistics',
     'href'  => 'https://stats.wikimedia.org/#/en.wiktionary.org'],
    ['label' => 'Cookie statement',
     'href'  => 'https://foundation.wikimedia.org/wiki/Policy:Cookie_statement'],
    ['label' => 'Mobile view',
     'href'  => $mobileViewHref],
];
?>

<!-- Close the content wrapper the page opened in header.php before printing
     the band: a <footer> is not part of the page content, it sits after </main>. -->
</main>
<!-- ============================= /PAGE BODY ============================= -->

<!-- ============================== SITE FOOTER ============================== -->
<footer class="wk-footer">

  <div class="wk-shell">

    <!-- ---- 1. footer-info: last-edit line + licence sentence ----
         The date is a fixed value, so the band reads the same on every page, on
         any day the demo is opened. -->
    <?php if (empty($authFooter)): ?>
    <ul class="wk-footer__info list-unstyled">

      <li class="wk-footer__lastedit">
        This page was last edited on 23 September 2026, at 21:43.
      </li>

      <li class="wk-footer__license">
        Definitions and other text are available under the
        <!-- The three names link to the real licence and policy pages; they
             open in a new tab so the demo page is not lost. -->
        <a href="https://creativecommons.org/licenses/by-sa/4.0/"
           target="_blank" rel="noopener noreferrer">
          Creative Commons Attribution-ShareAlike License</a>;
        additional terms may apply. By using this site, you agree to the
        <a href="https://foundation.wikimedia.org/wiki/Policy:Terms_of_Use"
           target="_blank" rel="noopener noreferrer">Terms of Use</a>
        and
        <a href="https://foundation.wikimedia.org/wiki/Policy:Privacy_policy"
           target="_blank" rel="noopener noreferrer">Privacy Policy</a>.
      </li>

    </ul>
    <?php endif; ?>

    <!-- ---- 2. footer-places: legal links on the left; 3. footer-icons:
         the two badges on the right ----
         Each group sits in a <nav> with an aria-label: both groups are
         navigation (one to the Wikimedia policy pages, one to the two project
         badges), and a screen reader then announces them as such instead of as
         two bare lists. -->
    <div class="wk-footer__bottom">

      <nav class="wk-footer__places" aria-label="Legal and site links">
        <ul class="wk-footer__links list-unstyled">
          <?php foreach ($footerLegalLinks as $link) { ?>
            <li>
              <!-- Every item has a real href; both values go through wk_escape(). -->
              <a href="<?php echo wk_escape($link['href']); ?>"
                 target="_blank" rel="noopener noreferrer">
                <?php echo wk_escape($link['label']); ?>
              </a>
            </li>
          <?php } ?>
        </ul>
      </nav>

      <!-- The two grey buttons of the reference footer.
           Images live in img/ and load with a relative path; width and height
           are fixed so the layout does not jump while the SVGs load.
           The list is inside its own <nav> for the same reason as the legal
           links: these two badges are navigation too. -->
      <nav class="wk-footer__icons" aria-label="Wikimedia projects">
        <ul class="wk-footer__icons-list list-unstyled">
          <li>
            <a href="https://www.wikimedia.org/" target="_blank" rel="noopener noreferrer">
              <img src="img/wikimedia-button.svg" alt="Wikimedia Foundation"
                   width="88" height="28" loading="lazy">
            </a>
          </li>
          <li>
            <a href="https://www.mediawiki.org/wiki/MediaWiki"
               target="_blank" rel="noopener noreferrer">
              <img src="img/poweredby_mediawiki.svg" alt="Powered by MediaWiki"
                   width="89" height="31" loading="lazy">
            </a>
          </li>
        </ul>
      </nav>

    </div>

  </div>

</footer>
<!-- ============================ /SITE FOOTER ============================= -->

<!-- Close the document. -->
</body>
</html>

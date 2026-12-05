<?php
/**
 * =============================================================================
 * navigation-bar.php - the site-wide navigation bar every page prints
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 1 December 2026
 * Assignment    : Final Project Part I - Wiktionary Navigation Bar
 *
 * Fitted into includes/header.php on 4 December 2026, so the bar prints above
 * <main> on every page. Links point at this site's own pages where they exist
 * and at the reference wiki where they do not.
 * =============================================================================
 */

/* This version has no log in page of its own, so the last two links open the
   reference site's own forms, as the other outbound links here do. */
?>

<!-- Standard navigation: Login-page navigation with Search Bar and Preferences -->
<nav class="navbar wiki-navbar" aria-label="Main navigation">
  <div class="container-fluid">
    <div class="nav-bar-left hstack gap-2">
      <!-- The panel is not a Bootstrap component (Bootstrap has no "menu" toggle),
           so js/navigation.js opens and closes it. -->
      <div class="nav-minisidebar">
        <button
          class="nav-link"
          type="button"
          data-wk-nav-toggle
          aria-expanded="false"
          aria-controls="wk-nav-menu"
          aria-label="Main menu"
        >
          <!-- Logo of Minibar -->
          <img src="img/menu-burger.svg" alt="" width="24" height="24" />
        </button>

        <!-- Minibar Content: this site's pages first, the rest on the reference wiki -->
        <div class="menu" id="wk-nav-menu">
          <a class="menu-item" href="items.php">Main page</a>
          <a class="menu-item" href="https://en.wiktionary.org/wiki/Wiktionary:Community_portal">Community portal</a>
          <a class="menu-item" href="https://en.wiktionary.org/wiki/Wiktionary:Requested_entries">Requested entries</a>
          <a class="menu-item" href="https://en.wiktionary.org/wiki/Special:RecentChanges">Recent changes</a>
          <a class="menu-item" href="https://en.wiktionary.org/wiki/Special:Random">Random entry</a>
          <a class="menu-item" href="faq.php">Help</a>
          <a class="menu-item" href="https://en.wiktionary.org/wiki/Wiktionary:Glossary">Glossary</a>
          <a class="menu-item" href="https://en.wiktionary.org/wiki/Wiktionary:Contact_us">Contact us</a>
          <a class="menu-item" href="https://en.wiktionary.org/wiki/Special:SpecialPages">Special pages</a>
        </div>
      </div>

      <!-- Logo links to the list of entries, which is this site's main page -->
      <a class="navbar-brand nav-logo" href="items.php">
        <img class="nav-logo-icon" src="img/nav_enwiktionaryIcon.svg" alt="" />
        <span class="nav-logo-words">
          <img class="nav-logo-wordmark" src="img/nav_wiktionary-wordmark-en.svg" alt="Wiktionary" />
          <img class="nav-logo-tagline" src="img/nav_Thefreedictionary.svg" alt="The free dictionary" />
        </span>
      </a>
    </div>

    <!-- Bootstrap search form from the lesson notes -->
    <div class="nav-search">
      <form class="hstack" role="search" action="https://en.wiktionary.org/wiki/Special:Search" method="get">
        <div class="nav-search-field">
          <span class="nav-search-icon" aria-hidden="true"></span>
          <input
            class="form-control"
            type="search"
            name="search"
            placeholder="Search Wiktionary"
            aria-label="Search Wiktionary"
          />
        </div>
        <button class="btn-solid theme-secondary nav-search-button" type="submit">Search</button>
      </form>
    </div>

    <!-- Right-Navigation: the same four links as the reference bar. -->
    <div class="nav-bar-right hstack gap-2">
      <a href="https://donate.wikimedia.org/">Donations</a>
      <a href="https://en.wiktionary.org/wiki/Special:Preferences">Preferences</a>
      <a href="https://en.wiktionary.org/w/index.php?title=Special:CreateAccount">Create account</a>
      <a href="https://en.wiktionary.org/w/index.php?title=Special:UserLogin">Log in</a>
    </div>
  </div>
</nav>
<!-- End of navigation -->

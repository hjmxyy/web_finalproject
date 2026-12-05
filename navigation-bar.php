<?php
/*
Group 4
Members: SHI Hau Yan, HUI Ka Tung, HUANG Kin Ming
Date: 30 November 2026
Assignment: Final Project Part I - Wiktionary Navigation Bar
*/
?>

<!-- Standard navigation: Login-page navigation with Search and Preferences -->
<nav class="navbar wiki-navbar" aria-label="Main navigation">
  <div class="container-fluid">
    <div class="nav-bar-left hstack gap-2">
      <!-- Bootstrap Menu component opens Sidebar Menu -->
      <div class="nav-minisidebar dropdown">
        <button
          class="nav-link"
          type="button"
          id="main-menu-button"
          data-bs-toggle="dropdown"
          aria-expanded="false"
          aria-label="Main menu"
        >
          <!-- Logo of Minibar -->
          <img src="img/menu-burger.svg" alt="" width="24" height="24" />
        </button>

           <!-- Minibar Content -->
           <div class="menu dropdown-menu" aria-labelledby="main-menu-button">
             <div class="menu-heading-row">
               <strong class="menu-heading-title">Main Menu</strong>
               <button class="menu-sidebar-button" type="button" disabled>move to sidebar</button>
             </div>
             <hr class="menu-divider" />
             <a class="menu-item dropdown-item" href="index.php">Main page</a>
             <a
               class="menu-item dropdown-item"
               href="https://en.wiktionary.org/wiki/Wiktionary:Community_portal"
             >
               Community portal
             </a>
             <a
               class="menu-item dropdown-item"
               href="https://en.wiktionary.org/wiki/Wiktionary:Requested_entries"
             >
               Requested entries
             </a>
             <a
               class="menu-item dropdown-item"
               href="https://en.wiktionary.org/wiki/Special:RecentChanges"
             >
               Recent changes
             </a>
             <a
               class="menu-item dropdown-item"
               href="https://en.wiktionary.org/wiki/Special:Random"
             >
               Random entry
             </a>
             <a class="menu-item dropdown-item" href="faq.php">Help</a>
             <a
               class="menu-item dropdown-item"
               href="https://en.wiktionary.org/wiki/Wiktionary:Glossary"
             >
               Glossary
             </a>
             <a class="menu-item dropdown-item" href="contact.php">Contact us</a>
             <a
               class="menu-item dropdown-item"
               href="https://en.wiktionary.org/wiki/Special:SpecialPages"
             >
               Special pages
             </a>
           </div>
         </div>

      <!-- Logo links to Homepage -->
      <a class="navbar-brand nav-logo" href="index.php">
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

    <!-- Right-Navigation -->
    <div class="nav-bar-right hstack gap-2">
      <a href="https://donate.wikimedia.org/">Donations</a>
      <a href="https://en.wiktionary.org/wiki/Special:Preferences">Preferences</a>
      <a href="Register-Page.php">Create account</a>
      <a href="Login-Page.php">Log in</a>
    </div>
  </div>
</nav>
<!-- End of navigation -->

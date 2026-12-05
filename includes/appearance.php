<?php
/**
 * =============================================================================
 * appearance.php - the Appearance panel that every article page carries
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * The reference keeps three reader settings in a small panel in the right-hand
 * column, level with the contents box: text size, page width and colour. The
 * panel itself lives here once, so
 * the Item page, the Item Detail page and the help page print it from the same
 * markup; js/appearance.js remembers the reader's choices between pages.
 * =============================================================================
 */

/**
 * wk_appearance() - print the panel, with one radio group per setting.
 *
 * Input : none; the radio values are the ones js/appearance.js and style.css
 *         both know: small/standard/large, standard/wide, auto/light/dark.
 * Output: nothing; the markup goes into the Appearance rail of the page frame.
 */
function wk_appearance(): void
{
    ?>
    <!-- Appearance: a <details> so the panel folds away like the contents box;
         it starts open, and the script closes it on a phone-sized screen. -->
    <details class="wk-appearance" id="appearance" open>
      <summary class="wk-appearance__summary">
        <span class="wk-appearance__title">Appearance</span>
        <!-- Fold control: "hide" while open, "show" once folded (see style.css). -->
        <span class="wk-appearance__toggle" aria-hidden="true"></span>
      </summary>

      <fieldset class="wk-appearance__group">
        <legend class="wk-appearance__legend">Text</legend>
        <label class="wk-appearance__row">
          <input class="wk-appearance__radio" type="radio"
                 name="wk-appearance-text" value="small"> Small
        </label>
        <label class="wk-appearance__row">
          <input class="wk-appearance__radio" type="radio"
                 name="wk-appearance-text" value="standard" checked> Standard
        </label>
        <label class="wk-appearance__row">
          <input class="wk-appearance__radio" type="radio"
                 name="wk-appearance-text" value="large"> Large
        </label>
      </fieldset>

      <fieldset class="wk-appearance__group">
        <legend class="wk-appearance__legend">Width</legend>
        <label class="wk-appearance__row">
          <input class="wk-appearance__radio" type="radio"
                 name="wk-appearance-width" value="standard" checked> Standard
        </label>
        <label class="wk-appearance__row">
          <input class="wk-appearance__radio" type="radio"
                 name="wk-appearance-width" value="wide"> Wide
        </label>
      </fieldset>

      <fieldset class="wk-appearance__group">
        <legend class="wk-appearance__legend">Color (beta)</legend>
        <label class="wk-appearance__row">
          <input class="wk-appearance__radio" type="radio"
                 name="wk-appearance-color" value="auto" checked> Automatic
        </label>
        <label class="wk-appearance__row">
          <input class="wk-appearance__radio" type="radio"
                 name="wk-appearance-color" value="light"> Light
        </label>
        <label class="wk-appearance__row">
          <input class="wk-appearance__radio" type="radio"
                 name="wk-appearance-color" value="dark"> Dark
        </label>
      </fieldset>
    </details>
    <?php
}

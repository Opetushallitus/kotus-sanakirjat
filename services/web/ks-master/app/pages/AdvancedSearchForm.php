<?php
if (!constant("IN_KS")) die("General error, exiting.");

/**
 * app/pages/AdvancedSearchForm.php
 *
 * Copyright: 	Institute for the Languages of Finland
 * Author: 		Teemu Ikonen <teemu.ikonen@kotus.fi>, 2013
 * 				Outi Lehtinen ja Jari Vihtari, 2021
 */
?>
<!--
<div class="etusivu kirjanmerkki">
-->

<main id="alkuun">

<div class="teksti">
<h1><?= _("AdvancedSearch_Page") ?></h1>






<!-- TARKENNETUN HAUN LOMAKE -->

<div class="tabs-container">

<?php
$searchmode = "";
if (isset($_SESSION['advsearchtype']) && $_SESSION['advsearchtype'] == "advsearch") {
	$searchmode = "advsearch";
}
if (isset($_SESSION['advsearchtype']) && $_SESSION['advsearchtype'] == "kwicsearch") {
	$searchmode = "kwicsearch";
}

if ($searchmode == "advsearch" && isset($_SESSION['advsearch'])) {
	// Edellisten hakuehtojen säilyttäminen lomakkeessa
	$as_keyword = isset($_SESSION['advsearch']['keyword']) ? sanitize_input(strtolower($_SESSION['advsearch']['keyword']), 'string', ['escape_html' => true]) : '';
	$as_hwfrom = isset($_SESSION['advsearch']['hwfrom']) ? sanitize_input($_SESSION['advsearch']['hwfrom'], 'string') : '';
	$as_tindex = isset($_SESSION['advsearch']['tindex']) ? sanitize_input($_SESSION['advsearch']['tindex'], 'string') : '';
	$as_avindex = isset($_SESSION['advsearch']['avindex']) ? sanitize_input($_SESSION['advsearch']['avindex'], 'string') : '';
	$as_word_group = isset($_SESSION['advsearch']['word_group']) ? sanitize_input($_SESSION['advsearch']['word_group'], 'string') : '';
	$as_usage_scope = isset($_SESSION['advsearch']['usage_scope']) ? sanitize_input($_SESSION['advsearch']['usage_scope'], 'string') : '';
}
else {
	$as_keyword = "";
	$as_hwfrom = "1";
	$as_tindex = "";
	$as_avindex = "";
	$as_word_group = "";
	$as_usage_scope = "";
}
if ($searchmode == "kwicsearch" && isset($_SESSION['kwicsearch'])) {
	// Edellisten hakuehtojen säilyttäminen lomakkeessa
	$kwic_fulltext = isset($_SESSION['kwicsearch']['fulltext']) ? sanitize_input($_SESSION['kwicsearch']['fulltext'], 'string') : '';
	$kwic_fullfrom = isset($_SESSION['kwicsearch']['fullfrom']) ? sanitize_input($_SESSION['kwicsearch']['fullfrom'], 'string') : '';
	$kwic_lemma = isset($_SESSION['kwicsearch']['lemma']) ?  1 : 0;
}
else {
	$kwic_fulltext = "";
	$kwic_fullfrom = "1";
	$kwic_lemma = "";
}

?>

<details name="tabs" class="hakutab"<?php echo $searchmode == "advsearch" ? " open" : ""; ?>>
    <summary class="hakuhaitarilabel"><?= _("AdvancedSearchForm_Keyword_Legend") ?></summary>

	<!-- TARKENNETTU HAKU: ARTIKKELIHAKU -->
	<form id="search-form" action="./?p=advsearchresults" method="post">
	
	<div class="search-form-grid">

		<label for="search-form-keyword"><?= _("AdvancedSearchForm_Keyword") ?></label>
		<div>
			<input type="text" id="search-form-keyword" name="keyword" value="<?= $as_keyword ?>" />

				<!-- poistetaan 9.10.2026 jv:
				aria-required="true" required  
				oninvalid="this.setCustomValidity('<?= _("AdvancedSearchForm_Keyword_Required") ?>')" onchange="this.setCustomValidity('')" 
				-->
				
			<select id="search-form-hwfrom" name="hwfrom">
				<option value="1"<?= $as_hwfrom == "1" ? " selected" : "" ?>><?= _("AdvancedSearchForm_FromAllWords") ?></option>
				<option value="2"<?= $as_hwfrom == "2" ? " selected" : "" ?>><?= _("AdvancedSearchForm_FromCompoundParts") ?></option>
				<option value="3"<?= $as_hwfrom == "3" ? " selected" : "" ?>><?= _("AdvancedSearchForm_FromCompounds") ?></option>
				<option value="4"<?= $as_hwfrom == "4" ? " selected" : "" ?>><?= _("AdvancedSearchForm_FromNotCompounds") ?></option>
			</select>
			<a href="./?p=help#hakuohje-hakusanat" target="_blank" 
			aria-label="<?= _("AdvancedSearchForm_Help") ?> <?= _("Link_OpenNewWin") ?>"
			title="<?= _("AdvancedSearchForm_Help") ?> <?= _("Link_OpenNewWin") ?>">
				<img src="./pub/img/common/ohjeet.png" alt="<?= _("AdvancedSearchForm_Help") ?>" class="iconimg" />
			</a>
		</div>

		<label for="search-form-keyword"><?= _("AdvancedSearchChoose") ?></label>
		<div>
			<select style="visibility:hidden;"></select>
		</div>

		<label for="search-form-word-group"><?= _("AdvancedSearchForm_WordGroup") ?></label>
		<div>
			<select id="search-form-word-group" name="word_group">
				<?php foreach ($word_groups as $key => $value) {
					echo "<option value=\"$key\"";
					if ($as_word_group == "$key") {
						echo " selected";
					}
					echo ">$value</option>";
				} ?>
			</select>
		</div>

		<label for="search-form-usage-scope"><?= _("AdvancedSearchForm_UsageScope") ?></label>
		<div>
			<select id="search-form-usage-scope" name="usage_scope">
				<?php foreach ($usage_scopes as $key => $value) {
					echo "<option value=\"$key\"";
					if ($as_usage_scope == "$key") {
						echo " selected";
					}
					echo ">$value</option>";
				} ?>
			</select>
		</div>
		
		<label for="search-form-tindex"><?= _("AdvancedSearchForm_TIndex") ?></label>
		<div>
			<select id="search-form-tindex" name="tindex">
				<?php foreach ($tindex as $key => $value) {
					echo "<option value=\"$key\"";
					if ($as_tindex == "$key") {
						echo " selected";
					}
					echo ">$value</option>";
				} ?>
			</select>
		</div>
		
		<label for="search-form-avindex"><?= _("AdvancedSearchForm_AVIndex") ?></label>
		<div>
			<select id="search-form-avindex" name="avindex">
				<?php foreach ($avindex as $key => $value) {
					echo "<option value=\"$key\"";
					if ($as_avindex == "$key") {
						echo " selected";
					}
					echo ">$value</option>";
				} ?>
			</select>
		</div>

	</div>
	<span id="search-form-error" style=""><?= _("Fill in at least one search field.") ?></span>
	<div>&nbsp;</div>
	<div class="search-form-buttons">
		<input type="submit" value="<?= _("AdvancedSearchForm_SearchButton") ?>" />
		<input type="reset" value="<?= _("AdvancedSearchForm_ResetButton") ?>" />
	</div>
	
	</form>
</details>

<!-- TARKENNETTU HAKU: KWIC-HAKU -->
<details name="tabs" class="hakutab"<?php echo $searchmode == "kwicsearch" ? " open" : ""; ?>>
    <summary class="hakuhaitarilabel"><?= _("AdvancedSearchForm_FullText_Legend") ?></summary>

	<form id="search-form2" action="./?p=advkwicresults" method="post">

	<div>
		<label for="search-form-fulltext"><?= _("AdvancedSearchForm_FullText") ?></label>
			<input type="text" id="search-form-fulltext" name="fulltext" value="<?= $kwic_fulltext ?>" />
			<select id="search-form-fullfrom" name="fullfrom">
				<option value="1"<?= $kwic_fullfrom == "1" ? " selected" : "" ?>><?= _("AdvancedSearchForm_FullFromAll") ?></option>
				<option value="2"<?= $kwic_fullfrom == "2" ? " selected" : "" ?>><?= _("AdvancedSearchForm_FullFromDefinitions") ?></option>
				<option value="3"<?= $kwic_fullfrom == "3" ? " selected" : "" ?>><?= _("AdvancedSearchForm_FullFromExamples") ?></option>
			</select>
			<a href="./?p=help#hakuohje-kokoteksti" target="_blank" 
				aria-label="<?= _("AdvancedSearchForm_Help") ?> <?= _("Link_OpenNewWin") ?>" 
				title="<?= _("AdvancedSearchForm_Help") ?> <?= _("Link_OpenNewWin") ?>">
				<img src="./pub/img/common/ohjeet.png" alt="<?= _("AdvancedSearchForm_Help") ?>" class="iconimg" />
			</a>
			<span id="search-form-fulltext-error"><?= _("The search term must contain at least one character other than * or ?.") ?></span>
	</div>
				
	<div class="search-form-checkbox">
		<input type="checkbox" id="search-form-lemma" name="lemma"<?= !empty($kwic_lemma) ? " checked" : "" ?> />
		<label for="search-form-lemma" id="search-form-lemma-label"><?= _("AdvancedSearchForm_Lemma") ?></label>&nbsp;<a href="./?p=help#hakuohje-lemma" 
				target="_blank" aria-label="<?= _("AdvancedSearchForm_Help") ?> <?= _("Link_OpenNewWin") ?>" 
				title="<?= _("AdvancedSearchForm_Help") ?> <?= _("Link_OpenNewWin") ?>"><img src="./pub/img/common/ohjeet.png" alt="Ohje" class="iconimg">
		</a>
	</div>

	<div>&nbsp;</div>
	<div class="search-form-buttons">
		<input type="submit" value="<?= _("AdvancedSearchForm_SearchButton") ?>" />
		<input type="reset" id="search-form-reset" value="<?= _("AdvancedSearchForm_ResetButton") ?>" />
	</div>

</form>
</details>

<details>
	<summary class="hakuhaitarilabel">Pikaohje</summary>
	<div>
	Tarkennetussa haussa voi käyttää niin sanottuja jokerimerkkejä eli kysymysmerkkiä ja tähtimerkkiä. 
	Kysymysmerkki (?) korvaa minkä tahansa merkin. 
	Tähtimerkki (*) vastaa mitä tahansa merkkiä tai useamman merkin jonoa. 
	</p>
	<p>
	<a href="./?p=help" target="_blank" 
	aria-label="Yksityiskohtaiset hakuohjeet, <?= _("Link_OpenNewWin") ?>">Yksityiskohtaiset hakuohjeet</a> (avautuu uuteen ikkunaan)
	</p>
	</div>
</details>

<!--
<div>&nbsp;</div>
<div class="search-form-buttons">
	<input type="submit" id="search-form-submit" value="<?= _("AdvancedSearchForm_SearchButton") ?>" />
	<input type="reset" id="search-form-reset" value="<?= _("AdvancedSearchForm_ResetButton") ?>" />
</div>

</form>
-->
</div>

</main>

<script>
/*window.addEventListener("load", function() {
	var aform = document.getElementById("search-form");
	lomakekuuntelija(aform);
});*/

<?php
// Reset-napin painallus ei palauta arvoja vaan tyhjentää lomakkeen.
// Käydään läpi vain määrätyt kentät, ettei tyhjätä submit- tai reset-nappeja.
?>
document.getElementById("search-form").addEventListener("reset", (e) => {	
	const lomake = document.getElementById("search-form");
	document.getElementById("search-form-keyword").defaultValue = "";
	for ( const select of lomake.querySelectorAll("select")) {
		select.selectedIndex = -1;
		for (const option of select.options) {
			option.defaultSelected = false;
			option.selected = false;
		}
	}
	lomake.reset();
});
document.getElementById("search-form2").addEventListener("reset", (e) => {	
	const lomake = document.getElementById("search-form2");
	document.getElementById("search-form-fulltext").defaultValue = "";
	document.getElementById("search-form-lemma").defaultChecked = false;
	for ( const select of lomake.querySelectorAll("select")) {
		select.selectedIndex = -1;
		for (const option of select.options) {
			option.defaultSelected = false;
			option.selected = false;
		}
	}
	lomake.reset();
});


</script>
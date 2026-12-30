<label for="name">Naam</label>
<input id="name" name="name" value="<?= e($form['name']) ?>" maxlength="<?= CATEGORY_NAME_MAX ?>" required>
<label for="parent">Valt onder</label>
<?php
// Onder zichzelf of een eigen subcategorie kan niet.
$parents = $id === null ? $tree : array_diff_key($tree, array_flip(category_branch($tree, $id)));
category_select('parent', $parents, $form['parent_id'], '(geen: hoofdcategorie)');
?>
<label for="mark">Markering</label>
<select id="mark" name="mark">
  <option value="">(geen)</option>
  <?php foreach (CATEGORY_MARKS as $mark => $label): ?>
  <option value="<?= e($mark) ?>"<?= $form['mark'] === $mark ? ' selected' : '' ?>><?= e($label) ?></option>
  <?php endforeach ?>
</select>
<p class="muted">Elke markering hoort bij één categorie; kies je haar hier, dan verdwijnt ze bij de andere. Foto’s uit het nieuws van knas.nl komen in de categorie ‘Nieuws’.</p>
<label for="keywords">Trefwoorden, gescheiden door komma’s</label>
<input id="keywords" name="keywords" value="<?= e($form['keywords']) ?>" maxlength="<?= CATEGORY_KEYWORDS_MAX ?>">
<p class="muted">Alleen voor categorieën onder ‘Collectie’. Een nieuwsbericht zonder eigen foto krijgt een foto uit de categorie waarvan de trefwoorden het vaakst in het bericht staan. Komt er niets voor, of staan er categorieën gelijk, dan komt de foto uit een categorie zonder trefwoorden. Een trefwoord telt ook binnen een langer woord (‘coach’ vindt ook ‘bondscoachopleiding’); tot en met drie letters alleen als los woord.</p>

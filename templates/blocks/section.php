<?php
$rules = $block['layout'] === 'rules';
$faq = $block['layout'] === 'faq';
$grid = $block['layout'] === 'grid';
$reading = $block['width'] === 'reading';
$anchor = e($block['anchor']);
$title = $block['title'];
$aside = $block['aside'];
$content = $aside && $block['split'] !== 'split';

$background = ['none' => '', 'subtle' => ' k-section--subtle', 'inverse' => ' k-section--inverse k-on-dark'][$block['background']];
if ($rules) {
    $class = 'k-reglement-band' . ($block['background'] === 'subtle' ? ' k-reglement-band--subtle' : '');
} else {
    $class = 'k-section' . $background . ($block['tight'] ? ' k-section--tight-top' : '') . ($faq ? ' k-faq-section' : '');
}
if ($rules) {
    $attributes = " id=\"$anchor\" aria-labelledby=\"$anchor-title\"";
} elseif ($title !== '') {
    $attributes = " aria-labelledby=\"$anchor\"";
} else {
    $attributes = " id=\"$anchor\"" . ($block['menu'] !== '' ? ' aria-label="' . e($block['menu']) . '"' : '');
}
$container = 'k-container' . (['normal' => '', 'narrow' => ' k-container--narrow', 'reading' => ' k-container--reading k-prose k-prose--spaced'][$block['width']]);
if ($rules) {
    $container .= ' k-reglement-layout';
} elseif ($grid) {
    $container .= ' k-grid k-grid--3';
} elseif ($content) {
    $container .= ' k-layout-content' . ($block['split'] === 'reverse' ? ' k-layout-content--reverse-mobile' : '');
} elseif ($aside) {
    $container .= ' k-split';
}

$heading = function () use ($block, $path, $anchor, $title, $reading, $rules, $grid, $faq): void {
    $eyebrow = $block['eyebrow'] === '' ? '' : '<p class="k-eyebrow">' . t("$path.eyebrow", $block['eyebrow']) . "</p>\n";
    if ($rules) {
        // " | " in de kop wordt een nieuwe regel.
        $broken = editing() ? t("$path.title", $title) : str_replace(' | ', '<br>', e($title));
        echo "<div class=\"k-reglement-heading\">\n$eyebrow<h2 id=\"$anchor-title\">$broken</h2>\n" . mb("$path.intro", $block['intro']) . "</div>\n";
        return;
    }
    if ($faq) {
        echo '<div class="k-faq-intro">' . icon('circle-question-mark') . "<div>\n<h2 id=\"$anchor\">" . t("$path.title", $title) . "</h2>\n" . mb("$path.intro", $block['intro']) . "</div></div>\n";
        return;
    }
    if ($block['heading'] === 'head' && $title !== '') {
        $button = $block['button_label'] !== '' ? link_html($block['button_href'], '<span>' . t("$path.button_label", $block['button_label']) . '</span>', 'k-btn k-btn--text') : '';
        $stacked = $button === '' ? ' k-section__head--stacked' : '';
        echo "<div class=\"k-section__head$stacked" . ($grid ? ' k-first-steps-intro' : '') . "\">\n";
        echo $button === '' && !$grid ? "<div>\n" : '';
        echo "$eyebrow<h2 id=\"$anchor\">" . t("$path.title", $title) . "</h2>\n" . ($grid ? mb("$path.intro", $block['intro'], 'k-lead') : '');
        echo $button === '' && !$grid ? "</div>\n" : $button;
        echo "</div>\n";
        if (!$grid) {
            echo mb("$path.intro", $block['intro'], 'k-lead');
        }
        return;
    }
    echo $eyebrow;
    if ($title !== '') {
        echo '<h2 id="' . $anchor . '"' . ($reading || $block['heading'] === 'plain' ? '' : ' class="k-block-title"') . '>' . t("$path.title", $title) . "</h2>\n";
    }
    echo mb("$path.intro", $block['intro'], $block['intro_spaced'] ? 'k-lead k-onzerelaties-intro' : 'k-lead');
};
$context = ['titled' => $title !== '', 'grid' => $grid, 'faq' => $faq];
?>
<section class="<?= $class ?>"<?= $attributes ?><?= ed_node($path) ?>>
  <div class="<?= $container ?>">
<?php if ($rules): ?>
<?php $heading() ?>
    <div class="k-reglement-body">
<?php render_parts($block['parts'], $context, "$path.parts") ?>
    </div>
<?php elseif ($aside): ?>
    <div<?= $content ? ' class="k-layout-content__main"' : '' ?>>
<?php $heading(); render_parts($block['parts'], $context, "$path.parts") ?>
    </div>
<?php render_parts($aside, ['aside' => true, 'content' => $content] + $context, "$path.aside") ?>
<?php else: ?>
<?php $heading(); render_parts($block['parts'], $context, "$path.parts") ?>
<?php endif ?>
  </div>
</section>

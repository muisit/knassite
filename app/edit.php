<?php
// Hulpfuncties waarmee de sjablonen aan de visuele editor laten weten welk veld waar staat. Op de
// publieke site voegen ze niets toe. Een pad is de plek in de JSON, zoals blocks.2.parts.0.title.
declare(strict_types=1);

/** True terwijl de pagina voor de editor wordt opgebouwd. */
function editing(?bool $set = null): bool
{
    static $editing = false;
    return $editing = $set ?? $editing;
}

/** Zet al veilige HTML in een element dat de editor als tekstveld gebruikt. */
function ed_field(string $path, string $mode, string $html, string $extra = ''): string
{
    $tag = $mode === 'blocks' ? 'ed-b' : 'ed-t';
    return "<$tag data-field=\"" . e($path) . "\" data-mode=\"$mode\"$extra>$html</$tag>";
}

/** Kale tekst. */
function t(string $path, ?string $value): string
{
    return editing() ? ed_field($path, 'plain', e($value)) : e($value);
}

/** Eén cel van een tabelregel: de waarde op $path is "cel | cel | cel". */
function cell(string $path, int $column, string $value): string
{
    return editing() ? ed_field($path, 'inline', markup($value), " data-cell=\"$column\"") : markup($value);
}

/**
 * Tekst met opmaak binnen één alinea.
 *
 * @param ?Closure(string):string $filter Bewerking van de HTML voor de publieke weergave.
 */
function m(string $path, string $value, bool $standalone = true, ?Closure $filter = null): string
{
    $html = markup($value, $standalone);
    $html = $filter ? $filter($html) : $html;
    return editing() ? ed_field($path, 'inline', $html) : $html;
}

/** Tekst met meerdere alinea's. */
function mb(string $path, string $value, string $class = '', bool $bareLinks = false): string
{
    $html = markup_blocks($value, $class, $bareLinks);
    if (!editing() || $value === '') {
        return $html;
    }
    return ed_field($path, 'blocks', $html, $class === '' ? '' : " data-class=\"$class\"") . "\n";
}

/** Attribuut voor een blok of een item in een lijst, zodat de editor het kan aanwijzen en verplaatsen. */
function ed_node(string $path): string
{
    return editing() ? ' data-node="' . e($path) . '"' : '';
}

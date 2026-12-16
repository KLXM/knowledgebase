<?php

declare(strict_types=1);

$label = trim((string) ($elementData['label'] ?? ''));
$title = trim((string) ($elementData['title'] ?? ''));
$intro = trim((string) ($elementData['intro'] ?? ''));
$outro = trim((string) ($elementData['outro'] ?? ''));
$headingLevel = strtolower(trim((string) ($elementData['heading_level'] ?? 'h3')));
if (!in_array($headingLevel, ['h2', 'h3', 'h4'], true)) {
    $headingLevel = 'h3';
}
$itemLevel = 'h' . min(6, (int) substr($headingLevel, 1) + 1);

$items = [];
foreach ((array) ($elementData['items'] ?? []) as $item) {
    $itemTitle = trim((string) ($item['title'] ?? ''));
    $itemText = trim((string) ($item['text'] ?? ''));
    if ('' !== $itemTitle || '' !== trim(strip_tags($itemText))) {
        $items[] = ['title' => $itemTitle, 'text' => $itemText];
    }
}
if ([] === $items && '' === $title) {
    return;
}
?>
<aside class="kb-tip-box"<?= '' !== $title ? ' aria-label="' . rex_escape($title) . '"' : '' ?>>
    <?php if ('' !== $label): ?>
        <div class="kb-tip-box__label"><svg class="kb-tip-box__icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 0 0-3.6 10.8c.6.5 1.1 1.3 1.1 2.2h5c0-.9.5-1.7 1.1-2.2A6 6 0 0 0 12 3z"/></svg><?= rex_escape($label) ?></div>
    <?php endif ?>
    <?php if ('' !== $title): ?>
        <<?= $headingLevel ?> class="kb-tip-box__title"><?= rex_escape($title) ?></<?= $headingLevel ?>>
    <?php endif ?>
    <?php if ('' !== $intro): ?>
        <p class="kb-tip-box__intro"><?= nl2br(rex_escape($intro)) ?></p>
    <?php endif ?>
    <?php if ([] !== $items): ?>
        <ol class="kb-tip-box__list">
            <?php foreach ($items as $item): ?>
                <li class="kb-tip-box__item">
                    <?php if ('' !== $item['title']): ?>
                        <<?= $itemLevel ?> class="kb-tip-box__item-title"><?= rex_escape($item['title']) ?></<?= $itemLevel ?>>
                    <?php endif ?>
                    <div class="kb-tip-box__item-text"><?= $item['text'] ?></div>
                </li>
            <?php endforeach ?>
        </ol>
    <?php endif ?>
    <?php if ('' !== trim(strip_tags($outro))): ?>
        <div class="kb-tip-box__outro"><?= $outro ?></div>
    <?php endif ?>
</aside>

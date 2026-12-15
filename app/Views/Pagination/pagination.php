<?php
/** @var \CodeIgniter\Pager\PagerRenderer $pager */
if (!isset($pager) || !($pager instanceof \CodeIgniter\Pager\PagerRenderer)) {
    return;
}
$pager->setSurroundCount(2);
?>

<nav aria-label="Navigasi halaman" class="pm-pagination">
    <?php if ($pager->hasPreviousPage()): ?>
        <a href="<?= $pager->getFirst() ?>" aria-label="Halaman pertama">
            <i class="fas fa-angles-left" aria-hidden="true"></i>
        </a>
        <a href="<?= $pager->getPreviousPage() ?>" aria-label="Halaman sebelumnya">
            <i class="fas fa-chevron-left" aria-hidden="true"></i> <span class="pm-sr-only">Prev</span>
        </a>
    <?php endif ?>

    <?php foreach ($pager->links() as $link): ?>
        <?php if ($link['active']): ?>
            <span class="active" aria-current="page"><?= $link['title'] ?></span>
        <?php else: ?>
            <a href="<?= $link['uri'] ?>"><?= $link['title'] ?></a>
        <?php endif ?>
    <?php endforeach ?>

    <?php if ($pager->hasNextPage()): ?>
        <a href="<?= $pager->getNextPage() ?>" aria-label="Halaman berikutnya">
            <span class="pm-sr-only">Next</span> <i class="fas fa-chevron-right" aria-hidden="true"></i>
        </a>
        <a href="<?= $pager->getLast() ?>" aria-label="Halaman terakhir">
            <i class="fas fa-angles-right" aria-hidden="true"></i>
        </a>
    <?php endif ?>
</nav>

<footer class="mention-special<?= isset($mentionSpecialVariant) ? ' mention-special--' . htmlspecialchars((string) $mentionSpecialVariant, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : '' ?>" aria-label="Mentions du projet">
    <p class="mention-special__credit">&lt;&lt;Projet SAE pour IUT Laval&gt;&gt; - Adrian Soska - Mathéo - Anouar</p>
    <div class="mention-special__details">
        <span>le Mans Université</span>
        <a href="<?= app_url('index.php?page=mentions-legales') ?>"><?= lang_text('Mentions légales') ?></a>
    </div>
</footer>

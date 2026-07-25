<?php if (isset($data['scripts']) && is_array($data['scripts'])): ?>
    <?php foreach ($data['scripts'] as $script): ?>
        <script src="<?= BASEURL; ?>/js/<?= $script ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>

</html>
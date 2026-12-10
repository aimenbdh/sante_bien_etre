</main>

<footer class="pied">
    <p>© <?= date('Y') ?> Répit Santé — Santé &amp; Bien-être inclusif · Projet MVC (PHP · JavaScript · MySQL)</p>
</footer>

<script src="public/js/app.js"></script>
<?php foreach ($scripts ?? [] as $s): ?>
<script src="public/js/<?= e($s) ?>"></script>
<?php endforeach; ?>
</body>
</html>

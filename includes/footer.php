<footer class="foot">
  PayLoka &middot; Proyek Akhir Pemrograman Web &middot; Kelompok 11<br>
  Viora Lizatul Zainabila &amp; Restia Afdela Putri
</footer>

<?php foreach ($skrip ?? [] as $berkas): ?>
<script src="js/<?= e($berkas) ?>?v=<?= time() ?>"></script>
<?php endforeach; ?>

</body>
</html>
<?php
/** includes/footer.php — closes <main> + wrapper opened in header.php. Optional: $extraFoot (page <script> tags). */
?>
  </main>
</div>
<div id="toasts" class="pointer-events-none fixed bottom-4 right-4 z-50 flex w-[calc(100%-2rem)] max-w-sm flex-col gap-2"></div>

<!-- Global Loader Component -->
<?php require_once __DIR__ . '/loader.php'; ?>

<script src="js/app.js"></script>

<!-- Global Loader JavaScript -->
<script src="js/loader.js"></script>
<?= $extraFoot ?? '' ?>
</body>
</html>
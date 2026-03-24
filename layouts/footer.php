        </main>
    </div>
</div>
<script>
    window.APP = {
        baseUrl: '<?= e(base_url()); ?>',
        csrfToken: '<?= e(csrf_token()); ?>',
        admin: <?= json_encode($admin, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>
    };
</script>
</body>
</html>

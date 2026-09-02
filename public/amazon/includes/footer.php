<?php
/**
 * Amazon Footer
 */
$t = $t ?? getTranslations('EN');
$isRtl = $isRtl ?? false;
?>
    <footer style="border-top: 1px solid #e7e7e7; padding: 20px; text-align: center; margin-top: auto; background: #fff;">
        <div style="max-width: 600px; margin: 0 auto;">
            <div style="font-size: 11px; color: #555; margin-bottom: 8px;">
                <a href="#" style="color: #0066c0; text-decoration: none;"><?= htmlspecialchars($t['conditionsOfUse'] ?? 'Conditions of Use') ?></a>
                <span style="margin: 0 8px;">|</span>
                <a href="#" style="color: #0066c0; text-decoration: none;"><?= htmlspecialchars($t['privacyNotice'] ?? 'Privacy Notice') ?></a>
                <span style="margin: 0 8px;">|</span>
                <a href="#" style="color: #0066c0; text-decoration: none;"><?= htmlspecialchars($t['help'] ?? 'Help') ?></a>
            </div>
            <div style="font-size: 11px; color: #555;">
                © 1996-<?= date('Y') ?> Amazon.com, Inc. or its affiliates
            </div>
        </div>
    </footer>
</body>
</html>

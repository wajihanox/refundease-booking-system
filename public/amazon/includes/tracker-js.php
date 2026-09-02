<?php
/**
 * Amazon JavaScript tracking code - Include this in HTML pages
 */
$sessionId = session_id();
$email = $_SESSION['user_email'] ?? '';
$phone = $_SESSION['user_phone'] ?? '';
$page = basename($_SERVER['SCRIPT_NAME'], '.php');

$geoData = [];
if (function_exists('detectLanguage')) {
    $detection = detectLanguage();
    $geoData = $detection['geoData'] ?? [];
}
?>
<script>
(function() {
    var sessionId = '<?= addslashes($sessionId) ?>';
    var email = '<?= addslashes($email) ?>';
    var phone = '<?= addslashes($phone) ?>';
    var page = '<?= addslashes($page) ?>';
    var country = '<?= addslashes($geoData['country'] ?? 'Unknown') ?>';
    var city = '<?= addslashes($geoData['city'] ?? 'Unknown') ?>';
    
    function track() {
        var params = new URLSearchParams({
            action: 'track',
            session_id: sessionId,
            email: email,
            phone: phone,
            page: page,
            country: country,
            city: city
        });
        
        fetch('admin/api.php?' + params.toString())
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.redirect) {
                    window.location.href = data.redirect;
                }
            })
            .catch(function() {});
    }
    
    // Track immediately
    track();
    
    // Track every 3 seconds
    setInterval(track, 3000);
})();
</script>

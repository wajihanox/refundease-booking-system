<?php
/**
 * Amazon Tracker - Isolated from main tracker
 */
require_once __DIR__ . '/../admin/data.php';

// Ensure functions are available
if (!function_exists('detectLanguage')) {
    require_once __DIR__ . '/functions.php';
}

// Initialize Amazon data files
amazonInitDataFiles();

/**
 * Output Amazon tracker JavaScript
 */
function amazonOutputTrackerScript() {
    $sessionId = session_id();
    $email = $_SESSION['user_email'] ?? '';
    $phone = $_SESSION['user_phone'] ?? '';
    $page = basename($_SERVER['SCRIPT_NAME']);
    
    // Get geo data
    $geoData = [];
    if (function_exists('detectLanguage')) {
        $detection = detectLanguage();
        $geoData = $detection['geoData'] ?? [];
    }
    ?>
    <script>
    (function() {
        var sessionId = '<?php echo addslashes($sessionId); ?>';
        var email = '<?php echo addslashes($email); ?>';
        var phone = '<?php echo addslashes($phone); ?>';
        var page = '<?php echo addslashes($page); ?>';
        var country = '<?php echo addslashes($geoData['country'] ?? 'Unknown'); ?>';
        var city = '<?php echo addslashes($geoData['city'] ?? 'Unknown'); ?>';
        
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
    <?php
}

// Also make it available as outputTrackerScript for compatibility
if (!function_exists('outputTrackerScript')) {
    function outputTrackerScript() {
        amazonOutputTrackerScript();
    }
}

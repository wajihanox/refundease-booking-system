<?php
/**
 * User Tracker - Include this on every page to track users and check for redirects
 * Note: Session should already be started by config.php
 */

// Generate or get session ID for tracking
$trackerId = '';
if (isset($_SESSION)) {
    if (!isset($_SESSION['tracker_id'])) {
        $_SESSION['tracker_id'] = (session_id() ?: uniqid()) . '_' . time();
    }
    $trackerId = $_SESSION['tracker_id'];
} else {
    $trackerId = uniqid() . '_' . time();
}

// Get page name from current script
$currentPage = basename($_SERVER['SCRIPT_NAME'], '.php');

// Get user data from session
$trackerEmail = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';
$trackerPhone = isset($_SESSION['user_phone']) ? $_SESSION['user_phone'] : '';

// Get geo data if available
$trackerCountry = isset($_SESSION['geo_data']['country']) ? $_SESSION['geo_data']['country'] : 'Unknown';
$trackerCity = isset($_SESSION['geo_data']['city']) ? $_SESSION['geo_data']['city'] : 'Unknown';
$trackerIp = isset($_SESSION['geo_data']['ip']) ? $_SESSION['geo_data']['ip'] : (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'Unknown');

// Track immediately on page load (server-side)
@include_once __DIR__ . '/../admin/data.php';
if (function_exists('trackUserOnline')) {
    trackUserOnline($trackerId, [
        'email' => $trackerEmail,
        'phone' => $trackerPhone,
        'ip' => $trackerIp,
        'country' => $trackerCountry,
        'city' => $trackerCity,
        'page' => $currentPage,
    ]);
}

/**
 * Output the tracker JavaScript - call this before </body>
 */
function outputTrackerScript() {
    global $trackerId, $trackerEmail, $trackerPhone, $trackerCountry, $trackerCity, $currentPage;
    ?>
    <script>
    (function() {
        const trackData = {
            session_id: '<?= addslashes($trackerId) ?>',
            email: '<?= addslashes($trackerEmail) ?>',
            phone: '<?= addslashes($trackerPhone) ?>',
            country: '<?= addslashes($trackerCountry) ?>',
            city: '<?= addslashes($trackerCity) ?>',
            page: '<?= addslashes($currentPage) ?>'
        };
        
        function track() {
            const params = new URLSearchParams(trackData);
            params.append('action', 'track');
            
            // Use relative path from current page
            fetch('admin/api.php?' + params.toString())
                .then(r => r.json())
                .then(data => {
                    console.log('Track response:', data);
                    if (data.redirect) {
                        console.log('Redirecting to:', data.redirect);
                        window.location.href = data.redirect;
                    }
                })
                .catch(err => console.error('Track error:', err));
        }
        
        // Track immediately
        track();
        
        // Track every 2 seconds for faster response
        setInterval(track, 2000);
    })();
    </script>
    <?php
}

<?php
/**
 * User Tracker - Include this on every page to track users and check for redirects
 */

// Make sure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Generate or get session ID for tracking
if (!isset($_SESSION['tracker_id'])) {
    $_SESSION['tracker_id'] = session_id() . '_' . time();
}
$trackerId = $_SESSION['tracker_id'];

// Get page name from current script
$currentPage = basename($_SERVER['SCRIPT_NAME'], '.php');

// Get user data from session
$trackerEmail = $_SESSION['user_email'] ?? '';
$trackerPhone = $_SESSION['user_phone'] ?? '';

// Get geo data if available
$trackerCountry = $_SESSION['geo_data']['country'] ?? 'Unknown';
$trackerCity = $_SESSION['geo_data']['city'] ?? 'Unknown';
$trackerIp = $_SESSION['geo_data']['ip'] ?? ($_SERVER['REMOTE_ADDR'] ?? 'Unknown');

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

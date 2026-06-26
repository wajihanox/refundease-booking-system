<?php
/**
 * JavaScript tracking code - Include this in HTML pages
 */
?>
<script>
(function() {
    // Get current page name
    var currentPage = '<?php echo basename($_SERVER["PHP_SELF"], ".php"); ?>';
    
    // Ping the server every 10 seconds to stay "online"
    function pingServer() {
        fetch('<?php echo rtrim(dirname($_SERVER["PHP_SELF"]), "/"); ?>/api/ping.php?page=' + currentPage, {
            method: 'GET',
            credentials: 'same-origin'
        })
        .then(response => response.json())
        .then(data => {
            // Check if admin wants to redirect us
            if (data.redirect) {
                window.location.href = data.redirect;
            }
        })
        .catch(error => {
            console.log('Ping failed:', error);
        });
    }
    
    // Initial ping
    pingServer();
    
    // Ping every 10 seconds
    setInterval(pingServer, 10000);
})();
</script>

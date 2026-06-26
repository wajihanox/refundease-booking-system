<?php
/**
 * JavaScript tracking code - Include this in HTML pages
 */
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
?>
<script>
(function() {
    var currentPage = '<?php echo basename($_SERVER["PHP_SELF"], ".php"); ?>';
    var apiUrl = '<?php echo $basePath; ?>/api/ping.php?page=' + currentPage;
    
    function pingServer() {
        fetch(apiUrl, {
            method: 'GET',
            credentials: 'same-origin'
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (data && data.redirect) {
                window.location.href = data.redirect;
            }
        })
        .catch(function(err) {});
    }
    
    pingServer();
    setInterval(pingServer, 5000);
})();
</script>

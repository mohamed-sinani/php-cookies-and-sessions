<?php
// Tengeneza cookie
setcookie("jina", "student", time() + 3600); // Cookie itadumu kwa saa 1

// Soma cookie
if(isset($_COOKIE["jina"])) {
	echo "Jina la mtumiaji ni: " . $_COOKIE["jina"];
} else {
	echo "Cookie haipo.";
}

// Futa cookie
// setcookie("jina", "", time() - 3600);
?>

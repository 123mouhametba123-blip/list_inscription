<?php

require_once dirname(__DIR__)."/src/Core/router.php";
require_once dirname(__DIR__)."/src/Controllers/inscription.php";

$controller = new inscription ();
$controller-> index();
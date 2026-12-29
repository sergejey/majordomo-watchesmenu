<?php

$dictionary = array(
	'WATCHESMENU_SUBTITLE' => 'Subtitle',
	'WATCHESMENU_DOWNLOAD' => 'Download',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}

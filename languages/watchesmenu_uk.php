<?php

$dictionary = array(
	'WATCHESMENU_SUBTITLE' => 'Підзаголовок',
	'WATCHESMENU_DOWNLOAD' => 'Завантажити',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}

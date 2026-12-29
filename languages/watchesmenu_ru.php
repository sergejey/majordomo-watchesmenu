<?php

$dictionary = array(
	'WATCHESMENU_SUBTITLE' => 'Подзаголовок',
	'WATCHESMENU_DOWNLOAD' => 'Скачать',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}

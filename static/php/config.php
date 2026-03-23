<?
/*
    site-specific config
*/

$site_title = 'edenwilliamreinfurt';
$head = 'eden reinfurt is a sophomore at princeton university';
$site = '';
$home = $head;
// $home = $head . ", " . $site;
$card_default = '/media/jpg/card-default.jpg';
$description = 'eden reinfurt is a sophomore at princeton university';
$site_url = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off' ? 'https' : 'http';
$site_url .= '://' . $_SERVER['SERVER_NAME'];
?>

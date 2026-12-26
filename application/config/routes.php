
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| URI ROUTING
|--------------------------------------------------------------------------
*/

// HALAMAN UTAMA
$route['default_controller'] = 'katalog';

// AUTHENTICATION
$route['login'] = 'auth/index';
$route['logout'] = 'auth/logout';

// DASHBOARD OWNER
$route['owner'] = 'owner/index';
$route['owner/laporan'] = 'owner/laporan';

// KATALOG
$route['katalog'] = 'katalog/index';

// ROUTE DEFAULT CODEIGNITER
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

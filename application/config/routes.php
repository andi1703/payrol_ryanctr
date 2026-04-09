<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Routes for Absen dashboard (Back_Absen controller)
$route['back_absen'] = 'Back_Absen';
$route['back_absen/ajax_summary'] = 'Back_Absen/ajax_summary';

// optional friendly route
$route['dashboard/absen'] = 'Back_Absen';
// Friendly dashboard route
$route['dashboard'] = 'Back_Absen';

// ===== KARYAWAN ROUTES ===== (GANTI HURUF BESAR)
$route['karyawan'] = 'Back_Karyawan/index';
$route['karyawan/detail/(:num)'] = 'Back_Karyawan/detail/$1';
$route['back_karyawan'] = 'Back_Karyawan/index';
$route['back_karyawan/get_data'] = 'Back_Karyawan/get_data';
$route['back_karyawan/get_lokasi'] = 'Back_Karyawan/get_lokasi';
$route['back_karyawan/get_posisi'] = 'Back_Karyawan/get_posisi';
$route['back_karyawan/tambah'] = 'Back_Karyawan/tambah';
$route['back_karyawan/edit/(:num)'] = 'Back_Karyawan/edit/$1';
$route['back_karyawan/update'] = 'Back_Karyawan/update';
$route['back_karyawan/hapus/(:num)'] = 'Back_Karyawan/hapus/$1';
// Toggle status endpoint (AJAX)
$route['karyawan/toggle_status'] = 'Back_Karyawan/toggle_status';

// ===== JAM KERJA ROUTES =====
$route['jam-kerja'] = 'Back_JamKerja/index';
$route['jam-kerja/tambah'] = 'Back_JamKerja/add';
$route['jam-kerja/edit/(:num)'] = 'Back_JamKerja/edit/$1';

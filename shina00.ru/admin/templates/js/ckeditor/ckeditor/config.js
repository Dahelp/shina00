/*
Copyright (c) 2003-2012, CKSource - Frederico Knabben. All rights reserved.
For licensing, see LICENSE.html or http://ckeditor.com/license
*/
$domens = $_SERVER['SERVER_NAME'];
CKEDITOR.editorConfig = function( config )
{
	// Define changes to default configuration here. For example:
	// config.language = 'fr';
	// config.uiColor = '#AADC6E';
    config.filebrowserBrowseUrl = 'https://$domens/admin/templates/js/kcfinder/browse.php?type=files';
    config.filebrowserImageBrowseUrl = 'https://$domens/admin/templates/js/kcfinder/browse.php?type=images';
    config.filebrowserFlashBrowseUrl = 'https://$domens/admin/templates/js/kcfinder/browse.php?type=flash';
    config.filebrowserUploadUrl = 'https://$domens/admin/templates/js/kcfinder/upload.php?type=files';
    config.filebrowserImageUploadUrl = 'https://$domens/admin/templates/js/kcfinder/upload.php?type=images';
    config.filebrowserFlashUploadUrl = 'https://$domens/admin/templates/js/kcfinder/upload.php?type=flash';    
};

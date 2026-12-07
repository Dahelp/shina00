/*
Copyright (c) 2003-2012, CKSource - Frederico Knabben. All rights reserved.
For licensing, see LICENSE.html or http://ckeditor.com/license
*/

CKEDITOR.editorConfig = function( config )
{
	// Define changes to default configuration here. For example:
	// config.language = 'fr';
	// config.uiColor = '#AADC6E';
    config.filebrowserBrowseUrl = '../admin/templates/js/kcfinder/browse.php?type=files';
    config.filebrowserImageBrowseUrl = '../admin/templates/js/kcfinder/browse.php?type=images';
    config.filebrowserFlashBrowseUrl = '../admin/templates/js/kcfinder/browse.php?type=flash';
    config.filebrowserUploadUrl = '../admin/templates/js/kcfinder/upload.php?type=files';
    config.filebrowserImageUploadUrl = '../admin/templates/js/kcfinder/upload.php?type=images';
    config.filebrowserFlashUploadUrl = '../admin/templates/js/kcfinder/upload.php?type=flash';    
};
